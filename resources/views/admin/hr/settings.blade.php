@extends('admin.layout', ['heading' => 'HR Rules & Shifts', 'title' => 'HR Configuration'])

@section('content')
<p class="invoice-subtitle">Configure shift timings, late arrival grace period, half-day thresholds, weekly offs, and leave approval workflow</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Attendance &amp; Leave Rules</h2>
    </div>

    <form method="POST" action="{{ route('admin.hr.settings.update') }}" class="invoice-form-sections">
        @csrf
        @method('PUT')

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Shift &amp; Attendance Thresholds</h3>
            <div class="invoice-form-grid">
                <label>
                    Shift Start Time (24h HH:MM)
                    <input type="text" name="work_start_time" value="{{ old('work_start_time', $config->work_start_time) }}" required>
                    @error('work_start_time') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Shift End Time (24h HH:MM)
                    <input type="text" name="work_end_time" value="{{ old('work_end_time', $config->work_end_time) }}" required>
                    @error('work_end_time') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Late Grace Period (Minutes)
                    <input type="number" name="grace_minutes" value="{{ old('grace_minutes', $config->grace_minutes) }}" min="0" max="180" required>
                    @error('grace_minutes') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Half-Day Threshold (Hours)
                    <input type="number" step="0.1" name="half_day_hours" value="{{ old('half_day_hours', $config->half_day_hours) }}" min="1" max="12" required>
                    @error('half_day_hours') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Full-Day Standard Hours
                    <input type="number" step="0.1" name="full_day_hours" value="{{ old('full_day_hours', $config->full_day_hours) }}" min="1" max="16" required>
                    @error('full_day_hours') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label style="display:flex; align-items:center; gap:10px; flex-direction:row; align-self:end; min-height:42px;">
                    <input type="checkbox" name="allow_wfh" value="1" style="width:18px; min-height:18px;" @checked(old('allow_wfh', $config->allow_wfh))>
                    <span>Allow Work From Home (WFH) check-ins</span>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Weekly Off Days &amp; Leave Workflow</h3>
            <div style="margin-bottom:16px;">
                <strong style="display:block; margin-bottom:8px; font-size:13px;">Weekly Off Days (excluded from leave day counts)</strong>
                <div style="display:flex; gap:14px; flex-wrap:wrap;">
                    @php($selectedDays = old('weekly_off_days', $config->weekly_off_days ?? ['saturday', 'sunday']))
                    @foreach (\App\Models\Hr\HrConfiguration::WEEKDAYS as $key => $label)
                        <label class="perm-check-item">
                            <input type="checkbox" name="weekly_off_days[]" value="{{ $key }}" @checked(in_array($key, $selectedDays, true))>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="invoice-form-grid">
                <label style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                    <input type="checkbox" name="require_manager_approval_for_leave" value="1" style="width:18px; min-height:18px;" @checked(old('require_manager_approval_for_leave', $config->require_manager_approval_for_leave))>
                    <span>Require Reporting Manager approval for leave requests</span>
                </label>

                <label style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                    <input type="checkbox" name="require_hr_approval_for_leave" value="1" style="width:18px; min-height:18px;" @checked(old('require_hr_approval_for_leave', $config->require_hr_approval_for_leave))>
                    <span>Require final HR approval for leave requests</span>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Offer Letter &amp; Employment Policy Defaults</h3>
            <div class="invoice-form-grid">
                <label>
                    Standard Probation Period (Months)
                    <input type="number" name="probation_period_months" value="{{ old('probation_period_months', $config->probation_period_months ?? 3) }}" min="0" max="24" required>
                    @error('probation_period_months') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Notice Period During Probation (Calendar Days)
                    <input type="number" name="probation_notice_days" value="{{ old('probation_notice_days', $config->probation_notice_days ?? 15) }}" min="0" max="90" required>
                    @error('probation_notice_days') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Notice Period After Confirmation (Calendar Days)
                    <input type="number" name="notice_period_days" value="{{ old('notice_period_days', $config->notice_period_days ?? 60) }}" min="0" max="180" required>
                    @error('notice_period_days') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Lunch &amp; Break Timings
                    <input type="text" name="lunch_break_timings" value="{{ old('lunch_break_timings', $config->lunch_break_timings ?? '01:00 PM to 01:45 PM IST') }}" placeholder="e.g. 01:00 PM to 01:45 PM IST">
                    @error('lunch_break_timings') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Default Offer Validity (Days from Issue Date)
                    <input type="number" name="offer_validity_days" value="{{ old('offer_validity_days', $config->offer_validity_days ?? 7) }}" min="1" max="90" required>
                    @error('offer_validity_days') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">Save HR Configuration</button>
        </div>
    </form>
</section>
@endsection
