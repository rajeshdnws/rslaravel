@extends('admin.layout', ['heading' => 'Leave Approvals', 'title' => 'Leave Approvals'])

@section('content')
<p class="invoice-subtitle">Review and decide reporting team and HR leave applications</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Leave Applications ({{ $applications->total() }})</h2>
    </div>

    <div class="invoice-filter-tabs" style="margin-bottom:16px;">
        <a class="invoice-tab {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('admin.leaves.approvals') }}">All</a>
        @foreach (\App\Models\Hr\LeaveApplication::STATUSES as $key => $label)
            <a class="invoice-tab {{ $activeStatus === $key ? 'active' : '' }}" href="{{ route('admin.leaves.approvals', ['status' => $key]) }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>LEAVE TYPE</th>
                    <th>DATES (DAYS)</th>
                    <th>REASON</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $app)
                    <tr>
                        <td>
                            <strong>{{ $app->employee?->employee_code }}</strong> · {{ $app->employee?->fullName() }}
                            <div style="font-size:12px; color:#64748b;">{{ $app->employee?->department?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $app->leaveType?->name }}</td>
                        <td>
                            {{ $app->start_date?->format('M j') }} – {{ $app->end_date?->format('M j, Y') }}
                            <div><strong>{{ $app->total_days }} d</strong></div>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($app->reason, 60) }}</td>
                        <td>
                            <span class="status-pill {{ $app->status === 'approved' ? 'status-pill--active' : ($app->status === 'rejected' ? 'status-pill--overdue' : ($app->status === 'cancelled' ? 'status-pill--inactive' : 'status-pill--probation')) }}">
                                {{ $app->statusLabel() }}
                            </span>
                        </td>
                        <td class="actions-td">
                            @if ($app->status === 'pending_manager' && $canApproveTeam)
                                <form method="POST" action="{{ route('admin.leaves.manager', $app) }}" style="display:flex; gap:6px; align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="remarks" placeholder="Remarks (req. if reject)" style="width:160px; min-height:32px; padding:4px 8px;">
                                    <button type="submit" name="decision" value="approved" class="quick-status-btn quick-status-btn--paid">Manager Approve</button>
                                    <button type="submit" name="decision" value="rejected" class="quick-status-btn quick-status-btn--due">Reject</button>
                                </form>
                            @elseif (in_array($app->status, ['pending_hr', 'pending_manager'], true) && $canApproveHr)
                                <form method="POST" action="{{ route('admin.leaves.hr', $app) }}" style="display:flex; gap:6px; align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="remarks" placeholder="HR remarks (req. if reject)" style="width:160px; min-height:32px; padding:4px 8px;">
                                    <button type="submit" name="decision" value="approved" class="quick-status-btn quick-status-btn--paid">HR Approve</button>
                                    <button type="submit" name="decision" value="rejected" class="quick-status-btn quick-status-btn--due">Reject</button>
                                </form>
                            @else
                                <span style="font-size:12px; color:#64748b;">
                                    {{ $app->rejection_reason ? 'Reason: '.$app->rejection_reason : '-' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No leave applications found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
