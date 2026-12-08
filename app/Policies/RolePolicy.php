<?php

namespace App\Policies;

use App\Models\Security\Role;
use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('roles.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        if ($role->slug === 'super-admin' && ! $user->isSuperAdmin()) {
            return false;
        }

        return $user->hasPermission('roles.edit');
    }

    public function delete(User $user, Role $role): bool
    {
        if ($role->is_system) {
            return false;
        }

        return $user->hasPermission('roles.delete');
    }
}
