<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Hr\Employee;
use App\Models\Security\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'role_id', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function erpRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    public function isSuperAdmin(): bool
    {
        if ($this->role_id !== null) {
            return $this->erpRole?->slug === 'super-admin';
        }

        return $this->role === 'administrator';
    }

    public function canAccessAdmin(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->role_id !== null) {
            return (bool) ($this->erpRole?->can_access_admin);
        }

        return $this->role === 'administrator';
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        if (! $this->erpRole) {
            return false;
        }

        return $this->erpRole->permissions->contains('slug', $permissionSlug);
    }
}
