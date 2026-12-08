@extends('admin.layout', ['heading' => 'Cash Flow Statement', 'title' => 'Cash Flow Statement'])

@section('content')
<p class="invoice-subtitle">Consolidated Bank &amp; Cash receipts and disbursements from {{ $cf['from_date'] }} to {{ $cf['to_date'] }}</p>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.finance.statements.cash-flow') }}" class="invoice-form-grid">
        <label>From Date <input type="date" name="from_date" value="{{ $cf['from_date'] }}"></label>
        <label>To Date <input type="date" name="to_date" value="{{ $cf['to_date'] }}"></label>
        <div style="display:flex; align-items:end; gap:8px; flex-wrap:wrap;">
            <button type="submit" class="admin-button">Run Cash Flow</button>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'cash-flow', 'format' => 'csv', 'from_date' => $cf['from_date'], 'to_date' => $cf['to_date']]) }}">Export CSV</a>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'cash-flow', 'format' => 'pdf', 'from_date' => $cf['from_date'], 'to_date' => $cf['to_date']]) }}">Export PDF</a>
        </div>
    </form>
</section>

<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card"><div class="report-kpi-label">Opening Cash &amp; Bank</div><div class="report-kpi-value">&#8377;{{ number_format($cf['opening_cash'], 2) }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Total Inflows</div><div class="report-kpi-value" style="color:#15803d;">+&#8377;{{ number_format($cf['total_inflow'], 2) }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Total Outflows</div><div class="report-kpi-value" style="color:#dc2626;">-&#8377;{{ number_format($cf['total_outflow'], 2) }}</div></article>
    <article class="report-kpi-card"><div class="report-kpi-label">Closing Cash &amp; Bank</div><div class="report-kpi-value">&#8377;{{ number_format($cf['closing_cash'], 2) }}</div></article>
</section>

<section class="panel invoice-panel">
    <div class="invoice-doc-grid">
        <div>
            <h3 class="invoice-section-title">Cash Inflows</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Date</th><th>Ref</th><th>Description</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse ($cf['inflows'] as $in)
                            <tr>
                                <td>{{ $in['date'] }}</td>
                                <td><code>{{ $in['entry_number'] }}</code></td>
                                <td>{{ $in['description'] }}</td>
                                <td style="color:#15803d;"><strong>+&#8377;{{ number_format($in['amount'], 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">No inflows recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <h3 class="invoice-section-title">Cash Outflows</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Date</th><th>Ref</th><th>Description</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse ($cf['outflows'] as $out)
                            <tr>
                                <td>{{ $out['date'] }}</td>
                                <td><code>{{ $out['entry_number'] }}</code></td>
                                <td>{{ $out['description'] }}</td>
                                <td style="color:#dc2626;"><strong>-&#8377;{{ number_format($out['amount'], 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">No outflows recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
