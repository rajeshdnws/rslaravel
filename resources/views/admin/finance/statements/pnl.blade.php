@extends('admin.layout', ['heading' => 'Profit & Loss Statement', 'title' => 'Profit & Loss'])

@section('content')
<p class="invoice-subtitle">Income Statement from {{ $pnl['from_date'] }} to {{ $pnl['to_date'] }}</p>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.finance.statements.pnl') }}" class="invoice-form-grid">
        <label>From Date <input type="date" name="from_date" value="{{ $pnl['from_date'] }}"></label>
        <label>To Date <input type="date" name="to_date" value="{{ $pnl['to_date'] }}"></label>
        <div style="display:flex; align-items:end; gap:8px; flex-wrap:wrap;">
            <button type="submit" class="admin-button">Run Report</button>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'pnl', 'format' => 'csv', 'from_date' => $pnl['from_date'], 'to_date' => $pnl['to_date']]) }}">Export CSV</a>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'pnl', 'format' => 'pdf', 'from_date' => $pnl['from_date'], 'to_date' => $pnl['to_date']]) }}">Export PDF</a>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-doc-grid">
        <div>
            <h3 class="invoice-section-title">Operating &amp; Other Revenue</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Code</th><th>Account</th><th>Amount (&#8377;)</th></tr></thead>
                    <tbody>
                        @foreach ($pnl['revenue_accounts'] as $rev)
                            <tr>
                                <td><code>{{ $rev['code'] }}</code></td>
                                <td>{{ $rev['name'] }}</td>
                                <td><strong>&#8377;{{ number_format($rev['amount'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2"><strong>Total Revenue</strong></td>
                            <td><strong>&#8377;{{ number_format($pnl['total_revenue'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <h3 class="invoice-section-title">Operating &amp; Payroll Expenses</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Code</th><th>Account</th><th>Amount (&#8377;)</th></tr></thead>
                    <tbody>
                        @foreach ($pnl['expense_accounts'] as $exp)
                            <tr>
                                <td><code>{{ $exp['code'] }}</code></td>
                                <td>{{ $exp['name'] }}</td>
                                <td><strong>&#8377;{{ number_format($exp['amount'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2"><strong>Total Expenses</strong></td>
                            <td><strong>&#8377;{{ number_format($pnl['total_expenses'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="invoice-section-card" style="margin-top:18px; display:flex; justify-content:space-between; align-items:center;">
        <strong style="font-size:16px;">Net Profit / (Loss) for Period</strong>
        <strong style="font-size:22px; color:{{ $pnl['net_profit'] >= 0 ? '#15803d' : '#dc2626' }};">&#8377;{{ number_format($pnl['net_profit'], 2) }}</strong>
    </div>
</section>
@endsection
