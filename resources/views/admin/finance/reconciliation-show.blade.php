@extends('admin.layout', ['heading' => "Reconciliation {$reconciliation->reconciliation_number}", 'title' => 'Bank Reconciliation'])

@section('content')
<p class="invoice-subtitle">{{ $reconciliation->account?->account_name }} &middot; {{ $reconciliation->statement_start_date->format('M j') }} – {{ $reconciliation->statement_end_date->format('M j, Y') }}</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Statement Closing Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $reconciliation->statement_closing_balance, 2) }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Book Ledger Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $reconciliation->book_balance, 2) }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Reconciled Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $reconciliation->reconciled_balance, 2) }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Status</div>
        <div class="report-kpi-value">{{ ucfirst($reconciliation->status) }}</div>
    </article>
</section>

<section class="panel invoice-panel">
    <form method="POST" action="{{ route('admin.finance.reconciliations.finalize', $reconciliation) }}">
        @csrf
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Cleared</th>
                        <th>Date</th>
                        <th>Entry #</th>
                        <th>Description</th>
                        <th>Signed Amount (&#8377;)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reconciliation->items as $item)
                        <tr>
                            <td>
                                <input type="checkbox" name="cleared_item_ids[]" value="{{ $item->id }}" @checked($item->is_cleared) @disabled($reconciliation->status === 'reconciled') style="width:18px; min-height:18px;">
                            </td>
                            <td>{{ $item->transaction_date->format('M j, Y') }}</td>
                            <td><code>{{ $item->journalLine?->journalEntry?->entry_number }}</code></td>
                            <td>{{ $item->description }}</td>
                            <td><strong>{{ (float) $item->amount >= 0 ? '+' : '' }}{{ number_format((float) $item->amount, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No ledger entries found in this statement window.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px; display:flex; gap:10px;">
            @if ($reconciliation->status !== 'reconciled')
                <button type="submit" class="admin-button">Finalize Reconciliation</button>
            @endif
            <a href="{{ route('admin.finance.reconciliations') }}" class="admin-button secondary">Back</a>
        </div>
    </form>
</section>
@endsection
