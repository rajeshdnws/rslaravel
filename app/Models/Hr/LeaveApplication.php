<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApplication extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending_manager' => 'Pending Manager',
        'pending_hr' => 'Pending HR',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'is_half_day',
        'half_day_session',
        'total_days',
        'reason',
        'status',
        'manager_id',
        'manager_status',
        'manager_remarks',
        'manager_decided_at',
        'hr_user_id',
        'hr_status',
        'hr_remarks',
        'hr_decided_at',
        'rejection_reason',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_half_day' => 'boolean',
            'total_days' => 'decimal:1',
            'manager_decided_at' => 'datetime',
            'hr_decided_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function hrUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_user_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function canBeCancelled(): bool
    {
        if (in_array($this->status, ['pending_manager', 'pending_hr'], true)) {
            return true;
        }

        return $this->status === 'approved' && $this->end_date && $this->end_date->isFuture();
    }
}
