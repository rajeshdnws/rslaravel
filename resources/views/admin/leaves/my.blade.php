@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', ['heading' => 'My Leaves', 'title' => 'My Leaves'])

@section('content')
<p class="invoice-subtitle">View leave balances, apply for leave (weekly offs and holidays are excluded automatically), and track status</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

{{-- Balances Grid --}}
<section class="report-kpi-grid">
    @foreach ($leaveTypes as $lt)
        @php
            $bal = $balances->get($lt->id);
            $allocated = $bal ? (float) $bal->allocated_days + (float) $bal->carried_forward_days : (float) $lt->annual_quota;
            $used = $bal ? (float) $bal->used_days : 0.0;
            $pending = $bal ? (float) $bal->pending_days : 0.0;
            $remaining = $bal ? $bal->remainingDays() : (float) $lt->annual_quota;
        @endphp
        <article class="report-kpi-card">
            <div class="report-kpi-label">{{ $lt->name }} ({{ $lt->code }})</div>
            <div class="report-kpi-value">{{ $lt->is_paid ? $remaining.' d' : 'Unpaid' }}</div>
            <div class="report-kpi-sub">
                @if ($lt->is_paid)
                    Quota: {{ $allocated }} · Used: {{ $used }} · Pending: {{ $pending }}
                @else
                    Used: {{ $used }} · Pending: {{ $pending }}
                @endif
            </div>
        </article>
    @endforeach
</section>

<div class="invoice-doc-grid">
    {{-- Apply Leave --}}
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Apply for Leave</h2>
        </div>

        <form method="POST" action="{{ route($isPortalRoute ? 'employee.leaves.apply' : 'admin.leaves.apply') }}" class="invoice-form-grid">
            @csrf
            <label class="full">
                Leave Type
                <select name="leave_type_id" required>
                    @foreach ($leaveTypes as $lt)
                        <option value="{{ $lt->id }}" @selected((string) old('leave_type_id') === (string) $lt->id)>
                            {{ $lt->name }} ({{ $lt->code }}) {{ $lt->is_paid ? '' : '- Unpaid' }}
                        </option>
                    @endforeach
                </select>
                @error('leave_type_id') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                Start Date
                <input type="date" name="start_date" value="{{ old('start_date', today()->toDateString()) }}" required>
                @error('start_date') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>
                End Date
                <input type="date" name="end_date" value="{{ old('end_date', today()->toDateString()) }}" required>
                @error('end_date') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                <input type="checkbox" name="is_half_day" value="1" style="width:18px; min-height:18px;" @checked(old('is_half_day'))>
                <span>Half-day leave</span>
            </label>

            <label>
                Half-Day Session
                <select name="half_day_session">
                    <option value="first_half">First Half</option>
                    <option value="second_half">Second Half</option>
                </select>
            </label>

            <label class="full">
                Reason
                <textarea name="reason" rows="3" required placeholder="Reason for leave">{{ old('reason') }}</textarea>
                @error('reason') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <div class="full">
                <button type="submit" class="admin-button">Submit Leave Request</button>
            </div>
        </form>
    </section>

    {{-- Upcoming Holidays Info --}}
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Holidays ({{ $year }})</h2>
            <a class="btn-new-invoice" style="color:#0f172a;" href="{{ route($isPortalRoute ? 'employee.holidays' : 'admin.holidays', ['year' => $year]) }}">Full Calendar</a>
        </div>
        <p style="font-size:13px; margin-bottom:12px;">
            Weekly Offs: <strong>{{ implode(', ', array_map('ucfirst', $config->weekly_off_days ?? ['saturday', 'sunday'])) }}</strong>
        </p>
        <div class="erp-kv-list">
            @forelse ($holidays as $hol)
                <div class="erp-kv-row">
                    <span>{{ $hol->holiday_date?->format('M j, Y (D)') }}</span>
                    <strong>{{ $hol->name }}</strong>
                </div>
            @empty
                <p style="color:#64748b; font-size:13px;">No holidays configured for {{ $year }}.</p>
            @endforelse
        </div>
    </section>
</div>

{{-- Leave History --}}
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Leave History</h2>
    </div>
    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>LEAVE TYPE</th>
                    <th>DATES</th>
                    <th>DAYS</th>
                    <th>STATUS</th>
                    <th>DECISION / REASON</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $app)
                    <tr>
                        <td><strong>{{ $app->leaveType?->name }}</strong></td>
                        <td>
                            {{ $app->start_date?->format('M j, Y') }} – {{ $app->end_date?->format('M j, Y') }}
                            @if ($app->is_half_day) <small style="color:#64748b;">({{ str_replace('_', ' ', $app->half_day_session ?? 'half day') }})</small> @endif
                        </td>
                        <td><strong>{{ $app->total_days }}</strong></td>
                        <td>
                            <span class="status-pill {{ $app->status === 'approved' ? 'status-pill--active' : ($app->status === 'rejected' ? 'status-pill--overdue' : ($app->status === 'cancelled' ? 'status-pill--inactive' : 'status-pill--probation')) }}">
                                {{ $app->statusLabel() }}
                            </span>
                        </td>
                        <td>
                            {{ \Illuminate\Support\Str::limit($app->reason, 50) }}
                            @if ($app->rejection_reason)
                                <div style="font-size:12px; color:#dc2626;">Rejected: {{ $app->rejection_reason }}</div>
                            @endif
                        </td>
                        <td class="actions-td">
                            @if ($app->canBeCancelled())
                                <form method="POST" action="{{ route($isPortalRoute ? 'employee.leaves.cancel' : 'admin.leaves.cancel', $app) }}" data-confirm="Cancel this leave application?" data-confirm-title="Cancel Leave">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="quick-status-btn quick-status-btn--due">Cancel</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No leave applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
