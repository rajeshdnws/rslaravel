@extends('employee.layout', ['heading' => 'Employee Dashboard', 'title' => 'Employee Portal'])

@section('content')
<p class="invoice-subtitle">Your unified self-service workspace: profile, attendance, leaves, salary slips, projects, tasks, announcements, and documents</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

@if (! $employee)
    <section class="panel invoice-panel">
        <p>Your user account is active, but no employee profile is linked yet. Please contact HR.</p>
    </section>
@else
    {{-- 1. Check-in / Check-out Bar + Attendance Summary KPIs --}}
    <section class="panel invoice-panel" style="margin-bottom:20px;">
        <div class="invoice-panel-head" style="margin-bottom:8px;">
            <div>
                <h2>Today's Attendance ({{ today()->format('l, M j, Y') }})</h2>
                <p style="font-size:13px; margin-top:4px;">
                    @if ($todayRecord && $todayRecord->check_out_at)
                        Checked in <strong>{{ $todayRecord->check_in_at->format('H:i') }}</strong> &middot;
                        Checked out <strong>{{ $todayRecord->check_out_at->format('H:i') }}</strong> &middot;
                        Worked <strong>{{ $todayRecord->formattedWorkedHours() }}</strong>
                    @elseif ($todayRecord && $todayRecord->check_in_at)
                        Checked in at <strong>{{ $todayRecord->check_in_at->format('H:i') }}</strong> ({{ strtoupper($todayRecord->work_mode) }})
                    @else
                        Ready to check in ({{ $hrConfig->work_start_time }}–{{ $hrConfig->work_end_time }}).
                    @endif
                </p>
            </div>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                @if (! $todayRecord || ! $todayRecord->check_in_at)
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}" style="display:flex; gap:8px; align-items:center;">
                        @csrf
                        <select name="work_mode" style="width:auto; min-height:38px;">
                            <option value="office">Office</option>
                            @if ($hrConfig->allow_wfh)
                                <option value="wfh">Work From Home</option>
                            @endif
                        </select>
                        <button type="submit" class="admin-button" style="min-height:38px;">Check In</button>
                    </form>
                @elseif (! $todayRecord->check_out_at)
                    <form method="POST" action="{{ route('employee.attendance.check-out') }}">
                        @csrf
                        <button type="submit" class="admin-button" style="min-height:38px; background:#0f172a;">Check Out</button>
                    </form>
                @else
                    <span class="status-pill status-pill--active">Day Completed</span>
                @endif
            </div>
        </div>
    </section>

    <section class="report-kpi-grid" style="margin-bottom:20px;">
        <article class="report-kpi-card">
            <div class="report-kpi-label">Attendance ({{ now()->format('M Y') }})</div>
            <div class="report-kpi-value">{{ $attendanceSummary['present_days'] + $attendanceSummary['late_days'] }}d</div>
            <div class="report-kpi-sub">Worked: {{ $attendanceSummary['total_worked_hours'] }}h &middot; Late: {{ $attendanceSummary['late_days'] }}d</div>
        </article>
        <article class="report-kpi-card">
            <div class="report-kpi-label">Leaves / Holidays</div>
            <div class="report-kpi-value">{{ $attendanceSummary['leave_days'] }} / {{ $attendanceSummary['holiday_days'] }}</div>
            <div class="report-kpi-sub">Half-days: {{ $attendanceSummary['half_days'] }} &middot; Absent: {{ $attendanceSummary['absent_days'] }}</div>
        </article>
        <article class="report-kpi-card">
            <div class="report-kpi-label">Assigned Projects</div>
            <div class="report-kpi-value">{{ $assignedProjects->count() }}</div>
            <div class="report-kpi-sub">Active &amp; collaborating projects</div>
        </article>
        <article class="report-kpi-card">
            <div class="report-kpi-label">Assigned Tasks</div>
            <div class="report-kpi-value">{{ $assignedTasks->where('status', '!=', 'completed')->count() }} Open</div>
            <div class="report-kpi-sub">{{ $assignedTasks->where('status', 'completed')->count() }} completed of {{ $assignedTasks->count() }}</div>
        </article>
    </section>

    {{-- 2. Personal Profile & Leave Balance --}}
    <div class="invoice-doc-grid" style="margin-bottom:20px;">
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Personal Profile</h2>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <a href="{{ route('employee.profile') }}" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">Full Profile</a>
                    <a href="{{ route('employee.profile.edit') }}" class="admin-button" style="padding:4px 10px; font-size:12px;">Edit Bank &amp; KYC</a>
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; font-size:13.5px;">
                <div><strong>Employee ID:</strong> {{ $employee->employee_code }}</div>
                <div><strong>Name:</strong> {{ $employee->fullName() }}</div>
                <div><strong>Department:</strong> {{ $employee->department?->name ?? 'N/A' }}</div>
                <div><strong>Designation:</strong> {{ $employee->designation?->name ?? 'N/A' }}</div>
                <div><strong>Reporting Manager:</strong> {{ $employee->reportingManager?->fullName() ?? 'N/A' }}</div>
                <div><strong>Joining Date:</strong> {{ $employee->joining_date?->format('M j, Y') }}</div>
                <div><strong>Email:</strong> {{ $employee->email }}</div>
                <div><strong>Phone:</strong> {{ $employee->phone ?: '-' }}</div>
            </div>
        </section>

        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Leave Balances ({{ now()->year }})</h2></div>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                @foreach ($leaveTypes as $lt)
                    @php
                        $bal = $leaveBalances->get($lt->id);
                        $rem = $bal ? $bal->remainingDays() : (float) $lt->annual_quota;
                    @endphp
                    <div class="invoice-section-card" style="padding:10px 14px; min-width:120px;">
                        <div style="font-size:11.5px; color:#64748b;">{{ $lt->name }}</div>
                        <strong style="font-size:18px;">{{ $rem }}d</strong>
                        <small style="display:block; font-size:11px; color:#64748b;">Quota {{ $bal?->allocated_days ?? $lt->annual_quota }}d</small>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- 3. Leave Application & Leave History --}}
    <div class="invoice-doc-grid" style="margin-bottom:20px;">
        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Apply for Leave</h2></div>
            <form method="POST" action="{{ route('employee.leaves.apply') }}" class="invoice-form-grid">
                @csrf
                <label>Leave Type
                    <select name="leave_type_id" required>
                        @foreach ($leaveTypes as $lt)
                            <option value="{{ $lt->id }}">{{ $lt->name }} ({{ $lt->code }})</option>
                        @endforeach
                    </select>
                </label>
                <label>Start Date <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required></label>
                <label>End Date <input type="date" name="end_date" value="{{ old('end_date', now()->toDateString()) }}" required></label>
                <label>Reason <input type="text" name="reason" placeholder="Reason for leave" required></label>
                <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Submit Leave</button></div>
            </form>
        </section>

        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Recent Leave History</h2></div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Type</th><th>Dates</th><th>Days</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse ($leaveHistory as $lv)
                            <tr>
                                <td>{{ $lv->leaveType?->code }}</td>
                                <td>{{ $lv->start_date->format('M j') }} &ndash; {{ $lv->end_date->format('M j') }}</td>
                                <td>{{ $lv->total_days }}d</td>
                                <td><span class="status-pill status-pill--draft">{{ $lv->statusLabel() }}</span></td>
                                <td>
                                    @if ($lv->canBeCancelled())
                                        <form method="POST" action="{{ route('employee.leaves.cancel', $lv) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="admin-button secondary" style="padding:3px 8px; font-size:11px;">Cancel</button>
                                        </form>
                                    @else
                                        <span style="font-size:11px; color:#64748b;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; color:#64748b;">No leave applications yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- 4. Assigned Projects & Assigned Tasks --}}
    <div class="invoice-doc-grid" style="margin-bottom:20px;">
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Assigned Projects</h2>
                <a href="{{ route('employee.projects') }}" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">All Projects</a>
            </div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Project</th><th>Manager</th><th>Progress</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($assignedProjects as $prj)
                            <tr>
                                <td><strong>{{ $prj->project_code }}</strong> &middot; {{ $prj->name }}</td>
                                <td>{{ $prj->manager?->fullName() ?? '-' }}</td>
                                <td><strong>{{ $prj->progress_percent }}%</strong></td>
                                <td><span class="status-pill status-pill--sent">{{ \App\Models\Projects\ErpProject::STATUSES[$prj->status] ?? $prj->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">No projects assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>My Assigned Tasks</h2></div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Task</th><th>Project</th><th>Priority</th><th>Status</th><th>Update</th></tr></thead>
                    <tbody>
                        @forelse ($assignedTasks as $task)
                            <tr>
                                <td><a href="{{ route('employee.tasks.show', $task) }}" style="font-weight:700; color:#ea580c;">{{ $task->task_code }} — {{ $task->title }}</a></td>
                                <td>{{ $task->project?->name }}</td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td><span class="status-pill {{ $task->status === 'completed' ? 'status-pill--active' : 'status-pill--draft' }}">{{ \App\Models\Projects\ErpTask::STATUSES[$task->status] ?? $task->status }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('employee.tasks.status', $task) }}" style="display:flex; gap:4px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" style="width:auto; min-height:28px; font-size:11px; padding:2px 4px;">
                                            @foreach (\App\Models\Projects\ErpTask::STATUSES as $k => $lbl)
                                                <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="admin-button secondary" style="padding:3px 8px; font-size:11px; min-height:28px;">Go</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; color:#64748b;">No tasks assigned to you yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- 5. Salary Slips & Employee Documents --}}
    <div class="invoice-doc-grid" style="margin-bottom:20px;">
        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Salary Slips</h2></div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Payslip #</th><th>Period</th><th>Net Salary</th><th>Download</th></tr></thead>
                    <tbody>
                        @forelse ($payslips as $slip)
                            <tr>
                                <td><strong>{{ $slip->payslip_number }}</strong></td>
                                <td>{{ $slip->periodLabel() }}</td>
                                <td><strong>&#8377;{{ number_format((float) $slip->net_salary, 2) }}</strong></td>
                                <td>
                                    <a href="{{ route('employee.payslips.download', $slip) }}" class="admin-button" style="padding:4px 10px; font-size:11px;">PDF</a>
                                    <a href="{{ route('employee.payslips.download', ['item' => $slip, 'format' => 'html']) }}" target="_blank" class="admin-button secondary" style="padding:4px 10px; font-size:11px;">Print</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">No approved salary slips available yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>My Documents</h2></div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Title</th><th>Type</th><th>Verified</th><th>Download</th></tr></thead>
                    <tbody>
                        @forelse ($documents as $doc)
                            <tr>
                                <td><strong>{{ $doc->title }}</strong></td>
                                <td>{{ ucfirst(str_replace('_', ' ', $doc->document_type)) }}</td>
                                <td>{{ $doc->is_verified ? 'Verified' : 'Pending' }}</td>
                                <td><a href="{{ route('employee.documents.download', $doc) }}" class="admin-button secondary" style="padding:4px 10px; font-size:11px;">Download</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">No documents uploaded on your profile yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- 6. Company Announcements & Holidays --}}
    <div class="invoice-doc-grid">
        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Company Announcements</h2></div>
            @forelse ($announcements as $ann)
                <div class="invoice-section-card" style="margin-bottom:10px; padding:12px;">
                    <strong>{{ $ann->title }}</strong> <span class="status-pill status-pill--sent" style="font-size:10px;">{{ ucfirst($ann->priority) }}</span>
                    <p style="font-size:13px; color:#475569; margin-top:4px;">{{ $ann->content }}</p>
                </div>
            @empty
                <p style="font-size:13px; color:#64748b;">No active announcements.</p>
            @endforelse
        </section>

        <section class="panel invoice-panel">
            <div class="invoice-panel-head"><h2>Upcoming Holidays</h2></div>
            @forelse ($holidays as $hol)
                <div class="invoice-section-card" style="margin-bottom:8px; padding:10px 12px; display:flex; justify-content:space-between;">
                    <strong>{{ $hol->name }}</strong>
                    <span>{{ $hol->holiday_date->format('D, M j, Y') }}</span>
                </div>
            @empty
                <p style="font-size:13px; color:#64748b;">No upcoming holidays scheduled.</p>
            @endforelse
        </section>
    </div>
@endif
@endsection
