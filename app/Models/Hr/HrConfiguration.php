<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class HrConfiguration extends Model
{
    public const WEEKDAYS = [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday',
    ];

    protected $fillable = [
        'work_start_time',
        'work_end_time',
        'grace_minutes',
        'half_day_hours',
        'full_day_hours',
        'weekly_off_days',
        'allow_wfh',
        'require_manager_approval_for_leave',
        'require_hr_approval_for_leave',
    ];

    protected function casts(): array
    {
        return [
            'grace_minutes' => 'integer',
            'half_day_hours' => 'decimal:2',
            'full_day_hours' => 'decimal:2',
            'weekly_off_days' => 'array',
            'allow_wfh' => 'boolean',
            'require_manager_approval_for_leave' => 'boolean',
            'require_hr_approval_for_leave' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'work_start_time' => '09:30',
            'work_end_time' => '18:30',
            'grace_minutes' => 15,
            'half_day_hours' => 4.50,
            'full_day_hours' => 8.00,
            'weekly_off_days' => ['saturday', 'sunday'],
            'allow_wfh' => true,
            'require_manager_approval_for_leave' => true,
            'require_hr_approval_for_leave' => true,
        ]);
    }

    public function isWeeklyOff(\Carbon\CarbonInterface $date): bool
    {
        $dayName = strtolower($date->englishDayOfWeek);
        $offs = array_map('strtolower', $this->weekly_off_days ?? ['saturday', 'sunday']);

        return in_array($dayName, $offs, true);
    }
}
