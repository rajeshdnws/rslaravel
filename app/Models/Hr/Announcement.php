<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    public const PRIORITIES = [
        'normal' => 'Normal',
        'important' => 'Important',
        'urgent' => 'Urgent',
    ];

    protected $fillable = [
        'title',
        'content',
        'priority',
        'target_department_id',
        'publish_at',
        'expires_at',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'publish_at' => 'date',
            'expires_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'target_department_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeVisibleForEmployee(Builder $query, ?Employee $employee): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_published', true)
            ->where(function (Builder $q) use ($today): void {
                $q->whereNull('publish_at')->orWhere('publish_at', '<=', $today);
            })
            ->where(function (Builder $q) use ($today): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $today);
            })
            ->where(function (Builder $q) use ($employee): void {
                $q->whereNull('target_department_id');
                if ($employee && $employee->department_id) {
                    $q->orWhere('target_department_id', $employee->department_id);
                }
            });
    }
}
