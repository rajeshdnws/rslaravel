<?php

namespace App\Models\Projects;

use App\Models\Hr\Department;
use App\Models\Hr\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ErpProject extends Model
{
    use HasFactory;

    public const STATUSES = [
        'planning' => 'Planning',
        'active' => 'Active',
        'on_hold' => 'On Hold',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'critical' => 'Critical',
    ];

    protected $fillable = [
        'project_code',
        'name',
        'client_name',
        'description',
        'project_manager_id',
        'department_id',
        'status',
        'priority',
        'start_date',
        'due_date',
        'completed_at',
        'budget_amount',
        'progress_percent',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'datetime',
            'budget_amount' => 'decimal:2',
            'progress_percent' => 'integer',
        ];
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'project_manager_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'erp_project_members', 'project_id', 'employee_id')
            ->withPivot(['project_role', 'assigned_at'])
            ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ErpTask::class, 'project_id')->latest('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recalculateProgress(): int
    {
        $tasks = $this->tasks()->get(['id', 'status', 'progress_percent']);
        $total = $tasks->count();

        if ($total === 0) {
            $progress = $this->status === 'completed' ? 100 : 0;
        } else {
            $sum = $tasks->sum(function (ErpTask $task): int {
                if ($task->status === 'completed') {
                    return 100;
                }

                return max(0, min(100, (int) $task->progress_percent));
            });
            $progress = (int) round($sum / $total);
        }

        $updates = ['progress_percent' => $progress];
        if ($total > 0 && $progress === 100 && $this->status === 'active') {
            $updates['completed_at'] = $this->completed_at ?? now();
        }

        $this->update($updates);

        return $progress;
    }

    public function hasEmployeeAccess(Employee $employee): bool
    {
        if ($this->project_manager_id === $employee->id) {
            return true;
        }

        if ($this->members()->where('employees.id', $employee->id)->exists()) {
            return true;
        }

        return $this->tasks()->where('assigned_to', $employee->id)->exists();
    }

    public static function generateNextCode(): string
    {
        $prefix = 'PRJ-'.now()->year.'-';
        $latest = static::where('project_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('project_code');

        $seq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
