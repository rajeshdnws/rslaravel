@extends('admin.layout', ['heading' => 'Budget Management', 'title' => 'Finance Budgets'])

@section('content')
<p class="invoice-subtitle">Allocate fiscal budgets per expense account and track live General Ledger spending &amp; variance</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Set Expense Budget</h2></div>
    <form method="POST" action="{{ route('admin.finance.budgets.store') }}" class="invoice-form-grid">
        @csrf
        <label>Budget Name <input type="text" name="name" placeholder="e.g. Cloud Hosting Dec 2026" required></label>
        <label>Fiscal Year <input type="number" name="fiscal_year" value="{{ $fiscalYear }}" min="2020" max="2099" required></label>
        <label>Period Type
            <select name="period_type" required>
                @foreach (\App\Models\Finance\FinanceBudget::PERIOD_TYPES as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Month (For Monthly Budgets)
            <select name="month">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected((int) now()->month === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                @endfor
            </select>
        </label>
        <label>Expense GL Account
            <select name="finance_account_id" required>
                @foreach ($expenseAccounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Category (Optional)
            <select name="expense_category_id">
                <option value="">Any Category</option>
                @foreach ($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
            </select>
        </label>
        <label>Allocated Budget (&#8377;) <input type="number" step="0.01" min="1" name="allocated_amount" required></label>
        <label>Alert Threshold (%) <input type="number" name="alert_threshold_percent" value="80" min="1" max="100" required></label>
        <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Save Budget</button></div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Budget vs. Actual Variance ({{ $fiscalYear }})</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Budget</th><th>Period</th><th>GL Account</th><th>Allocated</th><th>Actual Spent</th><th>Remaining</th><th>Utilization</th></tr></thead>
            <tbody>
                @forelse ($variances as $row)
                    @php
                        $b = $row['budget'];
                    @endphp
                    <tr>
                        <td><strong>{{ $b->name }}</strong></td>
                        <td>{{ ucfirst($b->period_type) }} {{ $b->month ? \Carbon\Carbon::createFromDate($b->fiscal_year, $b->month, 1)->format('M Y') : $b->fiscal_year }}</td>
                        <td><code>{{ $b->glAccount?->code }}</code> {{ $b->glAccount?->name }}</td>
                        <td>&#8377;{{ number_format($row['allocated'], 2) }}</td>
                        <td>&#8377;{{ number_format($row['actual_spent'], 2) }}</td>
                        <td style="color:{{ $row['over_budget'] ? '#dc2626' : '#15803d' }};">
                            <strong>&#8377;{{ number_format($row['remaining'], 2) }}</strong>
                        </td>
                        <td>
                            <span class="status-pill {{ $row['over_budget'] ? 'status-pill--overdue' : ($row['near_limit'] ? 'status-pill--probation' : 'status-pill--active') }}">
                                {{ $row['utilization_percent'] }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No budgets configured for {{ $fiscalYear }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
