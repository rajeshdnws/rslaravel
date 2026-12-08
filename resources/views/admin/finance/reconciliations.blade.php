@extends('admin.layout', ['heading' => 'Bank Reconciliation', 'title' => 'Bank Reconciliation'])

@section('content')
<p class="invoice-subtitle">Match bank statement closing balances against posted General Ledger entries</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Start Statement Reconciliation</h2></div>
    <form method="POST" action="{{ route('admin.finance.reconciliations.store') }}" class="invoice-form-grid">
        @csrf
        <label>Bank / Cash Account
            <select name="bank_cash_account_id" required>
                @foreach ($accounts as $acct)
                    <option value="{{ $acct->id }}">{{ $acct->account_name }}</option>
                @endforeach
            </select>
        </label>
        <label>Statement Start <input type="date" name="statement_start_date" value="{{ now()->startOfMonth()->toDateString() }}" required></label>
        <label>Statement End <input type="date" name="statement_end_date" value="{{ now()->toDateString() }}" required></label>
        <label>Statement Closing Balance (&#8377;) <input type="number" step="0.01" name="statement_closing_balance" required></label>
        <label>Notes <input type="text" name="notes"></label>
        <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Prepare Statement</button></div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Reconciliation #</th><th>Account</th><th>Statement Window</th><th>Statement Bal.</th><th>Book Bal.</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse ($reconciliations as $rec)
                    <tr>
                        <td><strong>{{ $rec->reconciliation_number }}</strong></td>
                        <td>{{ $rec->account?->account_name }}</td>
                        <td>{{ $rec->statement_start_date->format('M j') }} &ndash; {{ $rec->statement_end_date->format('M j, Y') }}</td>
                        <td>&#8377;{{ number_format((float) $rec->statement_closing_balance, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $rec->book_balance, 2) }}</td>
                        <td><span class="status-pill {{ $rec->status === 'reconciled' ? 'status-pill--active' : 'status-pill--draft' }}">{{ ucfirst($rec->status) }}</span></td>
                        <td><a href="{{ route('admin.finance.reconciliations.show', $rec) }}" class="admin-button secondary" style="padding:4px 10px; font-size:12px;">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No bank reconciliations started yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $reconciliations->links() }}</div>
</section>
@endsection
