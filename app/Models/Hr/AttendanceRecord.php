<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceRecord extends Model
{
    use HasFactory;

    public const WORK_MODES = [
        'office' => 'Office',
        'wfh' => 'Work From Home',
    ];

    public const STATUSES = [
        'present' => 'Present',
        'late' => 'Late',
        'half_day' => 'Half Day',
        'absent' => 'Absent',
        'on_leave' => 'On Leave',
        'holiday' => 'Holiday',
        'weekly_off' => 'Weekly Off',
    ];

    protected $fillable = [
        'employee_id',
        'attendance_date',
        'check_in_at',
        'check_out_at',
        'work_mode',
        'status',
        'worked_minutes',
        'late_minutes',
        'is_late',
        'check_in_ip',
        'notes',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'worked_minutes' => 'integer',
            'late_minutes' => 'integer',
            'is_late' => 'boolean',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    public function formattedWorkedHours(): string
    {
        $mins = (int) $this->worked_minutes;
        if ($mins <= 0) {
            return '0h 00m';
        }

        $hours = intdiv($mins, 60);
        $rem = $mins % 60;

        return sprintf('%dh %02dm', $hours, $rem);
    }
}
