@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', ['heading' => 'My Attendance', 'title' => 'My Attendance'])

@section('content')
<p class="invoice-subtitle">Daily check-in/check-out, working hours ({{ $config->work_start_time }}–{{ $config->work_end_time }}, grace {{ $config->grace_minutes }}m), and correction requests</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

{{-- Check-in / Check-out Bar --}}
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head" style="margin-bottom:10px;">
        <div>
            <h2>Today — {{ today()->format('l, M j, Y') }}</h2>
            <p style="font-size:13px; margin-top:4px;">
                @if ($todayRecord && $todayRecord->check_out_at)
                    Checked in at <strong>{{ $todayRecord->check_in_at->format('H:i') }}</strong> · Checked out at <strong>{{ $todayRecord->check_out_at->format('H:i') }}</strong> · Worked <strong>{{ $todayRecord->formattedWorkedHours() }}</strong>
                @elseif ($todayRecord && $todayRecord->check_in_at)
                    Checked in at <strong>{{ $todayRecord->check_in_at->format('H:i') }}</strong> ({{ \App\Models\Hr\AttendanceRecord::WORK_MODES[$todayRecord->work_mode] ?? $todayRecord->work_mode }})
                    @if ($todayRecord->is_late) · <span style="color:#dc2626; font-weight:700;">Late by {{ $todayRecord->late_minutes }} min</span> @endif
                @else
                    Ready to check in.
                @endif
            </p>
        </div>

        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            @if (! $todayRecord || ! $todayRecord->check_in_at)
                <form method="POST" action="{{ route($isPortalRoute ? 'employee.attendance.check-in' : 'admin.attendance.check-in') }}" style="display:flex; gap:8px; align-items:center;">
                    @csrf
                    <select name="work_mode" style="width:auto; min-height:38px;">
                        <option value="office">Office</option>
                        @if ($config->allow_wfh)
                            <option value="wfh">Work From Home</option>
                        @endif
                    </select>
                    <input type="text" name="notes" placeholder="Optional note" style="width:180px; min-height:38px;">
                    <button type="submit" class="admin-button" style="min-height:38px;">Check In</button>
                </form>
            @elseif (! $todayRecord->check_out_at)
                <form method="POST" action="{{ route($isPortalRoute ? 'employee.attendance.check-out' : 'admin.attendance.check-out') }}" style="display:flex; gap:8px; align-items:center;">
                    @csrf
                    <input type="text" name="notes" placeholder="Check-out note" style="width:200px; min-height:38px;">
                    <button type="submit" class="admin-button" style="min-height:38px; background:#0f172a;">Check Out</button>
                </form>
            @else
                <span class="status-pill status-pill--active">Day Completed</span>
            @endif
        </div>
    </div>
</section>

{{-- Monthly Summary KPIs --}}
<section class="report-kpi-grid">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Present + Late</div>
        <div class="report-kpi-value">{{ $summary['present_days'] + $summary['late_days'] }}</div>
        <div class="report-kpi-sub">Late arrivals: {{ $summary['late_days'] }} · WFH: {{ $summary['wfh_days'] }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Half-Day / Absent</div>
        <div class="report-kpi-value">{{ $summary['half_days'] }} / {{ $summary['absent_days'] }}</div>
        <div class="report-kpi-sub">Half-day threshold: &lt; {{ $config->half_day_hours }}h</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Leave / Holidays</div>
        <div class="report-kpi-value">{{ $summary['leave_days'] }} / {{ $summary['holiday_days'] }}</div>
        <div class="report-kpi-sub">Weekly offs: {{ $summary['weekly_off_days'] }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Total Hours ({{ $selectedMonth }})</div>
        <div class="report-kpi-value">{{ $summary['total_worked_hours'] }}h</div>
        <div class="report-kpi-sub">{{ $summary['total_worked_minutes'] }} minutes logged</div>
    </article>
</section>

<div class="invoice-doc-grid">
    {{-- Attendance Records --}}
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Daily Records</h2>
            <form method="GET" action="{{ route($isPortalRoute ? 'employee.attendance' : 'admin.attendance.my') }}" style="display:flex; gap:8px;">
                <input type="month" name="month" value="{{ $selectedMonth }}" style="width:auto; min-height:36px;">
                <button type="submit" class="admin-button secondary" style="min-height:36px;">Load</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="invoice-table" style="min-width:480px;">
                <thead>
                    <tr>
                        <th>DATE</th>
                        <th>MODE</th>
                        <th>IN / OUT</th>
                        <th>HOURS</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $rec)
                        <tr>
                            <td><strong>{{ $rec->attendance_date?->format('M j, Y') }}</strong></td>
                            <td>{{ strtoupper($rec->work_mode) }}</td>
                            <td>
                                {{ $rec->check_in_at?->format('H:i') ?? '-' }} – {{ $rec->check_out_at?->format('H:i') ?? '-' }}
                                @if ($rec->is_late)
                                    <div style="font-size:11px; color:#dc2626;">+{{ $rec->late_minutes }}m late</div>
                                @endif
                            </td>
                            <td>{{ $rec->formattedWorkedHours() }}</td>
                            <td>
                                <span class="status-pill {{ $rec->status === 'present' ? 'status-pill--active' : ($rec->status === 'late' ? 'status-pill--notice_period' : ($rec->status === 'half_day' ? 'status-pill--on_leave' : 'status-pill--draft')) }}">
                                    {{ \App\Models\Hr\AttendanceRecord::STATUSES[$rec->status] ?? $rec->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No attendance records for {{ $selectedMonth }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Attendance Correction Request --}}
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Request Attendance Correction</h2>
        </div>

        <form method="POST" action="{{ route($isPortalRoute ? 'employee.attendance.corrections.store' : 'admin.attendance.corrections.store') }}" class="invoice-form-grid" style="margin-bottom:20px;">
            @csrf
            <label>
                Date
                <input type="date" name="attendance_date" value="{{ old('attendance_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
            </label>
            <label>
                Work Mode
                <select name="requested_work_mode" required>
                    <option value="office">Office</option>
                    @if ($config->allow_wfh)
                        <option value="wfh">Work From Home</option>
                    @endif
                </select>
            </label>
            <label>
                Check-In (HH:MM)
                <input type="time" name="check_in_time" value="{{ old('check_in_time', $config->work_start_time) }}">
            </label>
            <label>
                Check-Out (HH:MM)
                <input type="time" name="check_out_time" value="{{ old('check_out_time', $config->work_end_time) }}">
            </label>
            <label class="full">
                Requested Status
                <select name="requested_status" required>
                    <option value="present">Present</option>
                    <option value="half_day">Half Day</option>
                    <option value="late">Late</option>
                    <option value="absent">Absent</option>
                </select>
            </label>
            <label class="full">
                Reason
                <textarea name="reason" rows="2" required placeholder="Explain why correction is needed">{{ old('reason') }}</textarea>
            </label>
            <div class="full">
                <button type="submit" class="admin-button" style="min-height:38px;">Submit Correction</button>
            </div>
        </form>

        <h3 style="margin:0 0 10px; font-size:14px;">Recent Correction Requests</h3>
        <div class="erp-timeline">
            @forelse ($corrections as $corr)
                <div class="erp-timeline-item">
                    <div class="erp-timeline-head">
                        <strong>{{ $corr->attendance_date?->format('M j, Y') }} ({{ strtoupper($corr->requested_work_mode) }})</strong>
                        <span class="status-pill {{ $corr->status === 'approved' ? 'status-pill--active' : ($corr->status === 'rejected' ? 'status-pill--overdue' : 'status-pill--probation') }}" style="padding:2px 8px; font-size:11px;">
                            {{ strtoupper($corr->status) }}
                        </span>
                    </div>
                    <div style="font-size:12.5px; color:#475569;">{{ $corr->reason }}</div>
                    @if ($corr->review_remarks)
                        <div style="font-size:12px; color:#64748b; margin-top:4px;">Remarks: {{ $corr->review_remarks }}</div>
                    @endif
                </div>
            @empty
                <p style="color:#64748b; font-size:13px;">No correction requests submitted yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
