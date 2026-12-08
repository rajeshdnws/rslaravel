<?php

namespace App\Services\Finance;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\BankReconciliation;
use App\Models\Finance\BankReconciliationItem;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceExpense;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Finance\JournalEntryLine;
use App\Models\Finance\RecurringExpense;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Payroll\PayrollAccountingEntry;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FinanceTransactionService
{
    public function __construct(protected AccountingEngineService $accounting) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordIncome(array $data, User $actor): FinanceIncome
    {
        $subtotal = round((float) ($data['subtotal'] ?? 0), 2);
        $taxAmount = round((float) ($data['tax_amount'] ?? 0), 2);
        $tdsDeducted = round((float) ($data['tds_deducted'] ?? 0), 2);
        $totalAmount = round($subtotal + $taxAmount, 2);

        if ($totalAmount <= 0) {
            throw new InvalidArgumentException('Total income amount must be greater than zero.');
        }

        $receivedAmount = isset($data['received_amount'])
            ? round((float) $data['received_amount'], 2)
            : (isset($data['deposit_account_id']) && $data['deposit_account_id'] ? round($totalAmount - $tdsDeducted, 2) : 0.0);

        $depositAccount = ! empty($data['deposit_account_id'])
            ? BankCashAccount::findOrFail((int) $data['deposit_account_id'])
            : null;

        if ($receivedAmount > 0 && ! $depositAccount) {
            throw new InvalidArgumentException('Select a Bank or Cash account when recording received income.');
        }

        $netExpected = round($totalAmount - $tdsDeducted, 2);
        if ($receivedAmount > $netExpected + 0.01) {
            throw new InvalidArgumentException('Received amount cannot exceed total invoice/income net of TDS.');
        }

        $receivableLeft = round(max(0.0, $netExpected - $receivedAmount), 2);
        $status = match (true) {
            $receivedAmount <= 0 => 'pending',
            $receivableLeft <= 0 => 'received',
            default => 'partial',
        };

        $revenueAccount = FinanceAccount::findOrFail((int) $data['revenue_account_id']);
        $arAccount = $this->systemAccount(FinanceAccount::CODE_AR);
        $gstOutputAccount = $this->systemAccount(FinanceAccount::CODE_GST_OUTPUT);
        $tdsReceivableAccount = $this->systemAccount(FinanceAccount::CODE_TDS_RECEIVABLE);

        $lines = [];
        if ($receivedAmount > 0 && $depositAccount) {
            $lines[] = [
                'account_id' => $depositAccount->finance_account_id,
                'debit' => $receivedAmount,
                'credit' => 0,
                'line_description' => "Receipt from {$data['customer_name']}",
            ];
        }
        if ($tdsDeducted > 0) {
            $lines[] = [
                'account_id' => $tdsReceivableAccount->id,
                'debit' => $tdsDeducted,
                'credit' => 0,
                'line_description' => "TDS deducted by {$data['customer_name']}",
            ];
        }
        if ($receivableLeft > 0) {
            $lines[] = [
                'account_id' => $arAccount->id,
                'debit' => $receivableLeft,
                'credit' => 0,
                'line_description' => "Receivable from {$data['customer_name']}",
            ];
        }
        if ($subtotal > 0) {
            $lines[] = [
                'account_id' => $revenueAccount->id,
                'debit' => 0,
                'credit' => $subtotal,
                'line_description' => $data['description'],
            ];
        }
        if ($taxAmount > 0) {
            $lines[] = [
                'account_id' => $gstOutputAccount->id,
                'debit' => 0,
                'credit' => $taxAmount,
                'line_description' => "GST output on {$data['description']}",
            ];
        }

        return DB::transaction(function () use (
            $data,
            $actor,
            $subtotal,
            $taxAmount,
            $tdsDeducted,
            $totalAmount,
            $receivedAmount,
            $status,
            $depositAccount,
            $revenueAccount,
            $lines
        ): FinanceIncome {
            $income = FinanceIncome::create([
                'income_number' => FinanceIncome::generateNextNumber(),
                'income_date' => Carbon::parse($data['income_date'])->toDateString(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'] ?? null,
                'invoice_id' => $data['invoice_id'] ?? null,
                'invoice_payment_id' => $data['invoice_payment_id'] ?? null,
                'revenue_account_id' => $revenueAccount->id,
                'deposit_account_id' => $depositAccount?->id,
                'payment_method' => $data['payment_method'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'tds_deducted' => $tdsDeducted,
                'total_amount' => $totalAmount,
                'received_amount' => $receivedAmount,
                'payment_status' => $status,
                'description' => $data['description'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            $entry = $this->accounting->createAndPostEntry(
                entryDate: $income->income_date->toDateString(),
                entryType: 'income',
                description: "Income {$income->income_number}: {$income->customer_name} - {$income->description}",
                lines: $lines,
                actor: $actor,
                referenceType: 'finance_income',
                referenceId: $income->id,
                referenceNumber: $income->income_number
            );

            $income->update(['journal_entry_id' => $entry->id]);

            AuditLogger::log('finance_income_recorded', $income, "Recorded income {$income->income_number} ({$income->total_amount})");

            return $income->fresh(['journalEntry', 'depositAccount', 'revenueAccount']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordExpense(array $data, User $actor): FinanceExpense
    {
        $amount = round((float) ($data['amount'] ?? 0), 2);
        $taxAmount = round((float) ($data['tax_amount'] ?? 0), 2);
        $totalAmount = round($amount + $taxAmount, 2);

        if ($totalAmount <= 0) {
            throw new InvalidArgumentException('Total expense amount must be greater than zero.');
        }

        $paidAmount = isset($data['paid_amount'])
            ? round((float) $data['paid_amount'], 2)
            : (! empty($data['payment_account_id']) ? $totalAmount : 0.0);

        $paymentAccount = ! empty($data['payment_account_id'])
            ? BankCashAccount::findOrFail((int) $data['payment_account_id'])
            : null;

        if ($paidAmount > 0 && ! $paymentAccount) {
            throw new InvalidArgumentException('Select a Bank or Cash account for paid expense amount.');
        }

        if ($paidAmount > $totalAmount + 0.01) {
            throw new InvalidArgumentException('Paid amount cannot exceed total expense.');
        }

        $unpaidBalance = round(max(0.0, $totalAmount - $paidAmount), 2);
        $status = match (true) {
            $paidAmount <= 0 => 'unpaid',
            $unpaidBalance <= 0 => 'paid',
            default => 'partial',
        };

        $category = ExpenseCategory::with('glAccount')->findOrFail((int) $data['expense_category_id']);
        $apAccount = $this->systemAccount(FinanceAccount::CODE_AP);
        $gstInputAccount = $this->systemAccount(FinanceAccount::CODE_GST_INPUT);

        $lines = [
            [
                'account_id' => $category->finance_account_id,
                'debit' => $amount,
                'credit' => 0,
                'line_description' => "{$category->name}: {$data['description']}",
            ],
        ];

        if ($taxAmount > 0) {
            $lines[] = [
                'account_id' => $gstInputAccount->id,
                'debit' => $taxAmount,
                'credit' => 0,
                'line_description' => "Input GST on {$data['description']}",
            ];
        }

        if ($paidAmount > 0 && $paymentAccount) {
            $lines[] = [
                'account_id' => $paymentAccount->finance_account_id,
                'debit' => 0,
                'credit' => $paidAmount,
                'line_description' => "Paid via {$paymentAccount->account_name}",
            ];
        }

        if ($unpaidBalance > 0) {
            $lines[] = [
                'account_id' => $apAccount->id,
                'debit' => 0,
                'credit' => $unpaidBalance,
                'line_description' => 'Vendor payable balance',
            ];
        }

        return DB::transaction(function () use (
            $data,
            $actor,
            $amount,
            $taxAmount,
            $totalAmount,
            $paidAmount,
            $status,
            $category,
            $paymentAccount,
            $lines
        ): FinanceExpense {
            $expense = FinanceExpense::create([
                'expense_number' => FinanceExpense::generateNextNumber(),
                'expense_date' => Carbon::parse($data['expense_date'])->toDateString(),
                'vendor_id' => $data['vendor_id'] ?? null,
                'expense_category_id' => $category->id,
                'recurring_expense_id' => $data['recurring_expense_id'] ?? null,
                'payment_account_id' => $paymentAccount?->id,
                'payment_method' => $data['payment_method'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'amount' => $amount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'payment_status' => $status,
                'due_date' => ! empty($data['due_date']) ? Carbon::parse($data['due_date'])->toDateString() : null,
                'description' => $data['description'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            $entry = $this->accounting->createAndPostEntry(
                entryDate: $expense->expense_date->toDateString(),
                entryType: 'expense',
                description: "Expense {$expense->expense_number}: {$expense->description}",
                lines: $lines,
                actor: $actor,
                referenceType: 'finance_expense',
                referenceId: $expense->id,
                referenceNumber: $expense->expense_number
            );

            $expense->update(['journal_entry_id' => $entry->id]);

            AuditLogger::log('finance_expense_recorded', $expense, "Recorded expense {$expense->expense_number} ({$expense->total_amount})");

            return $expense->fresh(['journalEntry', 'category', 'vendor']);
        });
    }

    public function settleExpensePayment(
        FinanceExpense $expense,
        BankCashAccount $paymentAccount,
        float $amount,
        User $actor,
        string $paymentDate,
        ?string $method = 'Bank Transfer',
        ?string $referenceNumber = null
    ): FinanceExpense {
        $due = $expense->balanceDue();
        if ($due <= 0) {
            throw new InvalidArgumentException("Expense {$expense->expense_number} is already fully paid.");
        }

        $payAmount = round($amount, 2);
        if ($payAmount <= 0 || $payAmount > $due + 0.01) {
            throw new InvalidArgumentException("Settlement amount must be between 0.01 and {$due}.");
        }

        $apAccount = $this->systemAccount(FinanceAccount::CODE_AP);

        return DB::transaction(function () use ($expense, $paymentAccount, $payAmount, $actor, $paymentDate, $method, $referenceNumber, $apAccount): FinanceExpense {
            $this->accounting->createAndPostEntry(
                entryDate: $paymentDate,
                entryType: 'adjustment',
                description: "Bill settlement for {$expense->expense_number}",
                lines: [
                    [
                        'account_id' => $apAccount->id,
                        'debit' => $payAmount,
                        'credit' => 0,
                        'line_description' => "Clear payable for {$expense->expense_number}",
                    ],
                    [
                        'account_id' => $paymentAccount->finance_account_id,
                        'debit' => 0,
                        'credit' => $payAmount,
                        'line_description' => "Payment out from {$paymentAccount->account_name}",
                    ],
                ],
                actor: $actor,
                referenceType: 'finance_expense_settlement',
                referenceId: (int) ($expense->id * 10000 + random_int(1, 999)),
                referenceNumber: $referenceNumber ?: $expense->expense_number
            );

            $newPaid = round((float) $expense->paid_amount + $payAmount, 2);
            $expense->update([
                'paid_amount' => $newPaid,
                'payment_account_id' => $paymentAccount->id,
                'payment_method' => $method,
                'reference_number' => $referenceNumber ?? $expense->reference_number,
                'payment_status' => $newPaid >= (float) $expense->total_amount - 0.01 ? 'paid' : 'partial',
            ]);

            AuditLogger::log('finance_expense_settled', $expense, "Paid {$payAmount} towards {$expense->expense_number}");

            return $expense->fresh();
        });
    }

    /**
     * Sync an invoice payment into Finance Income & GL without modifying existing Invoice records.
     */
    public function syncInvoicePaymentToFinance(
        InvoicePayment $payment,
        User $actor,
        ?BankCashAccount $depositAccount = null
    ): FinanceIncome {
        $existingIncome = FinanceIncome::where('invoice_payment_id', $payment->id)->first();
        if ($existingIncome) {
            throw new InvalidArgumentException("Payment #{$payment->id} is already synced as {$existingIncome->income_number}.");
        }

        $payment->loadMissing('invoice');
        $invoice = $payment->invoice;
        if (! $invoice) {
            throw new InvalidArgumentException('Parent invoice not found for this payment.');
        }

        $depositAccount ??= BankCashAccount::where('account_kind', $payment->payment_method === 'Cash' ? 'cash' : 'bank')
            ->where('is_default', true)
            ->first()
            ?? BankCashAccount::where('is_active', true)->firstOrFail();

        $revenueAccount = $this->systemAccount(FinanceAccount::CODE_SERVICE_REVENUE);
        $gstOutputAccount = $this->systemAccount(FinanceAccount::CODE_GST_OUTPUT);
        $arAccount = $this->systemAccount(FinanceAccount::CODE_AR);

        $invoiceAccrued = JournalEntry::query()
            ->where('reference_type', 'invoice')
            ->where('reference_id', $invoice->id)
            ->where('entry_type', 'invoice')
            ->exists();

        $payAmount = round((float) $payment->amount, 2);
        if ($payAmount <= 0) {
            throw new InvalidArgumentException('Invoice payment amount must be positive.');
        }

        if ($invoiceAccrued) {
            // Invoice already accrued to AR -> receipt clears AR
            $lines = [
                [
                    'account_id' => $depositAccount->finance_account_id,
                    'debit' => $payAmount,
                    'credit' => 0,
                    'line_description' => "Payment received against {$invoice->invoice_number}",
                ],
                [
                    'account_id' => $arAccount->id,
                    'debit' => 0,
                    'credit' => $payAmount,
                    'line_description' => "Clear AR for {$invoice->invoice_number}",
                ],
            ];
            $subtotal = $payAmount;
            $tax = 0.0;
        } else {
            // Pro-rate tax vs subtotal proportionally from original invoice
            $invTotal = max(0.01, (float) $invoice->total_amount);
            $ratio = min(1.0, $payAmount / $invTotal);
            $tax = round((float) $invoice->tax_amount * $ratio, 2);
            $subtotal = round($payAmount - $tax, 2);

            $lines = [
                [
                    'account_id' => $depositAccount->finance_account_id,
                    'debit' => $payAmount,
                    'credit' => 0,
                    'line_description' => "Customer receipt ({$invoice->invoice_number})",
                ],
                [
                    'account_id' => $revenueAccount->id,
                    'debit' => 0,
                    'credit' => $subtotal,
                    'line_description' => "Revenue from {$invoice->invoice_number} ({$invoice->customer_name})",
                ],
            ];

            if ($tax > 0) {
                $lines[] = [
                    'account_id' => $gstOutputAccount->id,
                    'debit' => 0,
                    'credit' => $tax,
                    'line_description' => "GST output on {$invoice->invoice_number}",
                ];
            }
        }

        return DB::transaction(function () use (
            $payment,
            $invoice,
            $depositAccount,
            $revenueAccount,
            $actor,
            $subtotal,
            $tax,
            $payAmount,
            $lines
        ): FinanceIncome {
            $income = FinanceIncome::create([
                'income_number' => FinanceIncome::generateNextNumber(),
                'income_date' => $payment->payment_date->toDateString(),
                'customer_name' => $invoice->customer_name,
                'customer_email' => $invoice->customer_email,
                'invoice_id' => $invoice->id,
                'invoice_payment_id' => $payment->id,
                'revenue_account_id' => $revenueAccount->id,
                'deposit_account_id' => $depositAccount->id,
                'payment_method' => $payment->payment_method,
                'reference_number' => $payment->reference_number ?: $invoice->invoice_number,
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'tds_deducted' => 0,
                'total_amount' => $payAmount,
                'received_amount' => $payAmount,
                'payment_status' => 'received',
                'description' => "Invoice Payment Receipt ({$invoice->invoice_number})",
                'notes' => $payment->notes,
                'created_by' => $actor->id,
            ]);

            $entry = $this->accounting->createAndPostEntry(
                entryDate: $payment->payment_date->toDateString(),
                entryType: 'invoice_payment',
                description: "Customer payment against Invoice {$invoice->invoice_number} ({$invoice->customer_name})",
                lines: $lines,
                actor: $actor,
                referenceType: 'invoice_payment',
                referenceId: $payment->id,
                referenceNumber: $payment->reference_number ?: $invoice->invoice_number
            );

            $income->update(['journal_entry_id' => $entry->id]);

            AuditLogger::log('invoice_payment_synced_to_finance', $income, "Synced payment #{$payment->id} ({$invoice->invoice_number}) into Finance GL");

            return $income->fresh(['journalEntry', 'invoice', 'invoicePayment']);
        });
    }

    /**
     * Post an approved PayrollAccountingEntry into the main Finance General Ledger without duplicates.
     */
    public function syncPayrollToFinanceLedger(PayrollAccountingEntry $payrollEntry, User $actor): JournalEntry
    {
        $payrollEntry->loadMissing('lines');
        if ($payrollEntry->lines->isEmpty()) {
            throw new InvalidArgumentException("Payroll entry {$payrollEntry->entry_number} has no journal lines.");
        }

        $lines = [];
        foreach ($payrollEntry->lines as $pLine) {
            $glAccount = FinanceAccount::where('code', $pLine->account_code)->first()
                ?? ($pLine->entry_side === 'debit'
                    ? $this->systemAccount(FinanceAccount::CODE_SALARY_EXPENSE)
                    : $this->systemAccount(FinanceAccount::CODE_SALARY_PAYABLE));

            $lines[] = [
                'account_id' => $glAccount->id,
                'debit' => $pLine->entry_side === 'debit' ? (float) $pLine->amount : 0,
                'credit' => $pLine->entry_side === 'credit' ? (float) $pLine->amount : 0,
                'line_description' => $pLine->narration ?: $pLine->account_name,
            ];
        }

        return $this->accounting->createAndPostEntry(
            entryDate: $payrollEntry->posting_date->toDateString(),
            entryType: 'payroll',
            description: $payrollEntry->description,
            lines: $lines,
            actor: $actor,
            referenceType: 'payroll_accounting_entry',
            referenceId: $payrollEntry->id,
            referenceNumber: $payrollEntry->entry_number
        );
    }

    /**
     * Generate due expenses from active RecurringExpense templates.
     */
    public function processDueRecurringExpenses(User $actor, ?Carbon $asOf = null): int
    {
        $asOfDate = ($asOf ?? today())->toDateString();

        $dueTemplates = RecurringExpense::query()
            ->where('is_active', true)
            ->whereDate('next_due_date', '<=', $asOfDate)
            ->where(function ($q) use ($asOfDate): void {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $asOfDate);
            })
            ->get();

        $createdCount = 0;

        foreach ($dueTemplates as $template) {
            $alreadyGeneratedForDueDate = FinanceExpense::query()
                ->where('recurring_expense_id', $template->id)
                ->whereDate('expense_date', $template->next_due_date->toDateString())
                ->exists();

            if ($alreadyGeneratedForDueDate) {
                $template->update([
                    'last_generated_date' => $template->next_due_date->toDateString(),
                    'next_due_date' => $template->computeNextDateAfter($template->next_due_date)->toDateString(),
                ]);
                continue;
            }

            DB::transaction(function () use ($template, $actor, &$createdCount): void {
                $dueDate = $template->next_due_date->copy();
                $total = round((float) $template->amount + (float) $template->tax_amount, 2);

                $this->recordExpense([
                    'expense_date' => $dueDate->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'vendor_id' => $template->vendor_id,
                    'expense_category_id' => $template->expense_category_id,
                    'recurring_expense_id' => $template->id,
                    'payment_account_id' => $template->auto_post ? $template->payment_account_id : null,
                    'paid_amount' => ($template->auto_post && $template->payment_account_id) ? $total : 0,
                    'amount' => (float) $template->amount,
                    'tax_amount' => (float) $template->tax_amount,
                    'description' => "{$template->title} ({$template->template_code})",
                ], $actor);

                $nextDate = $template->computeNextDateAfter($dueDate);
                $template->update([
                    'last_generated_date' => $dueDate->toDateString(),
                    'next_due_date' => $nextDate->toDateString(),
                ]);

                $createdCount++;
            });
        }

        return $createdCount;
    }

    public function startReconciliation(
        BankCashAccount $account,
        string $startDate,
        string $endDate,
        float $statementClosingBalance,
        User $actor,
        ?string $notes = null
    ): BankReconciliation {
        $account->loadMissing('glAccount');
        $bookBalance = $account->glAccount ? $account->glAccount->balance($endDate) : (float) $account->opening_balance;

        $lines = JournalEntryLine::query()
            ->with('journalEntry')
            ->where('account_id', $account->finance_account_id)
            ->whereHas('journalEntry', function ($q) use ($startDate, $endDate): void {
                $q->whereIn('status', ['posted', 'reversed'])
                    ->whereDate('entry_date', '>=', $startDate)
                    ->whereDate('entry_date', '<=', $endDate);
            })
            ->get();

        return DB::transaction(function () use ($account, $startDate, $endDate, $statementClosingBalance, $bookBalance, $lines, $actor, $notes): BankReconciliation {
            $rec = BankReconciliation::create([
                'bank_cash_account_id' => $account->id,
                'reconciliation_number' => BankReconciliation::generateNextNumber(),
                'statement_start_date' => $startDate,
                'statement_end_date' => $endDate,
                'statement_closing_balance' => round($statementClosingBalance, 2),
                'book_balance' => round($bookBalance, 2),
                'reconciled_balance' => round((float) $account->opening_balance, 2),
                'difference_amount' => round($statementClosingBalance - $bookBalance, 2),
                'status' => 'draft',
                'notes' => $notes,
                'created_by' => $actor->id,
            ]);

            foreach ($lines as $line) {
                $signedAmount = round((float) $line->debit - (float) $line->credit, 2);
                BankReconciliationItem::create([
                    'bank_reconciliation_id' => $rec->id,
                    'journal_entry_line_id' => $line->id,
                    'transaction_date' => $line->journalEntry->entry_date->toDateString(),
                    'description' => $line->line_description ?: $line->journalEntry->description,
                    'amount' => $signedAmount,
                    'is_cleared' => (bool) $line->is_reconciled,
                ]);
            }

            AuditLogger::log('bank_reconciliation_started', $rec, "Started reconciliation {$rec->reconciliation_number} for {$account->account_name}");

            return $rec->fresh('items');
        });
    }

    /**
     * @param  array<int, int>  $clearedItemIds
     */
    public function finalizeReconciliation(BankReconciliation $rec, array $clearedItemIds, User $actor): BankReconciliation
    {
        if ($rec->status === 'reconciled') {
            throw new InvalidArgumentException("Reconciliation {$rec->reconciliation_number} is already finalized.");
        }

        $rec->loadMissing(['account', 'items.journalLine']);

        return DB::transaction(function () use ($rec, $clearedItemIds, $actor): BankReconciliation {
            $clearedSet = array_map('intval', $clearedItemIds);

            $priorReconciledSum = (float) JournalEntryLine::query()
                ->where('account_id', $rec->account->finance_account_id)
                ->where('is_reconciled', true)
                ->whereHas('journalEntry', fn ($q) => $q->whereDate('entry_date', '<', $rec->statement_start_date->toDateString()))
                ->selectRaw('COALESCE(SUM(debit - credit), 0) as net')
                ->value('net');

            $clearedInPeriod = 0.0;
            foreach ($rec->items as $item) {
                $isCleared = in_array($item->id, $clearedSet, true);
                $item->update(['is_cleared' => $isCleared]);

                if ($item->journalLine) {
                    $item->journalLine->update([
                        'is_reconciled' => $isCleared,
                        'reconciled_at' => $isCleared ? now() : null,
                    ]);
                }

                if ($isCleared) {
                    $clearedInPeriod = round($clearedInPeriod + (float) $item->amount, 2);
                }
            }

            $reconciledBalance = round((float) $rec->account->opening_balance + $priorReconciledSum + $clearedInPeriod, 2);
            $difference = round((float) $rec->statement_closing_balance - $reconciledBalance, 2);

            if (abs($difference) >= 0.01) {
                throw new InvalidArgumentException("Cannot finalize reconciliation: Statement closing balance ({$rec->statement_closing_balance}) differs from cleared balance ({$reconciledBalance}) by {$difference}.");
            }

            $rec->update([
                'reconciled_balance' => $reconciledBalance,
                'difference_amount' => 0,
                'status' => 'reconciled',
                'reconciled_by' => $actor->id,
                'reconciled_at' => now(),
            ]);

            AuditLogger::log('bank_reconciliation_finalized', $rec, "Finalized {$rec->reconciliation_number} (Cleared Balance: {$reconciledBalance})");

            return $rec->fresh('items');
        });
    }

    public function systemAccount(string $code): FinanceAccount
    {
        return FinanceAccount::where('code', $code)->firstOrFail();
    }
}
