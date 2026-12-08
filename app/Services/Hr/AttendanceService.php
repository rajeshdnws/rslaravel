<?php

namespace App\Services\Hr;

use App\Models\Hr\AttendanceCorrection;
use App\Models\Hr\AttendanceRecord;
use App\Models\Hr\Employee;
use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\User;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AttendanceService
{
    public function checkIn(
        Employee $employee,
        string $workMode = 'office',
        ?Carbon $at = null,
        ?string $ip = null,
        ?string $notes = null
    ): AttendanceRecord {
        $at = $at ?? now();
        $config = HrConfiguration::current();

        if ($workMode === 'wfh' && ! $config->allow_wfh) {
            throw new InvalidArgumentException('Work From Home check-in is currently disabled in HR settings.');
        }

        $dateStr = $at->toDateString();
        $existing = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $dateStr)
            ->first();

        if ($existing && $existing->check_in_at !== null) {
            throw new InvalidArgumentException('You have already checked in for '.$dateStr.'.');
        }

        if ($existing && $existing->status === 'on_leave') {
            throw new InvalidArgumentException('Cannot check in on an approved leave day.');
        }

        [$isLate, $lateMinutes] = $this->calculateLateness($at, $config);
        $status = $isLate ? 'late' : 'present';

        $record = AttendanceRecord::updateOrCreate(
            ['employee_id' => $employee->id, 'attendance_date' => $dateStr],
            [
                'check_in_at' => $at,
                'work_mode' => $workMode,
                'status' => $status,
                'late_minutes' => $lateMinutes,
                'is_late' => $isLate,
                'check_in_ip' => $ip,
                'notes' => $notes,
            ]
        );

        AuditLogger::log(
            action: 'check_in',
            auditable: $record,
            summary: "{$employee->employee_code} checked in ({$workMode}) at {$at->format('H:i')}",
            newValues: $record->only(['attendance_date', 'work_mode', 'status', 'late_minutes'])
        );

        return $record;
    }

    public function checkOut(Employee $employee, ?Carbon $at = null, ?string $notes = null): AttendanceRecord
    {
        $at = $at ?? now();
        $config = HrConfiguration::current();
        $dateStr = $at->toDateString();

        $record = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $dateStr)
            ->first();

        if (! $record || ! $record->check_in_at) {
            throw new InvalidArgumentException('No active check-in found for '.$dateStr.'.');
        }

        if ($record->check_out_at !== null) {
            throw new InvalidArgumentException('You have already checked out for '.$dateStr.'.');
        }

        if ($at->lt($record->check_in_at)) {
            throw new InvalidArgumentException('Check-out time cannot be earlier than check-in time.');
        }

        $workedMinutes = (int) $record->check_in_at->diffInMinutes($at);
        $status = $record->status;
        if (($workedMinutes / 60) < (float) $config->half_day_hours) {
            $status = 'half_day';
        }

        $record->update([
            'check_out_at' => $at,
            'worked_minutes' => $workedMinutes,
            'status' => $status,
            'notes' => $notes ?? $record->notes,
        ]);

        AuditLogger::log(
            action: 'check_out',
            auditable: $record,
            summary: "{$employee->employee_code} checked out at {$at->format('H:i')} ({$record->formattedWorkedHours()})",
            newValues: $record->only(['check_out_at', 'worked_minutes', 'status'])
        );

        return $record;
    }

    public function reviewCorrection(
        AttendanceCorrection $correction,
        User $reviewer,
        string $decision,
        ?string $remarks = null
    ): AttendanceCorrection {
        if ($correction->status !== 'pending') {
            throw new InvalidArgumentException('This attendance correction request has already been reviewed.');
        }

        if ($decision === 'rejected' && trim((string) $remarks) === '') {
            throw new InvalidArgumentException('Please provide a reason when rejecting an attendance correction.');
        }

        return DB::transaction(function () use ($correction, $reviewer, $decision, $remarks): AttendanceCorrection {
            $correction->loadMissing('employee.user');
            $config = HrConfiguration::current();

            if ($decision === 'approved') {
                $checkIn = $correction->requested_check_in_at;
                $checkOut = $correction->requested_check_out_at;
                $workedMinutes = 0;
                $isLate = false;
                $lateMinutes = 0;

                if ($checkIn) {
                    [$isLate, $lateMinutes] = $this->calculateLateness($checkIn, $config);
                }

                if ($checkIn && $checkOut && $checkOut->gte($checkIn)) {
                    $workedMinutes = (int) $checkIn->diffInMinutes($checkOut);
                }

                $status = $correction->requested_status;
                if ($status === 'present' && $isLate) {
                    $status = 'late';
                }
                if ($checkIn && $checkOut && ($workedMinutes / 60) < (float) $config->half_day_hours && $status !== 'absent') {
                    $status = 'half_day';
                }

                $record = AttendanceRecord::updateOrCreate(
                    [
                        'employee_id' => $correction->employee_id,
                        'attendance_date' => $correction->attendance_date->toDateString(),
                    ],
                    [
                        'check_in_at' => $checkIn,
                        'check_out_at' => $checkOut,
                        'work_mode' => $correction->requested_work_mode,
                        'status' => $status,
                        'worked_minutes' => $workedMinutes,
                        'late_minutes' => $lateMinutes,
                        'is_late' => $isLate,
                        'approved_by' => $reviewer->id,
                        'notes' => 'Updated via approved attendance correction #'.$correction->id,
                    ]
                );

                $correction->update([
                    'attendance_record_id' => $record->id,
                    'status' => 'approved',
                    'reviewed_by' => $reviewer->id,
                    'reviewed_at' => now(),
                    'review_remarks' => $remarks,
                ]);
            } else {
                $correction->update([
                    'status' => 'rejected',
                    'reviewed_by' => $reviewer->id,
                    'reviewed_at' => now(),
                    'review_remarks' => $remarks,
                ]);
            }

            AuditLogger::log(
                action: 'attendance_correction_'.$decision,
                auditable: $correction,
                summary: "Attendance correction #{$correction->id} for {$correction->employee->employee_code} {$decision}",
                newValues: ['status' => $correction->status, 'review_remarks' => $remarks]
            );

            if ($correction->employee->user) {
                $correction->employee->user->notify(new ErpWorkflowNotification(
                    category: 'attendance',
                    title: 'Attendance Correction '.ucfirst($decision),
                    message: "Your attendance correction for {$correction->attendance_date->format('M j, Y')} was {$decision}.".($remarks ? " Remarks: {$remarks}" : ''),
                    actionUrl: route('employee.attendance')
                ));
            }

            return $correction;
        });
    }

    /**
     * @return array{0: bool, 1: int}
     */
    public function calculateLateness(Carbon $checkIn, HrConfiguration $config): array
    {
        $scheduledStart = Carbon::parse($checkIn->toDateString().' '.$config->work_start_time);
        $graceEnd = $scheduledStart->copy()->addMinutes((int) $config->grace_minutes);

        if ($checkIn->gt($graceEnd)) {
            return [true, (int) $scheduledStart->diffInMinutes($checkIn)];
        }

        return [false, 0];
    }

    /**
     * @return array<string, mixed>
     */
    public function monthlySummary(Employee $employee, int $year, int $month): array
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $config = HrConfiguration::current();

        $records = AttendanceRecord::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '>=', $start->toDateString())
            ->whereDate('attendance_date', '<=', $end->toDateString())
            ->get()
            ->keyBy(fn (AttendanceRecord $r): string => $r->attendance_date->toDateString());

        $present = 0;
        $late = 0;
        $halfDay = 0;
        $absent = 0;
        $wfh = 0;
        $onLeave = 0;
        $holidays = 0;
        $weeklyOffs = 0;
        $workedMinutes = 0;

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $key = $day->toDateString();
            $rec = $records->get($key);

            if ($rec) {
                $workedMinutes += (int) $rec->worked_minutes;
                if ($rec->work_mode === 'wfh' && in_array($rec->status, ['present', 'late', 'half_day'], true)) {
                    $wfh++;
                }

                match ($rec->status) {
                    'present' => $present++,
                    'late' => $late++,
                    'half_day' => $halfDay++,
                    'absent' => $absent++,
                    'on_leave' => $onLeave++,
                    'holiday' => $holidays++,
                    'weekly_off' => $weeklyOffs++,
                    default => null,
                };
            } elseif (Holiday::isHolidayDate($day)) {
                $holidays++;
            } elseif ($config->isWeeklyOff($day)) {
                $weeklyOffs++;
            } elseif ($day->lt(today())) {
                $absent++;
            }
        }

        return [
            'present_days' => $present,
            'late_days' => $late,
            'half_days' => $halfDay,
            'absent_days' => $absent,
            'wfh_days' => $wfh,
            'leave_days' => $onLeave,
            'holiday_days' => $holidays,
            'weekly_off_days' => $weeklyOffs,
            'total_worked_minutes' => $workedMinutes,
            'total_worked_hours' => round($workedMinutes / 60, 1),
        ];
    }
}
