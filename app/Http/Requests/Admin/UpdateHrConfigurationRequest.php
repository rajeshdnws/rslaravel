<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\HrConfiguration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHrConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('hr_settings.manage') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'work_start_time' => ['required', 'date_format:H:i'],
            'work_end_time' => ['required', 'date_format:H:i'],
            'grace_minutes' => ['required', 'integer', 'min:0', 'max:180'],
            'half_day_hours' => ['required', 'numeric', 'min:1', 'max:12'],
            'full_day_hours' => ['required', 'numeric', 'min:1', 'max:16'],
            'weekly_off_days' => ['nullable', 'array'],
            'weekly_off_days.*' => [Rule::in(array_keys(HrConfiguration::WEEKDAYS))],
            'allow_wfh' => ['nullable', 'boolean'],
            'require_manager_approval_for_leave' => ['nullable', 'boolean'],
            'require_hr_approval_for_leave' => ['nullable', 'boolean'],
            'probation_period_months' => ['required', 'integer', 'min:0', 'max:24'],
            'probation_notice_days' => ['required', 'integer', 'min:0', 'max:90'],
            'notice_period_days' => ['required', 'integer', 'min:0', 'max:180'],
            'lunch_break_timings' => ['nullable', 'string', 'max:100'],
            'offer_validity_days' => ['required', 'integer', 'min:1', 'max:90'],
        ];
    }
}
