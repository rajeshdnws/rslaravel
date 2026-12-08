<?php

namespace App\Services\Payroll;

use App\Models\Payroll\PayrollAccountingEntry;
use App\Models\Payroll\PayrollAccountingLine;
use App\Models\Payroll\PayrollConfiguration;
use App\Models\Payroll\PayrollRun;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PayrollAccountingService
{
    public function postRun(PayrollRun $run, User $actor, ?string $postingDate = null): PayrollAccountingEntry
    {
        if (! in_array($run->status, [PayrollRun::STATUS_APPROVED, PayrollRun::STATUS_PAID], true)) {
            throw new InvalidArgumentException("Only Approved or Paid payroll runs can be posted to Accounting (current status: {$run->status}).");
        }

        if ($run->accounting_posted || $run->accounting_entry_id !== null) {
            throw new InvalidArgumentException("Payroll run {$run->run_code} has already been posted to Accounting.");
        }

        $existing = PayrollAccountingEntry::where('source_type', 'payroll_run')
            ->where('source_id', $run->id)
            ->first();
        if ($existing) {
            throw new InvalidArgumentException("An accounting entry ({$existing->entry_number}) already exists for {$run->run_code}.");
        }

        $run->loadMissing('items');
        if ($run->items->isEmpty()) {
            throw new InvalidArgumentException("Cannot post empty payroll run {$run->run_code}.");
        }

        $config = PayrollConfiguration::current();
        $date = $postingDate ? Carbon::parse($postingDate)->toDateString() : now()->toDateString();

        $totalGross = round((float) $run->items->sum('gross_earnings'), 2);
        $totalEmployerStatutory = round((float) $run->items->sum(fn ($i): float => $i->employerStatutoryTotal()), 2);
        $totalExpenseDebit = round($totalGross + $totalEmployerStatutory, 2);

        $totalNetPay = round((float) $run->items->sum('net_salary'), 2);
        $totalEmployeeStatutory = round((float) $run->items->sum(
            fn ($i): float => (float) $i->pf_employee
                + (float) $i->esi_employee
                + (float) $i->professional_tax
                + (float) $i->tds_amount
                + (float) $i->lwf_employee
        ), 2);
        $totalStatutoryCredit = round($totalEmployeeStatutory + $totalEmployerStatutory, 2);
        $totalAdvanceRecovery = round((float) $run->items->sum('advance_deduction'), 2);
        $totalOtherRecoveries = round((float) $run->items->sum('other_deductions'), 2);

        $lines = [
            [
                'account_code' => $config->salary_expense_account_code,
                'account_name' => $config->salary_expense_account_name,
                'entry_side' => 'debit',
                'amount' => $totalExpenseDebit,
                'narration' => "Gross earnings ({$totalGross}) + Employer statutory ({$totalEmployerStatutory}) for {$run->periodLabel()}",
            ],
            [
                'account_code' => $config->salary_payable_account_code,
                'account_name' => $config->salary_payable_account_name,
                'entry_side' => 'credit',
                'amount' => $totalNetPay,
                'narration' => "Net salary payable to employees for {$run->periodLabel()}",
            ],
        ];

        if ($totalStatutoryCredit > 0) {
            $lines[] = [
                'account_code' => $config->statutory_payable_account_code,
                'account_name' => $config->statutory_payable_account_name,
                'entry_side' => 'credit',
                'amount' => $totalStatutoryCredit,
                'narration' => 'Employee & Employer PF, ESI, PT, TDS, LWF dues payable',
            ];
        }

        if ($totalAdvanceRecovery > 0) {
            $lines[] = [
                'account_code' => $config->advance_asset_account_code,
                'account_name' => $config->advance_asset_account_name,
                'entry_side' => 'credit',
                'amount' => $totalAdvanceRecovery,
                'narration' => 'Salary advance installment recovery',
            ];
        }

        if ($totalOtherRecoveries > 0) {
            $lines[] = [
                'account_code' => $config->statutory_payable_account_code.'-OTH',
                'account_name' => 'Other Payroll Deductions & Recoveries',
                'entry_side' => 'credit',
                'amount' => $totalOtherRecoveries,
                'narration' => 'Fixed & manual payroll deductions',
            ];
        }

        $totalDebit = round((float) collect($lines)->where('entry_side', 'debit')->sum('amount'), 2);
        $totalCredit = round((float) collect($lines)->where('entry_side', 'credit')->sum('amount'), 2);

        // Adjust fractional rounding diff cleanly on net payable vs expense if <= 0.10 due to item clamping
        $diff = round($totalDebit - $totalCredit, 2);
        if (abs($diff) > 0.00 && abs($diff) <= 0.10) {
            $lines[0]['amount'] = round($lines[0]['amount'] - $diff, 2);
            $totalDebit = round((float) collect($lines)->where('entry_side', 'debit')->sum('amount'), 2);
        }

        if (abs($totalDebit - $totalCredit) >= 0.01) {
            throw new InvalidArgumentException("Accounting journal out of balance (Debit: {$totalDebit}, Credit: {$totalCredit}).");
        }

        return DB::transaction(function () use ($run, $actor, $date, $lines, $totalDebit, $totalCredit): PayrollAccountingEntry {
            $entryNumber = 'JV-'.$run->run_code;

            $entry = PayrollAccountingEntry::create([
                'entry_number' => $entryNumber,
                'source_type' => 'payroll_run',
                'source_id' => $run->id,
                'year' => $run->year,
                'month' => $run->month,
                'posting_date' => $date,
                'description' => "Monthly Payroll Accrual & Liability Posting ({$run->run_code} - {$run->periodLabel()})",
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => 'posted',
                'posted_by' => $actor->id,
                'posted_at' => now(),
            ]);

            foreach ($lines as $line) {
                if ((float) $line['amount'] <= 0) {
                    continue;
                }
                PayrollAccountingLine::create([
                    'accounting_entry_id' => $entry->id,
                    ...$line,
                ]);
            }

            $run->update([
                'accounting_posted' => true,
                'accounting_entry_id' => $entry->id,
            ]);

            AuditLogger::log(
                action: 'payroll_accounting_posted',
                auditable: $run,
                summary: "Posted {$entryNumber} to Accounting (Debit/Credit: {$totalDebit})",
                newValues: ['entry_number' => $entryNumber, 'total_debit' => $totalDebit, 'total_credit' => $totalCredit]
            );

            return $entry->fresh('lines');
        });
    }
}
