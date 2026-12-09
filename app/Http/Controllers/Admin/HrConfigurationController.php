<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHrConfigurationRequest;
use App\Models\Hr\HrConfiguration;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HrConfigurationController extends Controller
{
    public function edit(): View
    {
        return view('admin.hr.settings', [
            'config' => HrConfiguration::current(),
        ]);
    }

    public function update(UpdateHrConfigurationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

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
            'probation_period_months' => $validated['probation_period_months'],
            'probation_notice_days' => $validated['probation_notice_days'],
            'notice_period_days' => $validated['notice_period_days'],
            'lunch_break_timings' => $validated['lunch_break_timings'] ?? null,
            'offer_validity_days' => $validated['offer_validity_days'],
        ]);

        AuditLogger::log('hr_settings_updated', $config, 'Updated HR attendance, leave, and offer letter configuration rules', newValues: $config->toArray());

        return redirect()
            ->route('admin.hr.settings')
            ->with('status', 'HR rules & offer policy defaults updated.');
    }
}
