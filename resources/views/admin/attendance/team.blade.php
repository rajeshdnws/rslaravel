@extends('admin.layout', ['heading' => 'Team Attendance', 'title' => 'Team Attendance'])

@section('content')
<p class="invoice-subtitle">Monitor daily attendance and approve or reject team correction requests</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

@if ($canManageAll)
    <section class="panel invoice-panel" style="margin-bottom:20px;">
        <div class="invoice-panel-head">
            <h2>Mark / Override Attendance (HR)</h2>
        </div>
        <form method="POST" action="{{ route('admin.attendance.mark') }}" class="invoice-form-grid">
            @csrf
            <label>
                Employee
                <select name="employee_id" required>
                    <option value="">Select employee</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Date
                <input type="date" name="attendance_date" value="{{ $selectedDate }}" required>
            </label>
            <label>
                Status
                <select name="status" required>
                    @foreach (\App\Models\Hr\AttendanceRecord::STATUSES as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Work Mode
                <select name="work_mode" required>
                    @foreach (\App\Models\Hr\AttendanceRecord::WORK_MODES as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Check-In (optional)
                <input type="time" name="check_in_time">
            </label>
            <label>
                Check-Out (optional)
                <input type="time" name="check_out_time">
            </label>
            <div class="full">
                <button type="submit" class="admin-button" style="min-height:38px;">Save Attendance</button>
            </div>
        </form>
    </section>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Attendance Log ({{ $selectedDate }})</h2>
        <a class="btn-new-invoice" href="{{ route('admin.attendance.reports') }}">Monthly Report</a>
    </div>

    <form method="GET" action="{{ route('admin.attendance.team') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="date" name="date" value="{{ $selectedDate }}" style="width:auto; min-height:38px;">
        <select name="department_id" style="width:auto; min-height:38px;">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}" @selected($departmentId === $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <select name="status" style="width:auto; min-height:38px;">
            <option value="">All Statuses</option>
            @foreach (\App\Models\Hr\AttendanceRecord::STATUSES as $k => $lbl)
                <option value="{{ $k }}" @selected($activeStatus === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>DEPARTMENT</th>
                    <th>MODE</th>
                    <th>IN / OUT</th>
                    <th>HOURS</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $rec)
                    <tr>
                        <td><strong>{{ $rec->employee?->employee_code }}</strong> · {{ $rec->employee?->fullName() }}</td>
                        <td>{{ $rec->employee?->department?->name ?? '-' }}</td>
                        <td>{{ strtoupper($rec->work_mode) }}</td>
                        <td>{{ $rec->check_in_at?->format('H:i') ?? '-' }} – {{ $rec->check_out_at?->format('H:i') ?? '-' }}</td>
                        <td>{{ $rec->formattedWorkedHours() }}</td>
                        <td><span class="status-pill status-pill--draft">{{ \App\Models\Hr\AttendanceRecord::STATUSES[$rec->status] ?? $rec->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No attendance records for {{ $selectedDate }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Attendance Correction Requests</h2>
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>DATE</th>
                    <th>REQUESTED TIMES</th>
                    <th>REASON</th>
                    <th>STATUS</th>
                    <th>REVIEW</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($corrections as $corr)
                    <tr>
                        <td><strong>{{ $corr->employee?->employee_code }}</strong> · {{ $corr->employee?->fullName() }}</td>
                        <td>{{ $corr->attendance_date?->format('M j, Y') }}</td>
                        <td>
                            {{ $corr->requested_check_in_at?->format('H:i') ?? '-' }} – {{ $corr->requested_check_out_at?->format('H:i') ?? '-' }}
                            ({{ strtoupper($corr->requested_work_mode) }})
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($corr->reason, 60) }}</td>
                        <td><span class="status-pill {{ $corr->status === 'approved' ? 'status-pill--active' : ($corr->status === 'rejected' ? 'status-pill--overdue' : 'status-pill--probation') }}">{{ strtoupper($corr->status) }}</span></td>
                        <td class="actions-td">
                            @if ($corr->status === 'pending')
                                <form method="POST" action="{{ route('admin.attendance.corrections.review', $corr) }}" style="display:flex; gap:6px; align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="review_remarks" placeholder="Remarks (required if reject)" style="width:170px; min-height:32px; padding:4px 8px;">
                                    <button type="submit" name="decision" value="approved" class="quick-status-btn quick-status-btn--paid">Approve</button>
                                    <button type="submit" name="decision" value="rejected" class="quick-status-btn quick-status-btn--due">Reject</button>
                                </form>
                            @else
                                <span style="font-size:12px; color:#64748b;">{{ $corr->reviewer?->name ?? 'Reviewed' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No correction requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
