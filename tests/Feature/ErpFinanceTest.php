<?php

namespace Tests\Feature;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\BankReconciliation;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceBudget;
use App\Models\Finance\FinanceExpense;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Finance\RecurringExpense;
use App\Models\Finance\Vendor;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Models\Payroll\PayrollAccountingLine;
use App\Models\Security\AuditLog;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Finance\FinancialStatementService;
use Carbon\Carbon;
use Database\Seeders\FinanceSeeder;
use Database\Seeders\RolePermissionSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ErpFinanceTest extends TestCase
{
    use RefreshDatabase;

    private User $financeUser;

    private User $hrUser;

    private User $employeeUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(FinanceSeeder::class);

        $financeRole = Role::where('slug', 'finance-manager')->firstOrFail();
        $hrRole = Role::where('slug', 'hr-manager')->firstOrFail();
        $empRole = Role::where('slug', 'employee')->firstOrFail();

        $this->financeUser = $this->makeUser('finance@rsorangetech.test', $financeRole);
        $this->hrUser = $this->makeUser('hr.only@rsorangetech.test', $hrRole);
        $this->employeeUser = $this->makeUser('emp.only@rsorangetech.test', $empRole);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_double_entry_balance_enforcement_immutability_and_reversal(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-05 10:00:00'));

        $cashGl = FinanceAccount::where('code', FinanceAccount::CODE_CASH)->firstOrFail();
        $equityGl = FinanceAccount::where('code', FinanceAccount::CODE_EQUITY)->firstOrFail();

        // Unbalanced journal must NOT post
        $this->actingAs($this->financeUser)->post(route('admin.finance.journals.store'), [
            'entry_date' => '2026-12-05',
            'entry_type' => 'manual',
            'description' => 'Unbalanced attempt',
            'action' => 'post',
            'line_account_ids' => [$cashGl->id, $equityGl->id],
            'line_debits' => [50000, 0],
            'line_credits' => [0, 45000],
        ])->assertRedirect();

        $this->assertSame(0, JournalEntry::count());

        // Balanced equity injection posts cleanly
        $this->actingAs($this->financeUser)->post(route('admin.finance.journals.store'), [
            'entry_date' => '2026-12-05',
            'entry_type' => 'manual',
            'description' => 'Capital investment',
            'action' => 'post',
            'line_account_ids' => [$cashGl->id, $equityGl->id],
            'line_debits' => [200000, 0],
            'line_credits' => [0, 200000],
        ])->assertRedirect(route('admin.finance.journals'));

        $entry = JournalEntry::with('lines')->firstOrFail();
        $this->assertSame('posted', $entry->status);
        $this->assertSame(200000.0, (float) $entry->total_debit);
        $this->assertSame(200000.0, $cashGl->fresh()->balance());

        // Posted entry and its lines are immutable (silently editing or deleting throws DomainException)
        $threwOnEdit = false;
        try {
            $entry->update(['description' => 'Tampered description']);
        } catch (DomainException) {
            $threwOnEdit = true;
        }
        $this->assertTrue($threwOnEdit, 'Posted JournalEntry allowed silent update.');

        $threwOnDelete = false;
        try {
            $entry->delete();
        } catch (DomainException) {
            $threwOnDelete = true;
        }
        $this->assertTrue($threwOnDelete, 'Posted JournalEntry allowed silent deletion.');

        $threwOnLineEdit = false;
        try {
            $entry->lines->first()->update(['debit' => 1]);
        } catch (DomainException) {
            $threwOnLineEdit = true;
        }
        $this->assertTrue($threwOnLineEdit, 'Posted JournalEntryLine allowed silent edit.');

        // Official correction via Reversal creates offsetting entry & nets balance back to 0
        $this->actingAs($this->financeUser)->post(route('admin.finance.journals.reverse', $entry), [
            'reversal_reason' => 'Wrong date entered',
            'reversal_date' => '2026-12-05',
        ])->assertRedirect();

        $entry->refresh();
        $this->assertSame('reversed', $entry->status);
        $this->assertNotNull($entry->reversed_by_entry_id);
        $this->assertSame(0.0, $cashGl->fresh()->balance());
        $this->assertTrue(AuditLog::where('action', 'journal_entry_reversed')->exists());
    }

    public function test_income_invoice_payment_sync_payroll_sync_and_duplicate_prevention(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-05 11:00:00'));

        $bank = BankCashAccount::where('account_kind', 'bank')->firstOrFail();
        $revenueAcc = FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail();

        // Direct income with partial receipt (Subtotal 10,000 + GST 1,800 = 11,800; received 8,000, AR 3,800)
        $this->actingAs($this->financeUser)->post(route('admin.finance.incomes.store'), [
            'income_date' => '2026-12-02',
            'customer_name' => 'Acme Digital Pvt Ltd',
            'revenue_account_id' => $revenueAcc->id,
            'deposit_account_id' => $bank->id,
            'subtotal' => 10000,
            'tax_amount' => 1800,
            'received_amount' => 8000,
            'description' => 'Web Portal Milestone 1',
        ])->assertRedirect(route('admin.finance.incomes'));

        $income1 = FinanceIncome::firstOrFail();
        $this->assertSame('partial', $income1->payment_status);
        $this->assertSame(8000.0, $bank->glAccount->balance());
        $this->assertSame(3800.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());
        $this->assertSame(10000.0, $revenueAcc->balance());
        $this->assertSame(1800.0, FinanceAccount::where('code', FinanceAccount::CODE_GST_OUTPUT)->firstOrFail()->balance());

        // Existing Invoice + Payment sync (maintains references & prevents duplicate sync)
        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-9901',
            'customer_name' => 'Global Retail Inc',
            'invoice_date' => '2026-12-03',
            'due_date' => '2026-12-10',
            'currency' => 'INR',
            'subtotal' => 50000,
            'gst_rate' => 18,
            'tax_amount' => 9000,
            'total_amount' => 59000,
            'paid_amount' => 29500,
            'balance_due' => 29500,
            'status' => Invoice::STATUS_SENT,
        ]);

        $payment = InvoicePayment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => '2026-12-04',
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'UTR-INV-9901',
            'amount' => 29500,
        ]);

        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-payment', $payment))
            ->assertRedirect();

        $syncedIncome = FinanceIncome::where('invoice_payment_id', $payment->id)->firstOrFail();
        $this->assertSame($invoice->id, $syncedIncome->invoice_id);
        $this->assertSame(29500.0, (float) $syncedIncome->total_amount);

        // Second sync attempt for same InvoicePayment is blocked without creating a duplicate
        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-payment', $payment))
            ->assertRedirect();
        $this->assertSame(1, FinanceIncome::where('invoice_payment_id', $payment->id)->count());

        // Sync approved PayrollAccountingEntry into Finance GL & prevent duplicate
        $payrollAcc = PayrollAccountingEntry::create([
            'entry_number' => 'JV-PAY-2026-12',
            'source_type' => 'payroll_run',
            'source_id' => 99,
            'year' => 2026,
            'month' => 12,
            'posting_date' => '2026-12-05',
            'description' => 'December 2026 Payroll Accrual',
            'total_debit' => 50000,
            'total_credit' => 50000,
            'status' => 'posted',
        ]);
        PayrollAccountingLine::create([
            'accounting_entry_id' => $payrollAcc->id,
            'account_code' => FinanceAccount::CODE_SALARY_EXPENSE,
            'account_name' => 'Salaries & Wages Expense',
            'entry_side' => 'debit',
            'amount' => 50000,
        ]);
        PayrollAccountingLine::create([
            'accounting_entry_id' => $payrollAcc->id,
            'account_code' => FinanceAccount::CODE_SALARY_PAYABLE,
            'account_name' => 'Net Salary Payable',
            'entry_side' => 'credit',
            'amount' => 45000,
        ]);
        PayrollAccountingLine::create([
            'accounting_entry_id' => $payrollAcc->id,
            'account_code' => FinanceAccount::CODE_STATUTORY_PAYABLE,
            'account_name' => 'Statutory Dues Payable',
            'entry_side' => 'credit',
            'amount' => 5000,
        ]);

        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-payroll', $payrollAcc))
            ->assertRedirect();

        $this->assertSame(50000.0, FinanceAccount::where('code', FinanceAccount::CODE_SALARY_EXPENSE)->firstOrFail()->balance());
        $this->assertSame(45000.0, FinanceAccount::where('code', FinanceAccount::CODE_SALARY_PAYABLE)->firstOrFail()->balance());

        // Duplicate payroll sync blocked
        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-payroll', $payrollAcc))
            ->assertRedirect();
        $this->assertSame(1, JournalEntry::where('reference_type', 'payroll_accounting_entry')->where('reference_id', $payrollAcc->id)->count());
    }

    public function test_vendors_expenses_recurring_budgets_banking_reconciliation_and_statements_with_exports(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 12:00:00'));

        $bank = BankCashAccount::where('account_kind', 'bank')->firstOrFail();
        $cash = BankCashAccount::where('account_kind', 'cash')->firstOrFail();
        $revenueAcc = FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail();
        $cloudCat = ExpenseCategory::where('code', 'CLOUD')->firstOrFail();

        // 1. Seed Capital & Direct Revenue into Bank: Equity 100,000 + Revenue 80,000
        $equityGl = FinanceAccount::where('code', FinanceAccount::CODE_EQUITY)->firstOrFail();
        $this->actingAs($this->financeUser)->post(route('admin.finance.journals.store'), [
            'entry_date' => '2026-12-01',
            'entry_type' => 'manual',
            'description' => 'Initial Bank Capital',
            'action' => 'post',
            'line_account_ids' => [$bank->finance_account_id, $equityGl->id],
            'line_debits' => [100000, 0],
            'line_credits' => [0, 100000],
        ])->assertRedirect();

        $this->actingAs($this->financeUser)->post(route('admin.finance.incomes.store'), [
            'income_date' => '2026-12-03',
            'customer_name' => 'Enterprise Client',
            'revenue_account_id' => $revenueAcc->id,
            'deposit_account_id' => $bank->id,
            'subtotal' => 80000,
            'tax_amount' => 0,
            'received_amount' => 80000,
            'description' => 'ERP Retainer',
        ])->assertRedirect();

        // 2. Vendor + Expense + Partial Payment + Payable Settlement
        $this->actingAs($this->financeUser)->post(route('admin.finance.vendors.store'), [
            'name' => 'Amazon Web Services India',
            'email' => 'billing@aws.test',
            'payment_terms_days' => 15,
        ])->assertRedirect(route('admin.finance.vendors'));

        $vendor = Vendor::firstOrFail();

        // Expense 10,000 + Tax 1,800 = 11,800; paid 5,000 via Bank, 6,800 AP
        $this->actingAs($this->financeUser)->post(route('admin.finance.expenses.store'), [
            'expense_date' => '2026-12-04',
            'vendor_id' => $vendor->id,
            'expense_category_id' => $cloudCat->id,
            'payment_account_id' => $bank->id,
            'amount' => 10000,
            'tax_amount' => 1800,
            'paid_amount' => 5000,
            'description' => 'December Server Cluster',
        ])->assertRedirect(route('admin.finance.expenses'));

        $expense = FinanceExpense::firstOrFail();
        $this->assertSame('partial', $expense->payment_status);
        $this->assertSame(6800.0, $expense->balanceDue());
        $this->assertSame(6800.0, FinanceAccount::where('code', FinanceAccount::CODE_AP)->firstOrFail()->balance());

        // Settle remaining 6,800 AP from Bank
        $this->actingAs($this->financeUser)->post(route('admin.finance.expenses.settle', $expense), [
            'payment_account_id' => $bank->id,
            'amount' => 6800,
            'payment_date' => '2026-12-05',
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'NEFT-AWS-01',
        ])->assertRedirect();

        $this->assertSame('paid', $expense->fresh()->payment_status);
        $this->assertSame(0.0, FinanceAccount::where('code', FinanceAccount::CODE_AP)->firstOrFail()->balance());

        // 3. Recurring Expense Schedule + Process Due
        $this->actingAs($this->financeUser)->post(route('admin.finance.recurring.store'), [
            'title' => 'Office Fiber Internet',
            'vendor_id' => $vendor->id,
            'expense_category_id' => $cloudCat->id,
            'payment_account_id' => $bank->id,
            'amount' => 3000,
            'tax_amount' => 0,
            'frequency' => 'monthly',
            'start_date' => '2026-12-06',
            'auto_post' => 1,
        ])->assertRedirect(route('admin.finance.recurring'));

        $this->actingAs($this->financeUser)->post(route('admin.finance.recurring.process'))->assertRedirect();
        $tpl = RecurringExpense::firstOrFail();
        $this->assertSame('2026-12-06', $tpl->last_generated_date?->toDateString());
        $this->assertSame('2027-01-06', $tpl->next_due_date->toDateString());

        // Running process again must NOT generate duplicate December bill
        $this->actingAs($this->financeUser)->post(route('admin.finance.recurring.process'))->assertRedirect();
        $this->assertSame(1, FinanceExpense::where('recurring_expense_id', $tpl->id)->count());

        // 4. Budget Management & Variance Calculation (Cloud GL spent = 10,000 + 3,000 = 13,000)
        $this->actingAs($this->financeUser)->post(route('admin.finance.budgets.store'), [
            'name' => 'Cloud Budget Dec 2026',
            'fiscal_year' => 2026,
            'period_type' => 'monthly',
            'month' => 12,
            'finance_account_id' => $cloudCat->finance_account_id,
            'expense_category_id' => $cloudCat->id,
            'allocated_amount' => 20000,
            'alert_threshold_percent' => 60,
        ])->assertRedirect();

        $variances = app(FinancialStatementService::class)->budgetVariance(2026, 12);
        $this->assertCount(1, $variances);
        $this->assertSame(13000.0, $variances->first()['actual_spent']);
        $this->assertSame(7000.0, $variances->first()['remaining']);
        $this->assertSame(65.0, $variances->first()['utilization_percent']);

        // 5. Contra Transfer Bank -> Petty Cash (20,000)
        $this->actingAs($this->financeUser)->post(route('admin.finance.banking.transfer'), [
            'from_account_id' => $bank->id,
            'to_account_id' => $cash->id,
            'amount' => 20000,
            'transfer_date' => '2026-12-07',
            'reference_number' => 'ATM-001',
        ])->assertRedirect(route('admin.finance.banking'));

        // Bank balance = 100,000 + 80,000 - 11,800 - 3,000 - 20,000 = 145,200; Cash = 20,000
        $this->assertSame(145200.0, $bank->glAccount->balance());
        $this->assertSame(20000.0, $cash->glAccount->balance());

        // 6. Bank Reconciliation on Primary Bank for Dec 1..10 (closing 145,200)
        $this->actingAs($this->financeUser)->post(route('admin.finance.reconciliations.store'), [
            'bank_cash_account_id' => $bank->id,
            'statement_start_date' => '2026-12-01',
            'statement_end_date' => '2026-12-10',
            'statement_closing_balance' => 145200,
        ])->assertRedirect();

        $rec = BankReconciliation::with('items')->firstOrFail();
        $itemIds = $rec->items->pluck('id')->all();

        $this->actingAs($this->financeUser)->post(route('admin.finance.reconciliations.finalize', $rec), [
            'cleared_item_ids' => $itemIds,
        ])->assertRedirect(route('admin.finance.reconciliations.show', $rec));

        $this->assertSame('reconciled', $rec->fresh()->status);
        $this->assertSame(145200.0, (float) $rec->fresh()->reconciled_balance);

        // 7. Financial Statements Arithmetic Verification
        $statements = app(FinancialStatementService::class);
        $pnl = $statements->profitAndLoss('2026-12-01', '2026-12-31');
        $this->assertSame(80000.0, $pnl['total_revenue']);
        $this->assertSame(13000.0, $pnl['total_expenses']);
        $this->assertSame(67000.0, $pnl['net_profit']);

        $bs = $statements->balanceSheet('2026-12-31');
        $this->assertTrue($bs['is_balanced']);
        $this->assertSame($bs['total_assets'], $bs['total_liabilities_and_equity']);
        $this->assertSame(167000.0, $bs['total_assets']); // 145,200 Bank + 20,000 Cash + 1,800 GST Input

        $cf = $statements->cashFlowStatement('2026-12-01', '2026-12-31');
        $this->assertSame(0.0, $cf['opening_cash']);
        $this->assertSame(180000.0, $cf['total_inflow']);  // 100k Capital + 80k Client Receipt
        $this->assertSame(14800.0, $cf['total_outflow']);  // 5k + 6.8k + 3k (transfer nets to 0!)
        $this->assertSame(165200.0, $cf['closing_cash']);  // Matches Bank 145,200 + Cash 20,000!

        // 8. Dashboard & Statement Exports (CSV + PDF) + Blade pages
        $dash = $statements->dashboardMetrics(2026, 12);
        $this->assertSame(80000.0, $dash['monthly_revenue']);
        $this->assertSame(13000.0, $dash['monthly_expenses']);
        $this->assertSame(67000.0, $dash['net_profit']);
        $this->assertSame(145200.0, $dash['bank_balance']);
        $this->assertSame(20000.0, $dash['cash_balance']);

        $csvRes = $this->actingAs($this->financeUser)->get(route('admin.finance.statements.export', [
            'statement' => 'pnl',
            'format' => 'csv',
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-31',
        ]));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $this->assertStringContainsString('67000.00', $csvRes->getContent());

        foreach (['pnl', 'balance-sheet', 'cash-flow', 'general-ledger'] as $st) {
            $pdfRes = $this->actingAs($this->financeUser)->get(route('admin.finance.statements.export', [
                'statement' => $st,
                'format' => 'pdf',
                'from_date' => '2026-12-01',
                'to_date' => '2026-12-31',
                'as_of_date' => '2026-12-31',
            ]));
            $pdfRes->assertOk();
            $this->assertSame('application/pdf', $pdfRes->headers->get('Content-Type'));
            $this->assertStringStartsWith('%PDF-1.4', $pdfRes->getContent());
        }

        // Render all Finance UI pages cleanly
        $this->actingAs($this->financeUser)->get(route('admin.finance.dashboard'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.incomes'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.expenses'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.categories'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.vendors'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.recurring'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.banking'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.reconciliations'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.reconciliations.show', $rec))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.coa'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.gl'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.journals'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.budgets'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.statements.pnl'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.statements.balance-sheet'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('admin.finance.statements.cash-flow'))->assertOk();
    }

    public function test_finance_permissions_are_strictly_isolated_from_hr_and_employees(): void
    {
        $routes = [
            'admin.finance.dashboard',
            'admin.finance.incomes',
            'admin.finance.expenses',
            'admin.finance.categories',
            'admin.finance.vendors',
            'admin.finance.recurring',
            'admin.finance.banking',
            'admin.finance.reconciliations',
            'admin.finance.coa',
            'admin.finance.gl',
            'admin.finance.journals',
            'admin.finance.budgets',
            'admin.finance.statements.pnl',
            'admin.finance.statements.balance-sheet',
            'admin.finance.statements.cash-flow',
        ];

        foreach ($routes as $name) {
            $this->actingAs($this->hrUser)->get(route($name))->assertForbidden();
            $this->actingAs($this->employeeUser)->get(route($name))->assertForbidden();
        }

        $this->actingAs($this->hrUser)->post(route('admin.finance.incomes.sync-all-invoices'))->assertForbidden();
        $this->actingAs($this->employeeUser)->post(route('admin.finance.incomes.sync-all-invoices'))->assertForbidden();
    }

    public function test_paid_invoices_display_on_finance_dashboard_and_sync_to_ledger(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 14:00:00'));

        $admin = User::factory()->create([
            'role' => 'administrator',
            'status' => 'active',
        ]);

        // 1. Legacy PAID invoice created without payment rows or GL entries (e.g. before Finance GL setup)
        $legacyPaid = Invoice::create([
            'invoice_number' => 'INV-5-0026',
            'customer_name' => 'Harsh',
            'invoice_date' => '2026-12-02',
            'due_date' => '2026-12-09',
            'currency' => 'INR',
            'subtotal' => 10000,
            'gst_rate' => 18,
            'tax_amount' => 1800,
            'total_amount' => 11800,
            'paid_amount' => 11800,
            'balance_due' => 0,
            'paid_at' => '2026-12-03',
            'status' => Invoice::STATUS_PAID,
        ]);

        $this->actingAs($this->financeUser)
            ->get(route('admin.finance.dashboard'))
            ->assertOk()
            ->assertSee('Paid Invoices')
            ->assertSee('INV-5-0026')
            ->assertSee('Harsh')
            ->assertSee('INR 11,800.00')
            ->assertSee('Sync to Ledger')
            ->assertSee('Sync Invoices to Ledger');

        // Clicking bulk sync posts accrual + receipt for INV-5-0026 without duplication
        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-all-invoices'))
            ->assertRedirect();

        $this->assertSame(1, InvoicePayment::where('invoice_id', $legacyPaid->id)->count());
        $this->assertSame(1, FinanceIncome::where('invoice_id', $legacyPaid->id)->count());
        $this->assertSame(10000.0, FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail()->balance());
        $this->assertSame(11800.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());
        $this->assertSame(0.0, FinanceAccount::where('code', FinanceAccount::CODE_AR)->firstOrFail()->balance());

        // Calling sync again must not duplicate entries
        $this->actingAs($this->financeUser)
            ->post(route('admin.finance.incomes.sync-all-invoices'))
            ->assertRedirect();

        $this->assertSame(1, InvoicePayment::where('invoice_id', $legacyPaid->id)->count());
        $this->assertSame(1, FinanceIncome::where('invoice_id', $legacyPaid->id)->count());

        // 2. New PAID invoice created via AdminInvoiceController without explicit payment lines auto-syncs immediately
        $this->actingAs($admin)->post(route('admin.invoices.store'), [
            'invoice_number' => 'INV-5-0028',
            'status' => Invoice::STATUS_PAID,
            'customer_name' => 'Kiran Tech',
            'invoice_date' => '2026-12-08',
            'due_date' => '2026-12-15',
            'currency' => 'INR',
            'gst_rate' => 18,
            'discount_rate' => 0,
            'items' => [
                [
                    'description' => 'Cloud Setup',
                    'quantity' => 1,
                    'unit_price' => 5000,
                ],
            ],
        ])->assertRedirect(route('admin.invoices'));

        $newPaid = Invoice::where('invoice_number', 'INV-5-0028')->firstOrFail();
        $this->assertSame(1, InvoicePayment::where('invoice_id', $newPaid->id)->count());
        $this->assertSame(1, FinanceIncome::where('invoice_id', $newPaid->id)->count());
        $this->assertSame(15000.0, FinanceAccount::where('code', FinanceAccount::CODE_SERVICE_REVENUE)->firstOrFail()->balance());
        $this->assertSame(17700.0, BankCashAccount::where('account_kind', 'bank')->firstOrFail()->glAccount->balance());

        $this->actingAs($this->financeUser)
            ->get(route('admin.finance.dashboard'))
            ->assertOk()
            ->assertSee('INV-5-0026')
            ->assertSee('INV-5-0028')
            ->assertSee('15,000.00')
            ->assertSee('Synced')
            ->assertDontSee('Sync Invoices to Ledger');
    }

    private function makeUser(string $email, Role $role): User
    {
        return User::create([
            'name' => strstr($email, '@', true),
            'email' => $email,
            'password' => Hash::make('Password@123'),
            'role' => $role->slug === 'employee' ? 'user' : 'admin',
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }
}
