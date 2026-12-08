<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeOnboardingTask extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'hr_docs' => 'HR Documentation',
        'it_setup' => 'IT & System Setup',
        'access' => 'Accounts & Access',
        'orientation' => 'Orientation & Induction',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
    ];

    public const DEFAULT_TASKS = [
        ['title' => 'Collect signed offer letter & NDA', 'category' => 'hr_docs'],
        ['title' => 'Verify government ID, PAN & address proof', 'category' => 'hr_docs'],
        ['title' => 'Provision work email & ERP account', 'category' => 'access'],
        ['title' => 'Assign workstation / laptop & tools', 'category' => 'it_setup'],
        ['title' => 'Complete team & company orientation', 'category' => 'orientation'],
    ];

    protected $fillable = [
        'employee_id',
        'title',
        'category',
        'assigned_to',
        'due_date',
        'status',
        'completed_at',
        'completed_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
