<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'annual_quota',
        'is_paid',
        'requires_approval',
        'allow_half_day',
        'max_consecutive_days',
        'carry_forward',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'annual_quota' => 'decimal:1',
            'is_paid' => 'boolean',
            'requires_approval' => 'boolean',
            'allow_half_day' => 'boolean',
            'max_consecutive_days' => 'integer',
            'carry_forward' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function balances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }
}
