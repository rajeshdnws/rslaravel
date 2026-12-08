<?php

namespace App\Policies;

use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeDocument;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('employees.view') || $user->hasPermission('employees.view_own');
    }

    public function view(User $user, Employee $employee): bool
    {
        if ($user->hasPermission('employees.view')) {
            return true;
        }

        return $user->hasPermission('employees.view_own') && $employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('employees.create');
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.edit');
    }

    public function updateOwnProfile(User $user, Employee $employee): bool
    {
        return $employee->user_id === $user->id && $user->hasPermission('employees.view_own');
    }

    public function editEmployment(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.edit')
            && ($user->isSuperAdmin() || $employee->user_id !== $user->id);
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.delete');
    }

    public function updateStatus(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.manage_status') || $user->hasPermission('employees.edit');
    }

    public function viewFinancial(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.view_financial');
    }

    public function editFinancial(User $user, ?Employee $employee = null): bool
    {
        if (! $user->hasPermission('employees.edit_financial')) {
            return false;
        }

        if ($employee !== null && $employee->exists && $employee->user_id === $user->id && ! $user->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    public function manageDocuments(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.manage_documents');
    }

    public function uploadOwnDocument(User $user, Employee $employee): bool
    {
        return $employee->user_id === $user->id && $user->hasPermission('employees.view_own');
    }

    public function viewDocument(User $user, Employee $employee, ?EmployeeDocument $document = null): bool
    {
        if ($user->hasPermission('employees.view_own') && $employee->user_id === $user->id) {
            return true;
        }

        if ($document && $document->document_type === 'bank_proof' && ! $user->hasPermission('employees.view_financial')) {
            return false;
        }

        return $user->hasPermission('employees.view') || $user->hasPermission('employees.manage_documents');
    }

    public function linkUser(User $user, Employee $employee): bool
    {
        return $user->hasPermission('employees.link_user');
    }

    public function viewHistory(User $user, Employee $employee): bool
    {
        if ($user->hasPermission('employees.view') || $user->hasPermission('audit_logs.view')) {
            return true;
        }

        return $user->hasPermission('employees.view_own') && $employee->user_id === $user->id;
    }
}
