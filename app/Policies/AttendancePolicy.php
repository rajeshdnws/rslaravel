<?php

namespace App\Policies;

use App\Models\Hr\AttendanceCorrection;
use App\Models\Hr\Employee;
use App\Models\User;

class AttendancePolicy
{
    public function viewTeam(User $user): bool
    {
        return $user->hasPermission('attendance.view_all')
            || $user->hasPermission('attendance.approve_team');
    }

    public function viewEmployeeAttendance(User $user, Employee $employee): bool
    {
        if ($user->hasPermission('attendance.view_all')) {
            return true;
        }

        if ($employee->user_id === $user->id) {
            return true;
        }

        $managerEmployeeId = $user->employee?->id;

        return $user->hasPermission('attendance.approve_team')
            && $managerEmployeeId !== null
            && $employee->reporting_manager_id === $managerEmployeeId;
    }

    public function reviewCorrection(User $user, AttendanceCorrection $correction): bool
    {
        if ($user->hasPermission('attendance.manage')) {
            return true;
        }

        $managerEmployeeId = $user->employee?->id;

        return $user->hasPermission('attendance.approve_team')
            && $managerEmployeeId !== null
            && $correction->employee?->reporting_manager_id === $managerEmployeeId;
    }
}
