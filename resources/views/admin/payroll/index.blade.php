@extends('admin.layout', ['heading' => 'Payroll Runs & History', 'title' => 'Payroll'])

@section('content')
<p class="invoice-subtitle">Monthly payroll processing workflow: Draft &rarr; Calculated &rarr; Reviewed &rarr; Approved &rarr; Paid</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

@php
    $authUser = auth()->user();
@endphp

@if ($authUser->hasPermission('payroll.process'))
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Generate Monthly Payroll Run</h2>
    </div>
    <form method="POST" action="{{ route('admin.payroll.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Year
            <input type="number" name="year" value="{{ old('year', now()->year) }}" min="2020" max="2099" required>
        </label>
        <label>
            Month
            <select name="month" required>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected((int) old('month', now()->month) === $m)>
                        {{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}
                    </option>
                @endfor
            </select>
        </label>
        <label>
            Batch Notes
            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="e.g. Monthly regular salary run">
        </label>
        <label style="display:flex; align-items:center; gap:8px; flex-direction:row; align-self:end; min-height:42px;">
            <input type="checkbox" name="calculate_immediately" value="1" checked style="width:18px; min-height:18px;">
            <span>Calculate eligible salaries immediately</span>
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Create Payroll Run</button>
        </div>
    </form>
</section>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Payroll History</h2>
        <form method="GET" action="{{ route('admin.payroll.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <input type="number" name="year" value="{{ $filterYear }}" placeholder="Filter Year" style="width:120px; min-height:38px;">
            <select name="status" style="width:auto; min-height:38px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Payroll\PayrollRun::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Batch #</th>
                    <th>Period</th>
                    <th>Employees</th>
                    <th>Gross Earnings</th>
                    <th>Deductions</th>
                    <th>Net Payable</th>
                    <th>Workflow Status</th>
                    <th>Accounting</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($runs as $run)
                    @php
                        $pillClass = match ($run->status) {
                            'paid' => 'status-pill--active',
                            'approved' => 'status-pill--sent',
                            'reviewed', 'calculated' => 'status-pill--probation',
                            default => 'status-pill--draft',
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $run->run_code }}</strong></td>
                        <td>{{ $run->periodLabel() }}</td>
                        <td>{{ $run->employee_count }}</td>
                        <td>&#8377;{{ number_format((float) $run->total_gross_earnings, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $run->total_deductions, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $run->total_net_pay, 2) }}</strong></td>
                        <td><span class="status-pill {{ $pillClass }}">{{ $run->statusLabel() }}</span></td>
                        <td>
                            @if ($run->accounting_posted && $run->accountingEntry)
                                <span class="status-pill status-pill--active">{{ $run->accountingEntry->entry_number }}</span>
                            @else
                                <span style="font-size:12px; color:#64748b;">Not Posted</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.payroll.show', $run) }}" class="admin-button secondary" style="padding:6px 12px; font-size:12px;">Open Batch</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:28px; color:#64748b;">No payroll runs generated yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:14px;">
        {{ $runs->links() }}
    </div>
</section>
@endsection
