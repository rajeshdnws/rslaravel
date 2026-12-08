<?php

namespace App\Policies;

use App\Models\Projects\ErpProject;
use App\Models\User;

class ErpProjectPolicy
{
    public function view(User $user, ErpProject $project): bool
    {
        if ($user->hasPermission('projects.view') || $user->hasPermission('projects.manage')) {
            return true;
        }

        $employee = $user->employee;
        if (! $employee) {
            return false;
        }

        return $user->hasPermission('projects.view_own') && $project->hasEmployeeAccess($employee);
    }

    public function manage(User $user, ErpProject $project): bool
    {
        if ($user->hasPermission('projects.manage')) {
            return true;
        }

        $employee = $user->employee;

        return $employee !== null
            && $user->hasPermission('projects.view_own')
            && $project->project_manager_id === $employee->id;
    }
}
