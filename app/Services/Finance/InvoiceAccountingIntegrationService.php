<?php

namespace App\Services\Finance;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceIncome;
use App\Models\Finance\JournalEntry;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\InvoiceRefund;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class InvoiceAccountingIntegrationService
{
    public function __construct(
        protected AccountingEngineService $accounting,
        protected FinanceTransactionService $transactions
    ) {}

    public function isFinanceLedgerReady(): bool
    {
        if (! Schema::hasTable('finance_accounts') || ! Schema::hasTable('bank_cash_accounts') || ! Schema::hasTable('journal_entries')) {
            return false;
        }

        return FinanceAccount::whereIn('code', [
            FinanceAccount::CODE_AR,
            FinanceAccount::CODE_SERVICE_REVENUE,
            FinanceAccount::CODE_GST_OUTPUT,
        ])->count() === 3 && BankCashAccount::where('is_active', true)->exists();
    }

    public function ensureInvoiceAccrued(Invoice $invoice, ?User $actor): ?JournalEntry
    {
        if (! $actor || ! $this->isFinanceLedgerReady()) {
            return null;
        }

        if ($invoice->status === Invoice::STATUS_DRAFT || (float) $invoice->total_amount <= 0) {
            return null;
        }

        $existing = JournalEntry::query()
            ->where('reference_type', 'invoice')
            ->where('reference_id', $invoice->id)
            ->where('entry_type', 'invoice')
            ->first();

        if ($existing) {
            // Re-sync advance if needed
            $this->syncAdvanceReceived($invoice, $actor);

            return $existing;
        }

        // Guard against double-recognizing revenue if invoice payments were previously synced without an accrual entry
        if (FinanceIncome::where('invoice_id', $invoice->id)->exists()) {
            $this->syncAdvanceReceived($invoice, $actor);

            return null;
        }

        $taxableRevenue = round(max(0.0, (float) $invoice->subtotal - (float) $invoice->discount_amount), 2);
        $taxAmount = round((float) $invoice->tax_amount, 2);
        $tdsAmount = round((float) $invoice->tds_amount, 2);
        $arAmount = round((float) $invoice->total_amount, 2);

        if ($taxableRevenue <= 0 && $taxAmount <= 0 && $arAmount > 0) {
            $taxableRevenue = $arAmount;
        }

        $arAccount = $this->systemAccount(FinanceAccount::CODE_AR);
        $revAccount = $this->systemAccount(FinanceAccount::CODE_SERVICE_REVENUE);
        $gstOutAccount = $this->systemAccount(FinanceAccount::CODE_GST_OUTPUT);
        $tdsRecvAccount = $this->systemAccount(FinanceAccount::CODE_TDS_RECEIVABLE);

        $lines = [
            [
                'account_id' => $arAccount->id,
                'debit' => $arAmount,
                'credit' => 0,
                'line_description' => "Receivable for Invoice {$invoice->invoice_number} ({$invoice->customer_name})",
            ],
        ];

        if ($tdsAmount > 0) {
            $lines[] = [
                'account_id' => $tdsRecvAccount->id,
                'debit' => $tdsAmount,
                'credit' => 0,
                'line_description' => "Customer TDS receivable on {$invoice->invoice_number}",
            ];
        }

        if ($taxableRevenue > 0) {
            $lines[] = [
                'account_id' => $revAccount->id,
                'debit' => 0,
                'credit' => $taxableRevenue,
                'line_description' => "Revenue accrued on {$invoice->invoice_number}",
            ];
        }

        if ($taxAmount > 0) {
            $lines[] = [
                'account_id' => $gstOutAccount->id,
                'debit' => 0,
                'credit' => $taxAmount,
                'line_description' => "GST output liability on {$invoice->invoice_number}",
            ];
        }

        $entry = $this->accounting->createAndPostEntry(
            entryDate: ($invoice->invoice_date?->toDateString()) ?? now()->toDateString(),
            entryType: 'invoice',
            description: "Invoice Accrual {$invoice->invoice_number} — {$invoice->customer_name}",
            lines: $lines,
            actor: $actor,
            referenceType: 'invoice',
            referenceId: $invoice->id,
            referenceNumber: $invoice->invoice_number
        );

        $this->syncAdvanceReceived($invoice, $actor);

        return $entry;
    }

    public function syncPayment(Invoice $invoice, InvoicePayment $payment, ?User $actor): ?FinanceIncome
    {
        if (! $actor || ! $this->isFinanceLedgerReady()) {
            return null;
        }

        $this->ensureInvoiceAccrued($invoice, $actor);

        $existing = FinanceIncome::where('invoice_payment_id', $payment->id)->first();
        if ($existing) {
            return $existing;
        }

        return $this->transactions->syncInvoicePaymentToFinance($payment, $actor);
    }

    public function syncAllPayments(Invoice $invoice, ?User $actor): void
    {
        if (! $actor || ! $this->isFinanceLedgerReady()) {
            return;
        }

        if ($invoice->status === Invoice::STATUS_DRAFT || $invoice->status === Invoice::STATUS_CANCELLED) {
            return;
        }

        $this->ensureInvoiceAccrued($invoice, $actor);
        $invoice->load('payments');

        $recordedSum = round((float) $invoice->advance_received + (float) $invoice->payments->sum('amount'), 2);
        $paidTarget = $invoice->status === Invoice::STATUS_PAID
            ? max((float) $invoice->total_amount, (float) $invoice->paid_amount)
            : (float) $invoice->paid_amount;
        $unrecordedPaid = round(max(0.0, $paidTarget - $recordedSum), 2);

        if ($unrecordedPaid > 0.01) {
            $invoice->payments()->create([
                'payment_date' => ($invoice->paid_at?->toDateString()) ?? ($invoice->invoice_date?->toDateString()) ?? now()->toDateString(),
                'payment_method' => $invoice->payment_mode ?: 'Account Transfer',
                'reference_number' => 'SETTLE-'.$invoice->invoice_number.'-'.($invoice->payments->count() + 1),
                'amount' => $unrecordedPaid,
                'notes' => 'Auto-recorded receipt for paid invoice',
                'created_by' => $actor->id,
            ]);
            $invoice->load('payments');
        }

        foreach ($invoice->payments as $payment) {
            if (! FinanceIncome::where('invoice_payment_id', $payment->id)->exists()) {
                $this->transactions->syncInvoicePaymentToFinance($payment, $actor);
            }
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int, int>
     */
    public function unsyncedInvoiceIds(): \Illuminate\Support\Collection
    {
        if (! Schema::hasTable('invoices') || ! Schema::hasTable('journal_entries') || ! Schema::hasTable('finance_incomes')) {
            return collect();
        }

        $accruedIds = JournalEntry::query()
            ->where('reference_type', 'invoice')
            ->whereIn('status', ['posted', 'reversed'])
            ->pluck('reference_id')
            ->flip();

        $incomeByInvoice = FinanceIncome::query()
            ->whereNotNull('invoice_id')
            ->selectRaw('invoice_id, SUM(total_amount) as synced_total')
            ->groupBy('invoice_id')
            ->pluck('synced_total', 'invoice_id');

        $syncedPaymentIds = FinanceIncome::query()
            ->whereNotNull('invoice_payment_id')
            ->pluck('invoice_payment_id')
            ->flip();

        return Invoice::query()
            ->with('payments:id,invoice_id,amount')
            ->whereNotIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_CANCELLED])
            ->where('total_amount', '>', 0)
            ->get()
            ->filter(function (Invoice $invoice) use ($accruedIds, $incomeByInvoice, $syncedPaymentIds): bool {
                $hasAccrual = $accruedIds->has($invoice->id);
                $syncedIncomeTotal = (float) ($incomeByInvoice->get($invoice->id) ?? 0);

                if (! $hasAccrual && $syncedIncomeTotal <= 0) {
                    return true;
                }

                foreach ($invoice->payments as $payment) {
                    if (! $syncedPaymentIds->has($payment->id)) {
                        return true;
                    }
                }

                $recordedSum = round((float) $invoice->advance_received + (float) $invoice->payments->sum('amount'), 2);
                $paidTarget = $invoice->status === Invoice::STATUS_PAID
                    ? max((float) $invoice->total_amount, (float) $invoice->paid_amount)
                    : (float) $invoice->paid_amount;

                return round($paidTarget - $recordedSum, 2) > 0.01;
            })
            ->pluck('id')
            ->values();
    }

    public function syncPendingInvoices(?User $actor): int
    {
        if (! $actor) {
            return 0;
        }

        if (! $this->isFinanceLedgerReady() && Schema::hasTable('finance_accounts') && FinanceAccount::count() === 0) {
            app(\Database\Seeders\FinanceSeeder::class)->run();
        }

        if (! $this->isFinanceLedgerReady()) {
            return 0;
        }

        $ids = $this->unsyncedInvoiceIds();
        if ($ids->isEmpty()) {
            return 0;
        }

        $synced = 0;
        foreach (Invoice::whereIn('id', $ids)->orderBy('id')->get() as $invoice) {
            DB::transaction(function () use ($invoice, $actor): void {
                $this->syncAllPayments($invoice, $actor);
            });
            $synced++;
        }

        return $synced;
    }

    public function reversePaymentAccounting(InvoicePayment $payment, ?User $actor): void
    {
        if (! $actor || ! $this->isFinanceLedgerReady()) {
            return;
        }

        $income = FinanceIncome::with('journalEntry')
            ->where('invoice_payment_id', $payment->id)
            ->first();

        if (! $income) {
            return;
        }

        if ($income->journalEntry && $income->journalEntry->status === 'posted') {
            $this->accounting->reverseEntry(
                original: $income->journalEntry,
                actor: $actor,
                reason: "Invoice payment #{$payment->id} removed"
            );
        }

        $income->update([
            'invoice_payment_id' => null,
            'received_amount' => 0,
            'payment_status' => 'pending',
            'notes' => trim(($income->notes ? $income->notes.' | ' : '')."Payment #{$payment->id} reversed"),
        ]);
    }

    public function handleCancellation(Invoice $invoice, ?User $actor): void
    {
        if (! $actor || ! $this->isFinanceLedgerReady()) {
            return;
        }

        $accrualEntry = JournalEntry::query()
            ->where('reference_type', 'invoice')
            ->where('reference_id', $invoice->id)
            ->where('entry_type', 'invoice')
            ->where('status', 'posted')
            ->first();

        if ($accrualEntry) {
            $this->accounting->reverseEntry(
                original: $accrualEntry,
                actor: $actor,
                reason: "Invoice {$invoice->invoice_number} cancelled"
            );
        }

        $advanceEntry = JournalEntry::query()
            ->where('reference_type', 'invoice_advance')
            ->where('reference_id', $invoice->id)
            ->where('entry_type', 'invoice_payment')
            ->where('status', 'posted')
            ->first();

        if ($advanceEntry) {
            $this->accounting->reverseEntry(
                original: $advanceEntry,
                actor: $actor,
                reason: "Advance reversed due to invoice {$invoice->invoice_number} cancellation"
            );
        }
    }

    /**
     * Record a customer refund against an invoice using proper balanced accounting entries.
     *
     * @param  array<string, mixed>  $data
     */
    public function recordRefund(Invoice $invoice, array $data, User $actor): InvoiceRefund
    {
        $amount = round((float) $data['amount'], 2);
        if ($amount <= 0) {
            throw new InvalidArgumentException('Refund amount must be greater than zero.');
        }

        $alreadyRefunded = (float) InvoiceRefund::where('invoice_id', $invoice->id)->sum('amount');
        $refundableCap = round((float) $invoice->paid_amount - $alreadyRefunded, 2);

        if ($amount > $refundableCap + 0.01) {
            throw new InvalidArgumentException("Refund amount ({$amount}) cannot exceed net refundable paid balance ({$refundableCap}).");
        }

        $bankAccount = ! empty($data['bank_cash_account_id'])
            ? BankCashAccount::findOrFail((int) $data['bank_cash_account_id'])
            : (BankCashAccount::where('is_default', true)->where('account_kind', 'bank')->first()
                ?? BankCashAccount::where('is_active', true)->first());

        return DB::transaction(function () use ($invoice, $data, $actor, $amount, $bankAccount): InvoiceRefund {
            $refund = InvoiceRefund::create([
                'refund_number' => InvoiceRefund::generateNextNumber(),
                'invoice_id' => $invoice->id,
                'bank_cash_account_id' => $bankAccount?->id,
                'refund_date' => Carbon::parse($data['refund_date'])->toDateString(),
                'amount' => $amount,
                'payment_method' => $data['payment_method'] ?? 'Bank Transfer',
                'reference_number' => $data['reference_number'] ?? null,
                'reason' => $data['reason'],
                'created_by' => $actor->id,
            ]);

            if ($this->isFinanceLedgerReady() && $bankAccount) {
                if ($invoice->status === Invoice::STATUS_CANCELLED) {
                    // Invoice accrual was reversed on cancellation: clear resulting customer credit in AR against Bank payout
                    $lines = [
                        [
                            'account_id' => $this->systemAccount(FinanceAccount::CODE_AR)->id,
                            'debit' => $amount,
                            'credit' => 0,
                            'line_description' => "Customer refund settlement ({$invoice->invoice_number})",
                        ],
                        [
                            'account_id' => $bankAccount->finance_account_id,
                            'debit' => 0,
                            'credit' => $amount,
                            'line_description' => "Refund paid to {$invoice->customer_name}",
                        ],
                    ];
                } else {
                    // Active/Paid invoice refund / credit note: Debit Revenue + GST Output proportionally, Credit Bank
                    $invTotal = max(0.01, (float) $invoice->total_amount);
                    $ratio = min(1.0, $amount / $invTotal);
                    $taxPortion = round((float) $invoice->tax_amount * $ratio, 2);
                    $revPortion = round($amount - $taxPortion, 2);

                    $lines = [];
                    if ($revPortion > 0) {
                        $lines[] = [
                            'account_id' => $this->systemAccount(FinanceAccount::CODE_SERVICE_REVENUE)->id,
                            'debit' => $revPortion,
                            'credit' => 0,
                            'line_description' => "Revenue credit refund on {$invoice->invoice_number}",
                        ];
                    }
                    if ($taxPortion > 0) {
                        $lines[] = [
                            'account_id' => $this->systemAccount(FinanceAccount::CODE_GST_OUTPUT)->id,
                            'debit' => $taxPortion,
                            'credit' => 0,
                            'line_description' => "GST output reversal on {$invoice->invoice_number} refund",
                        ];
                    }
                    $lines[] = [
                        'account_id' => $bankAccount->finance_account_id,
                        'debit' => 0,
                        'credit' => $amount,
                        'line_description' => "Refund payout ({$refund->refund_number}) to {$invoice->customer_name}",
                    ];
                }

                $entry = $this->accounting->createAndPostEntry(
                    entryDate: $refund->refund_date->toDateString(),
                    entryType: 'adjustment',
                    description: "Invoice Refund {$refund->refund_number} ({$invoice->invoice_number}): {$refund->reason}",
                    lines: $lines,
                    actor: $actor,
                    referenceType: 'invoice_refund',
                    referenceId: $refund->id,
                    referenceNumber: $refund->refund_number
                );

                $refund->update(['journal_entry_id' => $entry->id]);
            }

            AuditLogger::log(
                action: 'invoice_refund_recorded',
                auditable: $refund,
                summary: "Recorded refund {$refund->refund_number} ({$amount}) on {$invoice->invoice_number}",
                newValues: ['invoice_id' => $invoice->id, 'amount' => $amount, 'reason' => $refund->reason]
            );

            return $refund->fresh('journalEntry');
        });
    }

    private function syncAdvanceReceived(Invoice $invoice, User $actor): void
    {
        $advance = round((float) $invoice->advance_received, 2);
        if ($advance <= 0) {
            return;
        }

        $exists = JournalEntry::query()
            ->where('reference_type', 'invoice_advance')
            ->where('reference_id', $invoice->id)
            ->exists();

        if ($exists) {
            return;
        }

        $bank = BankCashAccount::where('is_default', true)->where('account_kind', 'bank')->first()
            ?? BankCashAccount::where('is_active', true)->first();

        if (! $bank) {
            return;
        }

        $arAccount = $this->systemAccount(FinanceAccount::CODE_AR);

        $this->accounting->createAndPostEntry(
            entryDate: ($invoice->invoice_date?->toDateString()) ?? now()->toDateString(),
            entryType: 'invoice_payment',
            description: "Advance received on Invoice {$invoice->invoice_number}",
            lines: [
                [
                    'account_id' => $bank->finance_account_id,
                    'debit' => $advance,
                    'credit' => 0,
                    'line_description' => "Advance receipt ({$invoice->invoice_number})",
                ],
                [
                    'account_id' => $arAccount->id,
                    'debit' => 0,
                    'credit' => $advance,
                    'line_description' => "Advance applied against {$invoice->invoice_number}",
                ],
            ],
            actor: $actor,
            referenceType: 'invoice_advance',
            referenceId: $invoice->id,
            referenceNumber: $invoice->invoice_number.'-ADV'
        );
    }

    private function systemAccount(string $code): FinanceAccount
    {
        return FinanceAccount::where('code', $code)->firstOrFail();
    }
}
