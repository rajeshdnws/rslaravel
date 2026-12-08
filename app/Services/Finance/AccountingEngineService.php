<?php

namespace App\Services\Finance;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\JournalEntry;
use App\Models\Finance\JournalEntryLine;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AccountingEngineService
{
    /**
     * Create and immediately post a balanced double-entry journal entry.
     *
     * @param  array<int, array<string, mixed>>  $lines
     */
    public function createAndPostEntry(
        string $entryDate,
        string $entryType,
        string $description,
        array $lines,
        User $actor,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $referenceNumber = null,
        ?int $reversedEntryId = null,
        ?string $entryPrefix = 'JE'
    ): JournalEntry {
        [$normalizedLines, $totalDebit, $totalCredit] = $this->validateAndNormalizeLines($lines);

        if ($referenceType !== null && $referenceId !== null) {
            $duplicate = JournalEntry::query()
                ->where('reference_type', $referenceType)
                ->where('reference_id', $referenceId)
                ->where('entry_type', $entryType)
                ->first();

            if ($duplicate) {
                throw new InvalidArgumentException("Duplicate financial posting prevented: {$duplicate->entry_number} already exists for this reference.");
            }
        }

        return DB::transaction(function () use (
            $entryDate,
            $entryType,
            $description,
            $normalizedLines,
            $totalDebit,
            $totalCredit,
            $actor,
            $referenceType,
            $referenceId,
            $referenceNumber,
            $reversedEntryId,
            $entryPrefix
        ): JournalEntry {
            $entry = JournalEntry::create([
                'entry_number' => JournalEntry::generateNextNumber($entryPrefix ?? 'JE'),
                'entry_date' => Carbon::parse($entryDate)->toDateString(),
                'entry_type' => $entryType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'reference_number' => $referenceNumber,
                'description' => $description,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'posted',
                'reversed_entry_id' => $reversedEntryId,
                'posted_by' => $actor->id,
                'posted_at' => now(),
                'created_by' => $actor->id,
            ]);

            foreach ($normalizedLines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    ...$line,
                ]);
            }

            $this->syncAffectedBankCashBalances(collect($normalizedLines)->pluck('account_id')->unique()->all());

            AuditLogger::log(
                action: 'journal_entry_posted',
                auditable: $entry,
                summary: "Posted {$entry->entry_number} ({$entryType}) Dr/Cr: {$totalDebit}",
                newValues: [
                    'entry_number' => $entry->entry_number,
                    'entry_type' => $entryType,
                    'total_debit' => $totalDebit,
                    'total_credit' => $totalCredit,
                    'reference_number' => $referenceNumber,
                ]
            );

            return $entry->fresh('lines.account');
        });
    }

    /**
     * Save an unposted draft journal entry (editable before posting).
     *
     * @param  array<int, array<string, mixed>>  $lines
     */
    public function saveDraftEntry(
        string $entryDate,
        string $entryType,
        string $description,
        array $lines,
        User $actor
    ): JournalEntry {
        [$normalizedLines, $totalDebit, $totalCredit] = $this->validateAndNormalizeLines($lines);

        return DB::transaction(function () use ($entryDate, $entryType, $description, $normalizedLines, $totalDebit, $totalCredit, $actor): JournalEntry {
            $entry = JournalEntry::create([
                'entry_number' => JournalEntry::generateNextNumber('DRF'),
                'entry_date' => Carbon::parse($entryDate)->toDateString(),
                'entry_type' => $entryType,
                'description' => $description,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'draft',
                'created_by' => $actor->id,
            ]);

            foreach ($normalizedLines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    ...$line,
                ]);
            }

            AuditLogger::log('journal_entry_draft_created', $entry, "Saved draft journal {$entry->entry_number}");

            return $entry->fresh('lines.account');
        });
    }

    public function postDraftEntry(JournalEntry $draft, User $actor): JournalEntry
    {
        if ($draft->status !== 'draft') {
            throw new InvalidArgumentException("Journal entry {$draft->entry_number} is already {$draft->status}.");
        }

        $draft->load('lines');
        $linesPayload = $draft->lines->map(fn (JournalEntryLine $line): array => [
            'account_id' => $line->account_id,
            'debit' => (float) $line->debit,
            'credit' => (float) $line->credit,
            'line_description' => $line->line_description,
        ])->all();

        [, $totalDebit, $totalCredit] = $this->validateAndNormalizeLines($linesPayload);

        return DB::transaction(function () use ($draft, $totalDebit, $totalCredit, $actor, $linesPayload): JournalEntry {
            $draft->update([
                'entry_number' => JournalEntry::generateNextNumber('JE'),
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'posted',
                'posted_by' => $actor->id,
                'posted_at' => now(),
            ]);

            $this->syncAffectedBankCashBalances(collect($linesPayload)->pluck('account_id')->unique()->all());

            AuditLogger::log('journal_entry_posted', $draft, "Posted draft journal as {$draft->entry_number}");

            return $draft->fresh('lines.account');
        });
    }

    /**
     * Reverse an immutable posted entry by creating an offsetting journal entry.
     */
    public function reverseEntry(JournalEntry $original, User $actor, string $reason, ?string $reversalDate = null): JournalEntry
    {
        if ($original->status !== 'posted') {
            throw new InvalidArgumentException("Only a Posted journal entry can be reversed (current status: {$original->status}).");
        }

        if (trim($reason) === '') {
            throw new InvalidArgumentException('A reversal reason is required for audit compliance.');
        }

        $original->loadMissing('lines');
        $inverseLines = $original->lines->map(fn (JournalEntryLine $line): array => [
            'account_id' => $line->account_id,
            'debit' => (float) $line->credit,
            'credit' => (float) $line->debit,
            'line_description' => "Reversal of {$original->entry_number}: ".($line->line_description ?? $original->description),
        ])->all();

        return DB::transaction(function () use ($original, $inverseLines, $actor, $reason, $reversalDate): JournalEntry {
            $reversal = $this->createAndPostEntry(
                entryDate: $reversalDate ?: now()->toDateString(),
                entryType: 'reversal',
                description: "Reversal of {$original->entry_number}: {$reason}",
                lines: $inverseLines,
                actor: $actor,
                referenceType: 'journal_reversal',
                referenceId: $original->id,
                referenceNumber: $original->entry_number,
                reversedEntryId: $original->id,
                entryPrefix: 'REV'
            );

            $original->update([
                'status' => 'reversed',
                'reversed_by_entry_id' => $reversal->id,
                'reversal_reason' => $reason,
            ]);

            AuditLogger::log(
                action: 'journal_entry_reversed',
                auditable: $original,
                summary: "Reversed {$original->entry_number} via {$reversal->entry_number} ({$reason})",
                newValues: ['reversed_by' => $reversal->entry_number, 'reason' => $reason]
            );

            return $reversal;
        });
    }

    public function transferFunds(
        BankCashAccount $from,
        BankCashAccount $to,
        float $amount,
        User $actor,
        string $date,
        ?string $referenceNumber = null,
        ?string $description = null
    ): JournalEntry {
        if ($from->id === $to->id) {
            throw new InvalidArgumentException('Source and destination accounts must be different.');
        }

        if ($amount <= 0) {
            throw new InvalidArgumentException('Transfer amount must be greater than zero.');
        }

        return $this->createAndPostEntry(
            entryDate: $date,
            entryType: 'transfer',
            description: $description ?: "Funds transfer from {$from->account_name} to {$to->account_name}",
            lines: [
                [
                    'account_id' => $to->finance_account_id,
                    'debit' => round($amount, 2),
                    'credit' => 0,
                    'line_description' => "Transfer in from {$from->account_name}",
                ],
                [
                    'account_id' => $from->finance_account_id,
                    'debit' => 0,
                    'credit' => round($amount, 2),
                    'line_description' => "Transfer out to {$to->account_name}",
                ],
            ],
            actor: $actor,
            referenceNumber: $referenceNumber,
            entryPrefix: 'TRF'
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @return array{0: array<int, array<string, mixed>>, 1: float, 2: float}
     */
    public function validateAndNormalizeLines(array $lines): array
    {
        if (count($lines) < 2) {
            throw new InvalidArgumentException('A double-entry journal must contain at least 2 balanced lines.');
        }

        $normalized = [];
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($lines as $line) {
            $accountId = (int) ($line['account_id'] ?? 0);
            $debit = round((float) ($line['debit'] ?? 0), 2);
            $credit = round((float) ($line['credit'] ?? 0), 2);

            if ($accountId <= 0 || ! FinanceAccount::where('id', $accountId)->exists()) {
                throw new InvalidArgumentException('Every journal line must specify a valid ledger account.');
            }

            if ($debit < 0 || $credit < 0) {
                throw new InvalidArgumentException('Debit and credit amounts cannot be negative.');
            }

            if ($debit > 0 && $credit > 0) {
                throw new InvalidArgumentException('A single journal line cannot carry both debit and credit values.');
            }

            if ($debit === 0.0 && $credit === 0.0) {
                continue;
            }

            $totalDebit = round($totalDebit + $debit, 2);
            $totalCredit = round($totalCredit + $credit, 2);

            $normalized[] = [
                'account_id' => $accountId,
                'debit' => $debit,
                'credit' => $credit,
                'line_description' => $line['line_description'] ?? null,
            ];
        }

        if (count($normalized) < 2) {
            throw new InvalidArgumentException('At least two non-zero debit/credit lines are required.');
        }

        if (abs($totalDebit - $totalCredit) >= 0.01) {
            throw new InvalidArgumentException("Journal entry does not balance (Total Debit: {$totalDebit}, Total Credit: {$totalCredit}).");
        }

        return [$normalized, $totalDebit, $totalCredit];
    }

    /**
     * @param  array<int, int>  $accountIds
     */
    public function syncAffectedBankCashBalances(array $accountIds): void
    {
        $bankCashAccounts = BankCashAccount::whereIn('finance_account_id', $accountIds)->get();
        foreach ($bankCashAccounts as $acct) {
            $acct->syncBalanceFromLedger();
        }
    }
}
