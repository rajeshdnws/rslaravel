<?php

namespace App\Policies;

use App\Models\Hr\LeaveApplication;
use App\Models\User;

class LeaveApplicationPolicy
{
    public function view(User $user, LeaveApplication $application): bool
    {
        if ($user->hasPermission('leave.view_all') || $user->hasPermission('leave.approve_hr')) {
            return true;
        }

        if ($application->employee?->user_id === $user->id) {
            return true;
        }

        $managerEmployeeId = $user->employee?->id;

        return $user->hasPermission('leave.approve_team')
            && $managerEmployeeId !== null
            && $application->employee?->reporting_manager_id === $managerEmployeeId;
    }

    public function approveAsManager(User $user, LeaveApplication $application): bool
    {
        if ($user->hasPermission('leave.approve_hr')) {
            return true;
        }

        $managerEmployeeId = $user->employee?->id;

        return $user->hasPermission('leave.approve_team')
            && $managerEmployeeId !== null
            && $application->employee?->reporting_manager_id === $managerEmployeeId;
    }

    public function approveAsHr(User $user, LeaveApplication $application): bool
    {
        return $user->hasPermission('leave.approve_hr');
    }

    public function cancel(User $user, LeaveApplication $application): bool
    {
        if ($user->hasPermission('leave.approve_hr')) {
            return true;
        }

        return $application->employee?->user_id === $user->id;
    }
}
