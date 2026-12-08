<?php

namespace App\Policies;

use App\Models\Projects\ErpTask;
use App\Models\User;

class ErpTaskPolicy
{
    public function view(User $user, ErpTask $task): bool
    {
        if ($user->hasPermission('projects.view') || $user->hasPermission('projects.manage')) {
            return true;
        }

        $employee = $user->employee;
        if (! $employee) {
            return false;
        }

        $task->loadMissing('project');

        return $user->hasPermission('projects.view_own') && (
            $task->assigned_to === $employee->id
            || ($task->project && $task->project->hasEmployeeAccess($employee))
        );
    }

    public function updateStatus(User $user, ErpTask $task): bool
    {
        if ($user->hasPermission('projects.manage')) {
            return true;
        }

        $employee = $user->employee;
        if (! $employee) {
            return false;
        }

        $task->loadMissing('project');

        return $task->assigned_to === $employee->id
            || ($task->project && $task->project->project_manager_id === $employee->id);
    }

    public function comment(User $user, ErpTask $task): bool
    {
        return $this->view($user, $task);
    }
}
