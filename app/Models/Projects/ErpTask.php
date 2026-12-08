<?php

namespace App\Models\Projects;

use App\Models\Hr\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErpTask extends Model
{
    use HasFactory;

    public const STATUSES = [
        'todo' => 'To Do',
        'in_progress' => 'In Progress',
        'review' => 'In Review',
        'completed' => 'Completed',
        'blocked' => 'Blocked',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    protected $fillable = [
        'task_code',
        'project_id',
        'title',
        'description',
        'assigned_to',
        'created_by',
        'status',
        'priority',
        'start_date',
        'due_date',
        'completed_at',
        'estimated_hours',
        'actual_hours',
        'progress_percent',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'datetime',
            'estimated_hours' => 'decimal:1',
            'actual_hours' => 'decimal:1',
            'progress_percent' => 'integer',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(ErpProject::class, 'project_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ErpTaskComment::class, 'task_id')->latest('id');
    }

    public function defaultProgressForStatus(string $status): int
    {
        return match ($status) {
            'completed' => 100,
            'review' => 75,
            'in_progress' => 50,
            default => 0,
        };
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->status !== 'completed'
            && $this->due_date->copy()->endOfDay()->isPast();
    }

    public static function generateNextCode(): string
    {
        $latest = static::orderByDesc('id')->value('task_code');
        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return 'TSK-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
