<?php

namespace App\Policies;

use App\Models\Hr\Designation;
use App\Models\User;

class DesignationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('designations.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('designations.create');
    }

    public function update(User $user, Designation $designation): bool
    {
        return $user->hasPermission('designations.edit');
    }

    public function delete(User $user, Designation $designation): bool
    {
        return $user->hasPermission('designations.delete');
    }
}
