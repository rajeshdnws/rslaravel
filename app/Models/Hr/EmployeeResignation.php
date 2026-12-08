<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeResignation extends Model
{
    use HasFactory;

    public const STATUSES = [
        'submitted' => 'Submitted',
        'accepted' => 'Accepted (Notice Period)',
        'withdrawn' => 'Withdrawn',
        'exit_completed' => 'Exit Completed',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'employee_id',
        'resignation_date',
        'last_working_day',
        'notice_period_days',
        'reason',
        'status',
        'manager_remarks',
        'hr_remarks',
        'exit_interview_notes',
        'asset_clearance_done',
        'knowledge_transfer_done',
        'fnf_clearance_done',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'resignation_date' => 'date',
            'last_working_day' => 'date',
            'notice_period_days' => 'integer',
            'asset_clearance_done' => 'boolean',
            'knowledge_transfer_done' => 'boolean',
            'fnf_clearance_done' => 'boolean',
            'processed_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
