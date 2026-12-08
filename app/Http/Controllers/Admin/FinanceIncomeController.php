<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance\BankCashAccount;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Services\Finance\FinanceTransactionService;
use App\Services\Finance\InvoiceAccountingIntegrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use InvalidArgumentException;

class FinanceIncomeController extends Controller
{
    public function __construct(
        protected FinanceTransactionService $transactions,
        protected InvoiceAccountingIntegrationService $invoiceAccounting
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $incomesQuery = FinanceIncome::query()
            ->with(['invoice', 'revenueAccount', 'depositAccount', 'journalEntry'])
            ->latest('income_date')
            ->latest('id');

        if ($search !== '') {
            $incomesQuery->where(function ($q) use ($search): void {
                $q->where('income_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status !== '' && array_key_exists($status, FinanceIncome::STATUSES)) {
            $incomesQuery->where('payment_status', $status);
        }

        $syncedPaymentIds = FinanceIncome::whereNotNull('invoice_payment_id')->pluck('invoice_payment_id')->all();
        $pendingInvoicePayments = InvoicePayment::with('invoice')
            ->whereNotIn('id', $syncedPaymentIds)
            ->latest('payment_date')
            ->limit(15)
            ->get();

        $syncedPayrollIds = JournalEntry::where('reference_type', 'payroll_accounting_entry')
            ->whereNotNull('reference_id')
            ->pluck('reference_id')
            ->all();
        $pendingPayrollEntries = PayrollAccountingEntry::whereNotIn('id', $syncedPayrollIds)
            ->latest('posting_date')
            ->get();

        return view('admin.finance.incomes', [
            'incomes' => $incomesQuery->paginate(20)->withQueryString(),
            'revenueAccounts' => FinanceAccount::where('account_type', 'revenue')->where('is_active', true)->orderBy('code')->get(),
            'depositAccounts' => BankCashAccount::where('is_active', true)->orderBy('account_kind')->orderBy('account_name')->get(),
            'pendingInvoicePayments' => $pendingInvoicePayments,
            'pendingPayrollEntries' => $pendingPayrollEntries,
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'income_date' => ['required', 'date'],
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'revenue_account_id' => ['required', 'integer', 'exists:finance_accounts,id'],
            'deposit_account_id' => ['nullable', 'integer', 'exists:bank_cash_accounts,id'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'subtotal' => ['required', 'numeric', 'gt:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'tds_deducted' => ['nullable', 'numeric', 'min:0'],
            'received_amount' => ['nullable', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $income = $this->transactions->recordIncome($validated, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('admin.finance.incomes')
            ->with('status', "Customer income {$income->income_number} recorded and posted to GL ({$income->journalEntry?->entry_number}).");
    }

    public function syncInvoicePayment(Request $request, InvoicePayment $payment): RedirectResponse
    {
        try {
            $income = $this->transactions->syncInvoicePaymentToFinance($payment, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Invoice payment synced as {$income->income_number} ({$income->journalEntry?->entry_number}).");
    }

    public function syncSingleInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        if (in_array($invoice->status, [Invoice::STATUS_DRAFT, Invoice::STATUS_CANCELLED], true) || (float) $invoice->total_amount <= 0) {
            return back()->with('alert', "Invoice {$invoice->invoice_number} is draft, cancelled, or zero-value and cannot be synced.");
        }

        if (! $this->invoiceAccounting->isFinanceLedgerReady() && Schema::hasTable('finance_accounts')) {
            app(\Database\Seeders\FinanceSeeder::class)->run();
        }

        try {
            DB::transaction(function () use ($invoice, $request): void {
                $this->invoiceAccounting->syncAllPayments($invoice->fresh(), $request->user());
            });
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Invoice {$invoice->invoice_number} synced to the Finance Ledger.");
    }

    public function syncAllInvoices(Request $request): RedirectResponse
    {
        $count = $this->invoiceAccounting->syncPendingInvoices($request->user());

        return back()->with(
            'status',
            $count > 0
                ? "Synced {$count} pending invoice(s) and receipts to the Finance Ledger."
                : 'All eligible invoices are already synced to the Finance Ledger.'
        );
    }

    public function syncPayrollEntry(Request $request, PayrollAccountingEntry $payrollEntry): RedirectResponse
    {
        try {
            $entry = $this->transactions->syncPayrollToFinanceLedger($payrollEntry, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('alert', $e->getMessage());
        }

        return back()->with('status', "Payroll accounting batch {$payrollEntry->entry_number} posted to Finance GL as {$entry->entry_number}.");
    }
}
