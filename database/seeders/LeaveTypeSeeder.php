<?php

namespace Database\Seeders;

use App\Models\Hr\Holiday;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        HrConfiguration::current();

        $types = [
            ['name' => 'Casual Leave', 'code' => 'CL', 'annual_quota' => 12.0, 'is_paid' => true, 'requires_approval' => true, 'allow_half_day' => true, 'carry_forward' => false],
            ['name' => 'Sick Leave', 'code' => 'SL', 'annual_quota' => 10.0, 'is_paid' => true, 'requires_approval' => true, 'allow_half_day' => true, 'carry_forward' => false],
            ['name' => 'Privilege / Earned Leave', 'code' => 'PL', 'annual_quota' => 15.0, 'is_paid' => true, 'requires_approval' => true, 'allow_half_day' => false, 'carry_forward' => true],
            ['name' => 'Leave Without Pay', 'code' => 'LWP', 'annual_quota' => 0.0, 'is_paid' => false, 'requires_approval' => true, 'allow_half_day' => true, 'carry_forward' => false],
        ];

        foreach ($types as $type) {
            LeaveType::updateOrCreate(['code' => $type['code']], [...$type, 'is_active' => true]);
        }

        $year = now()->year;
        $holidays = [
            ['name' => 'Republic Day', 'holiday_date' => "{$year}-01-26", 'holiday_type' => 'public', 'is_recurring' => true],
            ['name' => 'Independence Day', 'holiday_date' => "{$year}-08-15", 'holiday_type' => 'public', 'is_recurring' => true],
            ['name' => 'Gandhi Jayanti', 'holiday_date' => "{$year}-10-02", 'holiday_type' => 'public', 'is_recurring' => true],
        ];

        foreach ($holidays as $holiday) {
            Holiday::updateOrCreate(
                ['holiday_date' => $holiday['holiday_date'], 'name' => $holiday['name']],
                [...$holiday, 'is_active' => true]
            );
        }
    }
}
