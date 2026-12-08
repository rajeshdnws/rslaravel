@extends('admin.layout', ['heading' => 'General Ledger', 'title' => 'General Ledger'])

@section('content')
<p class="invoice-subtitle">Account-wise immutable transaction audit trail with running balances and CSV/PDF export</p>

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.finance.gl') }}" class="invoice-form-grid">
        <label>GL Account
            <select name="account_id" required>
                @foreach ($accounts as $acc)
                    <option value="{{ $acc->id }}" @selected($selected_account?->id === $acc->id)>{{ $acc->code }} — {{ $acc->name }}</option>
                @endforeach
            </select>
        </label>
        <label>From Date <input type="date" name="from_date" value="{{ $from_date }}"></label>
        <label>To Date <input type="date" name="to_date" value="{{ $to_date }}"></label>
        <div style="display:flex; align-items:end; gap:8px; flex-wrap:wrap;">
            <button type="submit" class="admin-button">Run Ledger</button>
            @if ($selected_account)
                <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'general-ledger', 'format' => 'csv', 'account_id' => $selected_account->id, 'from_date' => $from_date, 'to_date' => $to_date]) }}">CSV</a>
                <a class="admin-button secondary" href="{{ route('admin.finance.statements.export', ['statement' => 'general-ledger', 'format' => 'pdf', 'account_id' => $selected_account->id, 'from_date' => $from_date, 'to_date' => $to_date]) }}">PDF</a>
            @endif
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $selected_account ? $selected_account->code.' — '.$selected_account->name : 'General Ledger' }}</h2>
        <div>
            Opening: <strong>&#8377;{{ number_format($opening_balance, 2) }}</strong> &middot;
            Closing: <strong>&#8377;{{ number_format($closing_balance, 2) }}</strong>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Date</th><th>Entry #</th><th>Reference</th><th>Description</th><th>Debit (&#8377;)</th><th>Credit (&#8377;)</th><th>Running Balance</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row['date'] }}</td>
                        <td><code>{{ $row['entry_number'] }}</code></td>
                        <td>{{ $row['reference'] ?: '-' }}</td>
                        <td>{{ $row['description'] }}</td>
                        <td>{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}</td>
                        <td>{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}</td>
                        <td><strong>&#8377;{{ number_format($row['running_balance'], 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No posted entries in this date range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
