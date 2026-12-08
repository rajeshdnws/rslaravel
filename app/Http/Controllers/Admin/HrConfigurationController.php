<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\HrConfiguration;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HrConfigurationController extends Controller
{
    public function edit(): View
    {
        return view('admin.hr.settings', [
            'config' => HrConfiguration::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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
        ]);

        $config = HrConfiguration::current();
        $config->update([
            'work_start_time' => $validated['work_start_time'],
            'work_end_time' => $validated['work_end_time'],
            'grace_minutes' => $validated['grace_minutes'],
            'half_day_hours' => $validated['half_day_hours'],
            'full_day_hours' => $validated['full_day_hours'],
            'weekly_off_days' => $validated['weekly_off_days'] ?? [],
            'allow_wfh' => $request->boolean('allow_wfh'),
            'require_manager_approval_for_leave' => $request->boolean('require_manager_approval_for_leave'),
            'require_hr_approval_for_leave' => $request->boolean('require_hr_approval_for_leave'),
        ]);

        AuditLogger::log('hr_settings_updated', $config, 'Updated HR attendance and leave configuration rules', newValues: $config->toArray());

        return redirect()
            ->route('admin.hr.settings')
            ->with('status', 'Attendance & Leave rules updated.');
    }
}
