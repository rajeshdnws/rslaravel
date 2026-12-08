@extends('admin.layout', ['heading' => 'Bonuses, Incentives & Deductions', 'title' => 'Payroll Adjustments'])

@section('content')
<p class="invoice-subtitle">Manage monthly bonuses, performance incentives, reimbursements, and ad-hoc deductions</p>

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
        <h2>Add Monthly Adjustment</h2>
    </div>
    <form method="POST" action="{{ route('admin.payroll.adjustments.store') }}" class="invoice-form-grid">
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
            Year
            <input type="number" name="year" value="{{ old('year', $selectedYear) }}" min="2020" max="2099" required>
        </label>
        <label>
            Month
            <select name="month" required>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected((int) old('month', $selectedMonth) === $m)>
                        {{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}
                    </option>
                @endfor
            </select>
        </label>
        <label>
            Type
            <select name="adjustment_type" required>
                @foreach (\App\Models\Payroll\PayrollAdjustment::TYPES as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Category
            <select name="category" required>
                @foreach (\App\Models\Payroll\PayrollAdjustment::CATEGORIES as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Title
            <input type="text" name="title" placeholder="e.g. Q4 Spot Bonus" required>
        </label>
        <label>
            Amount (&#8377;)
            <input type="number" step="0.01" min="0.01" name="amount" required>
        </label>
        <label style="display:flex; align-items:center; gap:8px; flex-direction:row; align-self:end; min-height:42px;">
            <input type="checkbox" name="is_taxable" value="1" checked style="width:18px; min-height:18px;">
            <span>Taxable Component</span>
        </label>
        <label>
            Remarks
            <input type="text" name="remarks" placeholder="Optional details">
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Save Adjustment</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Period Adjustments ({{ \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->format('F Y') }})</h2>
        <form method="GET" action="{{ route('admin.payroll.adjustments') }}" style="display:flex; gap:8px;">
            <input type="number" name="year" value="{{ $selectedYear }}" style="width:100px; min-height:38px;">
            <select name="month" style="width:auto; min-height:38px;">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($selectedMonth === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                @endfor
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">View</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($adjustments as $adj)
                    <tr>
                        <td>{{ $adj->employee?->fullName() }}</td>
                        <td>{{ ucfirst($adj->adjustment_type) }}</td>
                        <td>{{ \App\Models\Payroll\PayrollAdjustment::CATEGORIES[$adj->category] ?? $adj->category }}</td>
                        <td>{{ $adj->title }}</td>
                        <td><strong>&#8377;{{ number_format((float) $adj->amount, 2) }}</strong></td>
                        <td><span class="status-pill {{ $adj->status === 'applied' ? 'status-pill--active' : 'status-pill--draft' }}">{{ ucfirst($adj->status) }}</span></td>
                        <td>
                            @if ($adj->status === 'pending')
                                <form method="POST" action="{{ route('admin.payroll.adjustments.destroy', $adj) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">Remove</button>
                                </form>
                            @else
                                <span style="font-size:12px; color:#64748b;">Locked</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No adjustments for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $adjustments->links() }}</div>
</section>
@endsection
