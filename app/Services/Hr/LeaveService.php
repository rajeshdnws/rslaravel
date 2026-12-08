<?php

namespace App\Services\Hr;

use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Employee;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\LeaveBalance;
use App\Models\Hr\LeaveType;
use App\Models\User;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LeaveService
{
    public function calculateWorkingDays(Carbon $startDate, Carbon $endDate, bool $isHalfDay = false): float
    {
        if ($endDate->lt($startDate)) {
            throw new InvalidArgumentException('End date must be on or after the start date.');
        }

        $config = HrConfiguration::current();

        if ($isHalfDay) {
            if (! $startDate->isSameDay($endDate)) {
                throw new InvalidArgumentException('Half-day leave can only be requested for a single day.');
            }

            if ($config->isWeeklyOff($startDate) || Holiday::isHolidayDate($startDate)) {
                throw new InvalidArgumentException('Selected half-day date falls on a holiday or weekly off.');
            }

            return 0.5;
        }

        $days = 0.0;
        for ($cursor = $startDate->copy(); $cursor->lte($endDate); $cursor->addDay()) {
            if ($config->isWeeklyOff($cursor) || Holiday::isHolidayDate($cursor)) {
                continue;
            }
            $days += 1.0;
        }

        if ($days <= 0) {
            throw new InvalidArgumentException('No working days fall in the selected range (all days are holidays or weekly offs).');
        }

        return $days;
    }

    public function allocateBalance(
        Employee $employee,
        LeaveType $leaveType,
        int $year,
        float $allocatedDays,
        float $carriedForward = 0.0
    ): LeaveBalance {
        $balance = LeaveBalance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'year' => $year,
            ],
            [
                'allocated_days' => $allocatedDays,
                'carried_forward_days' => $carriedForward,
            ]
        );

        AuditLogger::log(
            action: 'leave_allocated',
            auditable: $balance,
            summary: "Allocated {$allocatedDays} {$leaveType->code} days for {$employee->employee_code} ({$year})",
            newValues: $balance->only(['employee_id', 'leave_type_id', 'year', 'allocated_days', 'carried_forward_days'])
        );

        return $balance;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function apply(Employee $employee, array $data): LeaveApplication
    {
        $leaveType = LeaveType::findOrFail($data['leave_type_id']);
        if (! $leaveType->is_active) {
            throw new InvalidArgumentException("Leave type '{$leaveType->name}' is inactive.");
        }

        $isHalfDay = (bool) ($data['is_half_day'] ?? false);
        if ($isHalfDay && ! $leaveType->allow_half_day) {
            throw new InvalidArgumentException("Half-day leave is not allowed for {$leaveType->name}.");
        }

        $startDate = Carbon::parse($data['start_date'])->startOfDay();
        $endDate = Carbon::parse($data['end_date'])->startOfDay();
        $totalDays = $this->calculateWorkingDays($startDate, $endDate, $isHalfDay);

        if ($leaveType->max_consecutive_days && $totalDays > $leaveType->max_consecutive_days) {
            throw new InvalidArgumentException("{$leaveType->name} allows at most {$leaveType->max_consecutive_days} consecutive days.");
        }

        $hasOverlap = LeaveApplication::where('employee_id', $employee->id)
            ->whereIn('status', ['pending_manager', 'pending_hr', 'approved'])
            ->whereDate('start_date', '<=', $endDate->toDateString())
            ->whereDate('end_date', '>=', $startDate->toDateString())
            ->exists();

        if ($hasOverlap) {
            throw new InvalidArgumentException('You already have a pending or approved leave overlapping these dates.');
        }

        return DB::transaction(function () use ($employee, $leaveType, $data, $startDate, $endDate, $isHalfDay, $totalDays): LeaveApplication {
            $year = $startDate->year;
            $balance = LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year' => $year,
                ],
                [
                    'allocated_days' => $leaveType->annual_quota,
                    'carried_forward_days' => 0,
                    'used_days' => 0,
                    'pending_days' => 0,
                ]
            );

            if ($leaveType->is_paid && $balance->remainingDays() < $totalDays) {
                throw new InvalidArgumentException("Insufficient {$leaveType->name} balance. Available: {$balance->remainingDays()} days, Requested: {$totalDays} days.");
            }

            $config = HrConfiguration::current();
            $employee->loadMissing('reportingManager.user');
            $managerUserId = $employee->reportingManager?->user_id;

            $status = 'approved';
            $managerStatus = 'skipped';
            $hrStatus = 'skipped';

            if ($leaveType->requires_approval) {
                if ($config->require_manager_approval_for_leave && $managerUserId) {
                    $status = 'pending_manager';
                    $managerStatus = 'pending';
                    $hrStatus = $config->require_hr_approval_for_leave ? 'pending' : 'skipped';
                } elseif ($config->require_hr_approval_for_leave) {
                    $status = 'pending_hr';
                    $managerStatus = 'skipped';
                    $hrStatus = 'pending';
                }
            }

            if ($status === 'approved') {
                $balance->used_days = round((float) $balance->used_days + $totalDays, 1);
            } else {
                $balance->pending_days = round((float) $balance->pending_days + $totalDays, 1);
            }
            $balance->save();

            $application = LeaveApplication::create([
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'is_half_day' => $isHalfDay,
                'half_day_session' => $isHalfDay ? ($data['half_day_session'] ?? 'first_half') : null,
                'total_days' => $totalDays,
                'reason' => $data['reason'],
                'status' => $status,
                'manager_id' => $managerUserId,
                'manager_status' => $managerStatus,
                'hr_status' => $hrStatus,
            ]);

            if ($status === 'approved') {
                $this->syncApprovedAttendance($application);
            } elseif ($status === 'pending_manager' && $employee->reportingManager?->user) {
                $employee->reportingManager->user->notify(new ErpWorkflowNotification(
                    category: 'leave',
                    title: 'Leave Approval Pending',
                    message: "{$employee->fullName()} applied for {$totalDays} day(s) of {$leaveType->name} ({$startDate->format('M j')} - {$endDate->format('M j, Y')}).",
                    actionUrl: route('admin.leaves.approvals')
                ));
            } elseif ($status === 'pending_hr') {
                $this->notifyHrApprovers($application);
            }

            AuditLogger::log(
                action: 'leave_applied',
                auditable: $application,
                summary: "{$employee->employee_code} applied for {$totalDays}d {$leaveType->code} ({$status})",
                newValues: $application->only(['leave_type_id', 'start_date', 'end_date', 'total_days', 'status'])
            );

            return $application;
        });
    }

    public function managerDecision(
        LeaveApplication $application,
        User $actor,
        string $decision,
        ?string $remarks = null
    ): LeaveApplication {
        if ($application->status !== 'pending_manager') {
            throw new InvalidArgumentException('This leave application is not awaiting manager approval.');
        }

        if ($decision === 'rejected' && trim((string) $remarks) === '') {
            throw new InvalidArgumentException('Please provide a rejection reason.');
        }

        return DB::transaction(function () use ($application, $actor, $decision, $remarks): LeaveApplication {
            $application->loadMissing(['employee.user', 'leaveType']);
            $config = HrConfiguration::current();

            if ($decision === 'approved') {
                $needsHr = $config->require_hr_approval_for_leave;
                $newStatus = $needsHr ? 'pending_hr' : 'approved';

                $application->update([
                    'status' => $newStatus,
                    'manager_id' => $actor->id,
                    'manager_status' => 'approved',
                    'manager_remarks' => $remarks,
                    'manager_decided_at' => now(),
                ]);

                if ($newStatus === 'approved') {
                    $this->finalizeApprovedBalance($application);
                    $this->syncApprovedAttendance($application);
                    $this->notifyEmployee($application, 'Leave Approved', "Your {$application->leaveType->name} leave ({$application->start_date->format('M j, Y')}) has been approved.");
                } else {
                    $this->notifyHrApprovers($application);
                    $this->notifyEmployee($application, 'Leave Approved by Manager', "Your {$application->leaveType->name} leave was approved by your manager and is awaiting HR approval.");
                }
            } else {
                $this->releasePendingBalance($application);
                $application->update([
                    'status' => 'rejected',
                    'manager_id' => $actor->id,
                    'manager_status' => 'rejected',
                    'manager_remarks' => $remarks,
                    'manager_decided_at' => now(),
                    'rejection_reason' => $remarks,
                ]);

                $this->notifyEmployee($application, 'Leave Rejected', "Your {$application->leaveType->name} leave was rejected by manager. Reason: {$remarks}");
            }

            AuditLogger::log(
                action: 'leave_manager_'.$decision,
                auditable: $application,
                summary: "Manager {$decision} leave #{$application->id} for {$application->employee->employee_code}",
                newValues: ['status' => $application->status, 'remarks' => $remarks]
            );

            return $application;
        });
    }

    public function hrDecision(
        LeaveApplication $application,
        User $actor,
        string $decision,
        ?string $remarks = null
    ): LeaveApplication {
        if (! in_array($application->status, ['pending_hr', 'pending_manager'], true)) {
            throw new InvalidArgumentException('This leave application is not pending approval.');
        }

        if ($decision === 'rejected' && trim((string) $remarks) === '') {
            throw new InvalidArgumentException('Please provide a rejection reason.');
        }

        return DB::transaction(function () use ($application, $actor, $decision, $remarks): LeaveApplication {
            $application->loadMissing(['employee.user', 'leaveType']);

            if ($decision === 'approved') {
                $application->update([
                    'status' => 'approved',
                    'manager_status' => $application->manager_status === 'pending' ? 'skipped' : $application->manager_status,
                    'hr_user_id' => $actor->id,
                    'hr_status' => 'approved',
                    'hr_remarks' => $remarks,
                    'hr_decided_at' => now(),
                ]);

                $this->finalizeApprovedBalance($application);
                $this->syncApprovedAttendance($application);
                $this->notifyEmployee($application, 'Leave Approved', "Your {$application->leaveType->name} leave ({$application->start_date->format('M j')} - {$application->end_date->format('M j, Y')}) has been approved by HR.");
            } else {
                $this->releasePendingBalance($application);
                $application->update([
                    'status' => 'rejected',
                    'hr_user_id' => $actor->id,
                    'hr_status' => 'rejected',
                    'hr_remarks' => $remarks,
                    'hr_decided_at' => now(),
                    'rejection_reason' => $remarks,
                ]);

                $this->notifyEmployee($application, 'Leave Rejected', "Your {$application->leaveType->name} leave was rejected by HR. Reason: {$remarks}");
            }

            AuditLogger::log(
                action: 'leave_hr_'.$decision,
                auditable: $application,
                summary: "HR {$decision} leave #{$application->id} for {$application->employee->employee_code}",
                newValues: ['status' => $application->status, 'remarks' => $remarks]
            );

            return $application;
        });
    }

    public function cancel(LeaveApplication $application, User $actor, ?string $reason = null): LeaveApplication
    {
        if (! $application->canBeCancelled()) {
            throw new InvalidArgumentException('This leave application cannot be cancelled.');
        }

        return DB::transaction(function () use ($application, $actor, $reason): LeaveApplication {
            $application->loadMissing(['employee.user', 'leaveType']);
            $wasApproved = $application->status === 'approved';

            $balance = LeaveBalance::where('employee_id', $application->employee_id)
                ->where('leave_type_id', $application->leave_type_id)
                ->where('year', $application->start_date->year)
                ->first();

            if ($balance) {
                if ($wasApproved) {
                    $balance->used_days = max(0.0, round((float) $balance->used_days - (float) $application->total_days, 1));
                } else {
                    $balance->pending_days = max(0.0, round((float) $balance->pending_days - (float) $application->total_days, 1));
                }
                $balance->save();
            }

            $application->update([
                'status' => 'cancelled',
                'cancelled_by' => $actor->id,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            if ($wasApproved) {
                AttendanceRecord::where('employee_id', $application->employee_id)
                    ->where('status', 'on_leave')
                    ->whereDate('attendance_date', '>=', $application->start_date->toDateString())
                    ->whereDate('attendance_date', '<=', $application->end_date->toDateString())
                    ->delete();
            }

            AuditLogger::log(
                action: 'leave_cancelled',
                auditable: $application,
                summary: "Cancelled leave #{$application->id} for {$application->employee->employee_code}",
                newValues: ['status' => 'cancelled', 'cancellation_reason' => $reason]
            );

            return $application;
        });
    }

    private function finalizeApprovedBalance(LeaveApplication $application): void
    {
        $balance = LeaveBalance::where('employee_id', $application->employee_id)
            ->where('leave_type_id', $application->leave_type_id)
            ->where('year', $application->start_date->year)
            ->first();

        if ($balance) {
            $days = (float) $application->total_days;
            $balance->pending_days = max(0.0, round((float) $balance->pending_days - $days, 1));
            $balance->used_days = round((float) $balance->used_days + $days, 1);
            $balance->save();
        }
    }

    private function releasePendingBalance(LeaveApplication $application): void
    {
        $balance = LeaveBalance::where('employee_id', $application->employee_id)
            ->where('leave_type_id', $application->leave_type_id)
            ->where('year', $application->start_date->year)
            ->first();

        if ($balance) {
            $balance->pending_days = max(0.0, round((float) $balance->pending_days - (float) $application->total_days, 1));
            $balance->save();
        }
    }

    private function syncApprovedAttendance(LeaveApplication $application): void
    {
        $config = HrConfiguration::current();
        $status = $application->is_half_day ? 'half_day' : 'on_leave';

        for ($day = $application->start_date->copy(); $day->lte($application->end_date); $day->addDay()) {
            if ($config->isWeeklyOff($day) || Holiday::isHolidayDate($day)) {
                continue;
            }

            AttendanceRecord::updateOrCreate(
                [
                    'employee_id' => $application->employee_id,
                    'attendance_date' => $day->toDateString(),
                ],
                [
                    'status' => $status,
                    'work_mode' => 'office',
                    'notes' => "Approved leave: {$application->leaveType?->name}",
                    'approved_by' => $application->hr_user_id ?? $application->manager_id,
                ]
            );
        }
    }

    private function notifyEmployee(LeaveApplication $application, string $title, string $message): void
    {
        if ($application->employee?->user) {
            $application->employee->user->notify(new ErpWorkflowNotification(
                category: 'leave',
                title: $title,
                message: $message,
                actionUrl: route('employee.leaves')
            ));
        }
    }

    private function notifyHrApprovers(LeaveApplication $application): void
    {
        $application->loadMissing(['employee', 'leaveType']);
        $hrUsers = User::query()
            ->where('status', 'active')
            ->with('erpRole.permissions')
            ->get()
            ->filter(fn (User $u): bool => $u->hasPermission('leave.approve_hr'));

        foreach ($hrUsers as $hrUser) {
            $hrUser->notify(new ErpWorkflowNotification(
                category: 'leave',
                title: 'Leave Pending HR Approval',
                message: "{$application->employee->fullName()} requested {$application->total_days} day(s) of {$application->leaveType->name}.",
                actionUrl: route('admin.leaves.approvals')
            ));
        }
    }
}
