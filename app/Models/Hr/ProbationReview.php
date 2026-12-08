<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProbationReview extends Model
{
    use HasFactory;

    public const OUTCOMES = [
        'pending' => 'Pending Review',
        'confirmed' => 'Confirmed (Active)',
        'extended' => 'Probation Extended',
        'terminated' => 'Terminated',
    ];

    protected $fillable = [
        'employee_id',
        'probation_end_date',
        'review_date',
        'reviewer_id',
        'outcome',
        'extended_until',
        'rating',
        'feedback',
        'decided_by',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'probation_end_date' => 'date',
            'review_date' => 'date',
            'extended_until' => 'date',
            'rating' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
