@extends('admin.layout', ['heading' => 'Balance Sheet', 'title' => 'Balance Sheet'])

@section('content')
<p class="invoice-subtitle">Financial position as of {{ $bs['as_of_date'] }} &middot; Accounting Equation Check: <strong>{{ $bs['is_balanced'] ? 'Balanced (Assets = Liabilities + Equity)' : 'Out of Balance' }}</strong></p>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.finance.statements.balance-sheet') }}" class="invoice-form-grid">
        <label>As of Date <input type="date" name="as_of_date" value="{{ $bs['as_of_date'] }}"></label>
        <div style="display:flex; align-items:end; gap:8px; flex-wrap:wrap;">
            <button type="submit" class="admin-button">Generate Balance Sheet</button>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'balance-sheet', 'format' => 'csv', 'as_of_date' => $bs['as_of_date']]) }}">Export CSV</a>
            <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'balance-sheet', 'format' => 'pdf', 'as_of_date' => $bs['as_of_date']]) }}">Export PDF</a>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-doc-grid">
        <div>
            <h3 class="invoice-section-title">Assets</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Code</th><th>Asset Account</th><th>Balance (&#8377;)</th></tr></thead>
                    <tbody>
                        @foreach ($bs['assets'] as $a)
                            <tr>
                                <td><code>{{ $a['code'] }}</code></td>
                                <td>{{ $a['name'] }}</td>
                                <td><strong>&#8377;{{ number_format($a['amount'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2"><strong>Total Assets</strong></td>
                            <td><strong>&#8377;{{ number_format($bs['total_assets'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <h3 class="invoice-section-title">Liabilities &amp; Equity</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Code</th><th>Liability / Equity Account</th><th>Balance (&#8377;)</th></tr></thead>
                    <tbody>
                        @foreach ($bs['liabilities'] as $l)
                            <tr>
                                <td><code>{{ $l['code'] }}</code></td>
                                <td>{{ $l['name'] }}</td>
                                <td><strong>&#8377;{{ number_format($l['amount'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                        @foreach ($bs['equity'] as $eq)
                            <tr>
                                <td><code>{{ $eq['code'] }}</code></td>
                                <td>{{ $eq['name'] }}</td>
                                <td><strong>&#8377;{{ number_format($eq['amount'], 2) }}</strong></td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2"><strong>Total Liabilities &amp; Equity</strong></td>
                            <td><strong>&#8377;{{ number_format($bs['total_liabilities_and_equity'], 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
