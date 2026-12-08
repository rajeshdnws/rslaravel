@extends('admin.layout', ['heading' => 'Leave Allocations', 'title' => 'Leave Allocations'])

@section('content')
<p class="invoice-subtitle">Allocate annual leave quotas and carry-forward balances to individual employees or all active staff</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Allocate Leave Balance</h2>
    </div>
    <form method="POST" action="{{ route('admin.leaves.allocations.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Employee (or leave blank for All Active Staff)
            <select name="employee_id">
                <option value="">All Active &amp; Probation Employees</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Leave Type
            <select name="leave_type_id" required>
                @foreach ($leaveTypes as $lt)
                    <option value="{{ $lt->id }}">{{ $lt->name }} ({{ $lt->code }})</option>
                @endforeach
            </select>
        </label>
        <label>
            Year
            <input type="number" name="year" value="{{ $year }}" min="2020" max="2099" required>
        </label>
        <label>
            Allocated Days
            <input type="number" step="0.5" min="0" name="allocated_days" value="12" required>
        </label>
        <label>
            Carried Forward Days
            <input type="number" step="0.5" min="0" name="carried_forward_days" value="0">
        </label>
        <div class="full">
            <button type="submit" class="admin-button">Save Allocation</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Employee Balances ({{ $year }})</h2>
        <form method="GET" action="{{ route('admin.leaves.allocations') }}" style="display:flex; gap:8px;">
            <input type="number" name="year" value="{{ $year }}" style="width:100px; min-height:36px;">
            <button type="submit" class="admin-button secondary" style="min-height:36px;">Load</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>LEAVE TYPE</th>
                    <th>ALLOCATED</th>
                    <th>CARRIED FWD</th>
                    <th>USED</th>
                    <th>PENDING</th>
                    <th>REMAINING</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($balances as $bal)
                    <tr>
                        <td><strong>{{ $bal->employee?->employee_code }}</strong> · {{ $bal->employee?->fullName() }}</td>
                        <td>{{ $bal->leaveType?->name }} ({{ $bal->leaveType?->code }})</td>
                        <td>{{ $bal->allocated_days }}</td>
                        <td>{{ $bal->carried_forward_days }}</td>
                        <td>{{ $bal->used_days }}</td>
                        <td>{{ $bal->pending_days }}</td>
                        <td><strong>{{ $bal->remainingDays() }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No leave allocations for {{ $year }} yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
