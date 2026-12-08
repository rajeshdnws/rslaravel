@extends('admin.layout', ['heading' => 'Monthly Attendance Report', 'title' => 'Attendance Reports'])

@section('content')
<p class="invoice-subtitle">Monthly summary of present, late, half-day, absent, WFH, leave, and working hours for {{ $monthLabel }}</p>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $monthLabel }}</h2>
        <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route('admin.attendance.team') }}">Daily Team View</a>
    </div>

    <form method="GET" action="{{ route('admin.attendance.reports') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="month" name="month" value="{{ $selectedMonth }}" style="width:auto; min-height:38px;">
        <select name="department_id" style="width:auto; min-height:38px;">
            <option value="">All Departments</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}" @selected($departmentId === $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Generate</button>
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>EMP ID</th>
                    <th>EMPLOYEE</th>
                    <th>DEPT</th>
                    <th>PRESENT</th>
                    <th>LATE</th>
                    <th>HALF DAY</th>
                    <th>ABSENT</th>
                    <th>WFH</th>
                    <th>LEAVE</th>
                    <th>HOURS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td><strong>{{ $row['employee']->employee_code }}</strong></td>
                        <td>{{ $row['employee']->fullName() }}</td>
                        <td>{{ $row['employee']->department?->name ?? '-' }}</td>
                        <td>{{ $row['summary']['present_days'] }}</td>
                        <td style="color:#ea580c; font-weight:700;">{{ $row['summary']['late_days'] }}</td>
                        <td>{{ $row['summary']['half_days'] }}</td>
                        <td style="color:#dc2626; font-weight:700;">{{ $row['summary']['absent_days'] }}</td>
                        <td>{{ $row['summary']['wfh_days'] }}</td>
                        <td>{{ $row['summary']['leave_days'] }}</td>
                        <td><strong>{{ $row['summary']['total_worked_hours'] }}h</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align:center; padding:24px; color:#64748b;">No employees in scope.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
