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
        'probation_period_months',
        'probation_notice_days',
        'notice_period_days',
        'lunch_break_timings',
        'offer_validity_days',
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
            'probation_period_months' => 'integer',
            'probation_notice_days' => 'integer',
            'notice_period_days' => 'integer',
            'offer_validity_days' => 'integer',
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
            'probation_period_months' => 3,
            'probation_notice_days' => 15,
            'notice_period_days' => 60,
            'lunch_break_timings' => '01:00 PM to 01:45 PM IST',
            'offer_validity_days' => 7,
        ]);
    }

    public function workingDaysLabel(): string
    {
        $offs = array_map('strtolower', $this->weekly_off_days ?? ['saturday', 'sunday']);
        $working = array_values(array_diff(array_keys(self::WEEKDAYS), $offs));
        if ($working === []) {
            return 'As per company operational calendar';
        }
        if ($working === ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']) {
            return 'Monday to Friday (5 Days / Week)';
        }
        if ($working === ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday']) {
            return 'Monday to Saturday (6 Days / Week)';
        }

        return implode(', ', array_map(fn (string $d): string => self::WEEKDAYS[$d], $working));
    }

    public function weeklyOffLabel(): string
    {
        $offs = array_map('strtolower', $this->weekly_off_days ?? ['saturday', 'sunday']);
        if ($offs === []) {
            return 'Rotational / As notified by HR';
        }

        return implode(' & ', array_map(fn (string $d): string => self::WEEKDAYS[$d] ?? ucfirst($d), $offs));
    }

    public function workingHoursLabel(): string
    {
        $start = $this->formatClockTime($this->work_start_time ?: '09:30');
        $end = $this->formatClockTime($this->work_end_time ?: '18:30');

        return "{$start} to {$end} IST";
    }

    private function formatClockTime(string $hhmm): string
    {
        try {
            return \Carbon\Carbon::createFromFormat('H:i', substr($hhmm, 0, 5))->format('h:i A');
        } catch (\Throwable) {
            return $hhmm;
        }
    }

    public function isWeeklyOff(\Carbon\CarbonInterface $date): bool
    {
        $dayName = strtolower($date->englishDayOfWeek);
        $offs = array_map('strtolower', $this->weekly_off_days ?? ['saturday', 'sunday']);

        return in_array($dayName, $offs, true);
    }
}
