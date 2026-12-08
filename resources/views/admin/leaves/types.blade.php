@extends('admin.layout', ['heading' => 'Leave Types', 'title' => 'Leave Types'])

@section('content')
<p class="invoice-subtitle">Configure leave categories, annual quotas, paid/unpaid rules, and half-day options</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Add Leave Type</h2>
    </div>
    <form method="POST" action="{{ route('admin.leaves.types.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Leave Name
            <input type="text" name="name" placeholder="e.g. Paternity Leave" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </label>
        <label>
            Code
            <input type="text" name="code" placeholder="e.g. PAT" required>
            @error('code') <span class="field-error">{{ $message }}</span> @enderror
        </label>
        <label>
            Annual Quota (Days)
            <input type="number" step="0.5" min="0" name="annual_quota" value="12" required>
        </label>
        <label>
            Max Consecutive Days (Optional)
            <input type="number" min="1" name="max_consecutive_days">
        </label>
        <div class="full" style="display:flex; gap:18px; flex-wrap:wrap;">
            <label class="perm-check-item"><input type="checkbox" name="is_paid" value="1" checked><span>Paid Leave</span></label>
            <label class="perm-check-item"><input type="checkbox" name="requires_approval" value="1" checked><span>Requires Approval</span></label>
            <label class="perm-check-item"><input type="checkbox" name="allow_half_day" value="1" checked><span>Allow Half-Day</span></label>
            <label class="perm-check-item"><input type="checkbox" name="carry_forward" value="1"><span>Allow Carry Forward</span></label>
        </div>
        <div class="full">
            <button type="submit" class="admin-button">Save Leave Type</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Configured Leave Types ({{ $leaveTypes->count() }})</h2>
    </div>
    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>CODE</th>
                    <th>NAME</th>
                    <th>QUOTA</th>
                    <th>PAID</th>
                    <th>HALF-DAY</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaveTypes as $type)
                    <tr>
                        <td><strong>{{ $type->code }}</strong></td>
                        <td>{{ $type->name }}</td>
                        <td>{{ $type->annual_quota }} d</td>
                        <td>{{ $type->is_paid ? 'Yes' : 'No (LWP)' }}</td>
                        <td>{{ $type->allow_half_day ? 'Allowed' : 'No' }}</td>
                        <td><span class="status-pill {{ $type->is_active ? 'status-pill--active' : 'status-pill--inactive' }}">{{ $type->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="actions-td">
                            <form method="POST" action="{{ route('admin.leaves.types.toggle', $type) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="quick-status-btn">{{ $type->is_active ? 'Disable' : 'Enable' }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
