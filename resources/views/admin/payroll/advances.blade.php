@extends('admin.layout', ['heading' => 'Salary Advances', 'title' => 'Salary Advances'])

@section('content')
<p class="invoice-subtitle">Issue salary advances, define monthly EMI recovery schedules, and track remaining balances</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Record New Salary Advance</h2>
    </div>
    <form method="POST" action="{{ route('admin.payroll.advances.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Employee
            <select name="employee_id" required>
                <option value="">Select Employee</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Principal Amount (&#8377;)
            <input type="number" step="0.01" min="1" name="principal_amount" required>
        </label>
        <label>
            Monthly Installment (&#8377;)
            <input type="number" step="0.01" min="1" name="monthly_installment" required>
        </label>
        <label>
            Issued Date
            <input type="date" name="issued_date" value="{{ now()->toDateString() }}" required>
        </label>
        <label>
            Recovery Start Year
            <input type="number" name="recovery_start_year" value="{{ now()->year }}" min="2020" max="2099" required>
        </label>
        <label>
            Recovery Start Month
            <select name="recovery_start_month" required>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected((int) now()->month === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                @endfor
            </select>
        </label>
        <label>
            Reason
            <input type="text" name="reason" placeholder="Medical / relocation / personal advance" required>
        </label>
        <label style="display:flex; align-items:center; gap:8px; flex-direction:row; align-self:end; min-height:42px;">
            <input type="checkbox" name="auto_approve" value="1" checked style="width:18px; min-height:18px;">
            <span>Approve immediately for recovery</span>
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Save Salary Advance</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Salary Advance Ledger</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Advance #</th>
                    <th>Employee</th>
                    <th>Principal</th>
                    <th>Installment</th>
                    <th>Recovered</th>
                    <th>Remaining</th>
                    <th>Recovery Start</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($advances as $adv)
                    <tr>
                        <td><strong>{{ $adv->advance_number }}</strong></td>
                        <td>{{ $adv->employee?->fullName() }}</td>
                        <td>&#8377;{{ number_format((float) $adv->principal_amount, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $adv->monthly_installment, 2) }}/mo</td>
                        <td>&#8377;{{ number_format((float) $adv->recovered_amount, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $adv->remaining_amount, 2) }}</strong></td>
                        <td>{{ \Carbon\Carbon::createFromDate($adv->recovery_start_year, $adv->recovery_start_month, 1)->format('M Y') }}</td>
                        <td>
                            <span class="status-pill {{ $adv->status === 'recovered' ? 'status-pill--active' : 'status-pill--probation' }}">
                                {{ \App\Models\Payroll\SalaryAdvance::STATUSES[$adv->status] ?? $adv->status }}
                            </span>
                        </td>
                        <td>
                            @if ($adv->status === 'pending')
                                <div style="display:flex; gap:6px;">
                                    <form method="POST" action="{{ route('admin.payroll.advances.decide', $adv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="decision" value="approved">
                                        <button type="submit" class="admin-button" style="padding:4px 10px; font-size:11px; min-height:28px;">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payroll.advances.decide', $adv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="decision" value="rejected">
                                        <button type="submit" class="admin-button secondary" style="padding:4px 10px; font-size:11px; min-height:28px;">Reject</button>
                                    </form>
                                </div>
                            @elseif ($adv->status === 'approved' && (float) $adv->recovered_amount <= 0)
                                <form method="POST" action="{{ route('admin.payroll.advances.decide', $adv) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="decision" value="cancelled">
                                    <button type="submit" class="admin-button secondary" style="padding:4px 10px; font-size:11px; min-height:28px;">Cancel</button>
                                </form>
                            @else
                                <span style="font-size:12px; color:#64748b;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:24px; color:#64748b;">No salary advances recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $advances->links() }}</div>
</section>
@endsection
