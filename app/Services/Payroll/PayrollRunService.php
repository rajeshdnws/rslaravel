<?php

namespace App\Services\Payroll;

use App\Models\Hr\Employee;
use App\Models\Payroll\PayrollAdjustment;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\PayrollRun;
use App\Models\Payroll\SalaryAdvance;
use App\Models\Payroll\SalaryAdvanceRepayment;
use App\Models\User;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PayrollRunService
{
    public function __construct(protected SalaryCalculationService $calculator) {}

    public function createRun(int $year, int $month, User $actor, ?string $notes = null): PayrollRun
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $run = PayrollRun::create([
            'run_code' => PayrollRun::generateRunCode($year, $month),
            'year' => $year,
            'month' => $month,
            'pay_period_start' => $start->toDateString(),
            'pay_period_end' => $end->toDateString(),
            'status' => PayrollRun::STATUS_DRAFT,
            'notes' => $notes,
            'generated_by' => $actor->id,
        ]);

        AuditLogger::log(
            action: 'payroll_run_created',
            auditable: $run,
            summary: "Created payroll draft {$run->run_code} for {$run->periodLabel()}",
            newValues: $run->only(['run_code', 'year', 'month', 'status'])
        );

        return $run;
    }

    /**
     * @param  array<int, int>|null  $employeeIds
     */
    public function calculateRun(PayrollRun $run, User $actor, ?array $employeeIds = null): PayrollRun
    {
        if (! in_array($run->status, [PayrollRun::STATUS_DRAFT, PayrollRun::STATUS_CALCULATED], true)) {
            throw new InvalidArgumentException("Payroll run {$run->run_code} cannot be calculated in '{$run->status}' status.");
        }

        $periodEnd = $run->pay_period_end->copy();

        $query = Employee::query()
            ->with('currentSalaryStructure')
            ->whereDate('joining_date', '<=', $periodEnd->toDateString())
            ->where(function ($q): void {
                $q->whereIn('employment_status', ['active', 'probation', 'on_leave', 'notice_period'])
                    ->orWhereHas('resignations', fn ($rq) => $rq->where('status', 'exit_completed'));
            });

        if ($employeeIds !== null && $employeeIds !== []) {
            $query->whereIn('id', $employeeIds);
        }

        $employees = $query->orderBy('employee_code')->get();
        if ($employees->isEmpty()) {
            throw new InvalidArgumentException('No eligible employees found for this payroll period.');
        }

        return DB::transaction(function () use ($run, $actor, $employees, $employeeIds): PayrollRun {
            $otherProcessedIds = PayrollItem::query()
                ->where('year', $run->year)
                ->where('month', $run->month)
                ->where('payroll_run_id', '!=', $run->id)
                ->pluck('employee_id')
                ->all();

            if ($employeeIds !== null && $employeeIds !== []) {
                $conflicts = $employees->whereIn('id', $otherProcessedIds);
                if ($conflicts->isNotEmpty()) {
                    $codes = $conflicts->pluck('employee_code')->implode(', ');
                    throw new InvalidArgumentException("Duplicate payroll prevented for {$run->periodLabel()}: already processed for {$codes}.");
                }
            }

            $eligible = $employees->reject(function (Employee $emp) use ($otherProcessedIds, $run): bool {
                if (in_array($emp->id, $otherProcessedIds, true)) {
                    return true;
                }

                return $this->calculator->resolveStructureForPeriod($emp, $run->pay_period_start, $run->pay_period_end) === null;
            })->values();

            if ($eligible->isEmpty()) {
                throw new InvalidArgumentException("No unprocessed employees with an active salary structure remain for {$run->periodLabel()}.");
            }

            // Clear existing unapproved items inside this run before recalculating cleanly
            $existingItemIds = $run->items()->pluck('id');
            if ($existingItemIds->isNotEmpty()) {
                SalaryAdvanceRepayment::whereIn('payroll_item_id', $existingItemIds)->delete();
                PayrollItem::whereIn('id', $existingItemIds)->delete();
            }

            foreach ($eligible as $employee) {
                $calc = $this->calculator->calculateForEmployeePeriod($employee, $run->year, $run->month);
                $plannedRepayments = $calc['planned_repayments'];
                unset($calc['planned_repayments']);

                $payslipNumber = sprintf('SLIP-%04d%02d-%s', $run->year, $run->month, preg_replace('/[^A-Za-z0-9]/', '', $employee->employee_code));

                $item = PayrollItem::create([
                    ...$calc,
                    'payroll_run_id' => $run->id,
                    'employee_id' => $employee->id,
                    'year' => $run->year,
                    'month' => $run->month,
                    'payslip_number' => $payslipNumber,
                    'payment_status' => 'unpaid',
                    'paid_amount' => 0,
                ]);

                foreach ($plannedRepayments as $repay) {
                    SalaryAdvanceRepayment::create([
                        'salary_advance_id' => $repay['salary_advance_id'],
                        'payroll_item_id' => $item->id,
                        'amount' => $repay['amount'],
                        'status' => 'pending',
                    ]);
                }
            }

            $this->refreshRunTotals($run);
            $run->update([
                'status' => PayrollRun::STATUS_CALCULATED,
                'calculated_at' => now(),
                'generated_by' => $run->generated_by ?? $actor->id,
            ]);

            AuditLogger::log(
                action: 'payroll_run_calculated',
                auditable: $run,
                summary: "Calculated {$run->run_code} ({$run->employee_count} employees, Net Pay: {$run->total_net_pay})",
                newValues: $run->only(['status', 'employee_count', 'total_gross_earnings', 'total_deductions', 'total_net_pay'])
            );

            return $run->fresh(['items.employee']);
        });
    }

    public function markReviewed(PayrollRun $run, User $actor, ?string $notes = null): PayrollRun
    {
        if ($run->status !== PayrollRun::STATUS_CALCULATED) {
            throw new InvalidArgumentException("Only a 'Calculated' payroll run can be marked Reviewed.");
        }

        return DB::transaction(function () use ($run, $actor, $notes): PayrollRun {
            $employeeIds = $run->items()->pluck('employee_id');

            PayrollAdjustment::query()
                ->whereIn('employee_id', $employeeIds)
                ->where('year', $run->year)
                ->where('month', $run->month)
                ->where('status', 'pending')
                ->update(['status' => 'applied']);

            $run->update([
                'status' => PayrollRun::STATUS_REVIEWED,
                'reviewed_by' => $actor->id,
                'reviewed_at' => now(),
                'review_notes' => $notes,
            ]);

            $approvers = User::where('status', 'active')
                ->with('erpRole.permissions')
                ->get()
                ->filter(fn (User $u): bool => $u->hasPermission('payroll.approve') && $u->id !== $actor->id);

            foreach ($approvers as $approver) {
                $approver->notify(new ErpWorkflowNotification(
                    category: 'payroll',
                    title: "Payroll Ready for Approval: {$run->run_code}",
                    message: "{$run->periodLabel()} payroll ({$run->employee_count} employees, Net: Rs. ".number_format((float) $run->total_net_pay, 2).') has been reviewed and awaits approval.',
                    actionUrl: route('admin.payroll.show', $run)
                ));
            }

            AuditLogger::log(
                action: 'payroll_run_reviewed',
                auditable: $run,
                summary: "Reviewed payroll run {$run->run_code}",
                newValues: ['status' => PayrollRun::STATUS_REVIEWED, 'review_notes' => $notes]
            );

            return $run->fresh();
        });
    }

    public function approveRun(PayrollRun $run, User $actor, ?string $notes = null): PayrollRun
    {
        if ($run->status !== PayrollRun::STATUS_REVIEWED) {
            throw new InvalidArgumentException("Payroll run {$run->run_code} must be 'Reviewed' before approval.");
        }

        return DB::transaction(function () use ($run, $actor, $notes): PayrollRun {
            $run->loadMissing('items.advanceRepayments.advance', 'items.employee.user');

            // Commit planned salary advance recoveries cleanly without double deduction
            foreach ($run->items as $item) {
                foreach ($item->advanceRepayments as $repay) {
                    if ($repay->status !== 'pending') {
                        continue;
                    }

                    $advance = $repay->advance;
                    if ($advance) {
                        $actualRecovery = round(min((float) $repay->amount, (float) $advance->remaining_amount), 2);
                        $newRecovered = round((float) $advance->recovered_amount + $actualRecovery, 2);
                        $newRemaining = max(0.0, round((float) $advance->principal_amount - $newRecovered, 2));

                        $advance->update([
                            'recovered_amount' => $newRecovered,
                            'remaining_amount' => $newRemaining,
                            'status' => $newRemaining <= 0 ? 'recovered' : 'recovering',
                        ]);
                    }

                    $repay->update([
                        'status' => 'committed',
                        'committed_at' => now(),
                    ]);
                }

                // Never auto-mark as paid
                if ($item->payment_status !== 'unpaid') {
                    $item->update(['payment_status' => 'unpaid', 'paid_amount' => 0, 'paid_at' => null]);
                }

                if ($item->employee?->user) {
                    $item->employee->user->notify(new ErpWorkflowNotification(
                        category: 'payroll',
                        title: "Payslip Available: {$run->periodLabel()}",
                        message: "Your salary statement ({$item->payslip_number}) for {$run->periodLabel()} has been approved.",
                        actionUrl: route('employee.payslips')
                    ));
                }
            }

            $run->update([
                'status' => PayrollRun::STATUS_APPROVED,
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'approval_notes' => $notes,
            ]);

            AuditLogger::log(
                action: 'payroll_run_approved',
                auditable: $run,
                summary: "Approved payroll run {$run->run_code} (awaiting salary disbursement)",
                newValues: ['status' => PayrollRun::STATUS_APPROVED, 'approval_notes' => $notes]
            );

            return $run->fresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordItemPayment(PayrollItem $item, User $actor, array $data): PayrollItem
    {
        $run = $item->payrollRun;
        if (! in_array($run->status, [PayrollRun::STATUS_APPROVED, PayrollRun::STATUS_PAID], true)) {
            throw new InvalidArgumentException('Payments can only be recorded after a payroll run is Approved.');
        }

        if ($item->payment_status === 'paid') {
            throw new InvalidArgumentException("Salary for {$item->employee?->employee_code} ({$item->payslip_number}) is already marked Paid.");
        }

        return DB::transaction(function () use ($item, $run, $actor, $data): PayrollItem {
            $paidAt = ! empty($data['paid_at']) ? Carbon::parse($data['paid_at']) : now();
            $paidAmount = isset($data['paid_amount']) && (float) $data['paid_amount'] > 0
                ? round((float) $data['paid_amount'], 2)
                : (float) $item->net_salary;

            $item->update([
                'payment_status' => 'paid',
                'payment_method' => $data['payment_method'],
                'payment_reference' => $data['payment_reference'] ?? null,
                'paid_amount' => $paidAmount,
                'paid_at' => $paidAt,
                'paid_by' => $actor->id,
                'payment_notes' => $data['payment_notes'] ?? null,
            ]);

            $unpaidCount = PayrollItem::where('payroll_run_id', $run->id)
                ->where('payment_status', '!=', 'paid')
                ->count();

            if ($unpaidCount === 0) {
                $run->update([
                    'status' => PayrollRun::STATUS_PAID,
                    'paid_by' => $actor->id,
                    'paid_at' => $paidAt,
                ]);
            }

            AuditLogger::log(
                action: 'payroll_salary_paid',
                auditable: $item,
                summary: "Marked {$item->payslip_number} paid ({$data['payment_method']} Ref: ".($data['payment_reference'] ?? 'N/A').')',
                newValues: $item->only(['payment_status', 'payment_method', 'payment_reference', 'paid_amount'])
            );

            return $item->fresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function markAllPaid(PayrollRun $run, User $actor, array $data): PayrollRun
    {
        if ($run->status !== PayrollRun::STATUS_APPROVED) {
            throw new InvalidArgumentException('Batch salary payment is only allowed on an Approved payroll run.');
        }

        return DB::transaction(function () use ($run, $actor, $data): PayrollRun {
            $unpaidItems = $run->items()->where('payment_status', 'unpaid')->get();
            foreach ($unpaidItems as $item) {
                $this->recordItemPayment($item, $actor, [
                    'payment_method' => $data['payment_method'],
                    'payment_reference' => $data['payment_reference'] ?? ($run->run_code.'-BATCH'),
                    'paid_at' => $data['paid_at'] ?? now()->toDateTimeString(),
                    'payment_notes' => $data['payment_notes'] ?? 'Batch salary disbursement',
                ]);
            }

            return $run->fresh(['items']);
        });
    }

    private function refreshRunTotals(PayrollRun $run): void
    {
        $items = PayrollItem::where('payroll_run_id', $run->id)->get();

        $run->update([
            'employee_count' => $items->count(),
            'total_gross_earnings' => round((float) $items->sum('gross_earnings'), 2),
            'total_deductions' => round((float) $items->sum('total_deductions'), 2),
            'total_statutory_employer' => round((float) $items->sum(fn (PayrollItem $i): float => $i->employerStatutoryTotal()), 2),
            'total_net_pay' => round((float) $items->sum('net_salary'), 2),
        ]);
    }
}
