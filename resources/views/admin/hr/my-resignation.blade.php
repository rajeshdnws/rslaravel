@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', ['heading' => 'Resignation', 'title' => 'My Resignation'])

@section('content')
<p class="invoice-subtitle">Submit or track your resignation and notice period status</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Submit Resignation</h2>
    </div>

    <form method="POST" action="{{ route($isPortalRoute ? 'employee.resignation.store' : 'admin.hr.my-resignation.store') }}" class="invoice-form-grid" data-confirm="Submit your resignation request?" data-confirm-title="Submit Resignation">
        @csrf
        <label>
            Resignation Date
            <input type="date" name="resignation_date" value="{{ old('resignation_date', now()->toDateString()) }}" required>
            @error('resignation_date') <span class="field-error">{{ $message }}</span> @enderror
        </label>
        <label>
            Notice Period (Days)
            <input type="number" name="notice_period_days" value="{{ old('notice_period_days', 30) }}" min="0" max="180" required>
            @error('notice_period_days') <span class="field-error">{{ $message }}</span> @enderror
        </label>
        <label class="full">
            Reason
            <textarea name="reason" rows="3" required placeholder="Reason for resignation">{{ old('reason') }}</textarea>
            @error('reason') <span class="field-error">{{ $message }}</span> @enderror
        </label>
        <div class="full">
            <button type="submit" class="admin-button">Submit Resignation</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>My Resignation History</h2>
    </div>
    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>RESIGNATION DATE</th>
                    <th>LAST WORKING DAY</th>
                    <th>REASON</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($resignations as $res)
                    <tr>
                        <td>{{ $res->resignation_date?->format('M j, Y') }}</td>
                        <td>{{ $res->last_working_day?->format('M j, Y') ?? '-' }}</td>
                        <td>{{ $res->reason }}</td>
                        <td><span class="status-pill status-pill--draft">{{ \App\Models\Hr\EmployeeResignation::STATUSES[$res->status] ?? $res->status }}</span></td>
                        <td class="actions-td">
                            @if (in_array($res->status, ['submitted', 'accepted'], true))
                                <form method="POST" action="{{ route($isPortalRoute ? 'employee.resignation.withdraw' : 'admin.hr.my-resignation.withdraw', $res) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="quick-status-btn quick-status-btn--due">Withdraw</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No resignation records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
