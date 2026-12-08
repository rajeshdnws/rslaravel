@extends('admin.layout', ['heading' => 'Payroll Accounting Journal', 'title' => 'Payroll Accounting'])

@section('content')
<p class="invoice-subtitle">Controlled double-entry payroll expense &amp; liability journal postings ready for accounting ledger integration</p>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Posted Payroll Journal Entries</h2>
        <a href="{{ route('admin.payroll.index') }}" class="admin-button secondary">Back to Payroll Runs</a>
    </div>

    @forelse ($entries as $entry)
        <div class="invoice-section-card" style="margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
                <div>
                    <strong style="font-size:15px;">{{ $entry->entry_number }}</strong>
                    <span style="color:#64748b; font-size:13px;">&middot; {{ $entry->description }}</span>
                </div>
                <div style="font-size:13px;">
                    Posting Date: <strong>{{ $entry->posting_date->format('M j, Y') }}</strong> &middot;
                    <span class="status-pill status-pill--active">{{ strtoupper($entry->status) }}</span>
                </div>
            </div>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>GL Code</th>
                            <th>Account</th>
                            <th>Narration</th>
                            <th>Debit (&#8377;)</th>
                            <th>Credit (&#8377;)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entry->lines as $line)
                            <tr>
                                <td><code>{{ $line->account_code }}</code></td>
                                <td>{{ $line->account_name }}</td>
                                <td>{{ $line->narration }}</td>
                                <td>{{ $line->entry_side === 'debit' ? '₹'.number_format((float) $line->amount, 2) : '-' }}</td>
                                <td>{{ $line->entry_side === 'credit' ? '₹'.number_format((float) $line->amount, 2) : '-' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3"><strong>Journal Totals (Balanced)</strong></td>
                            <td><strong>&#8377;{{ number_format((float) $entry->total_debit, 2) }}</strong></td>
                            <td><strong>&#8377;{{ number_format((float) $entry->total_credit, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p style="text-align:center; padding:28px; color:#64748b;">No payroll accounting batches have been posted yet. Approve a payroll run and click "Post to Accounting".</p>
    @endforelse

    <div style="margin-top:14px;">{{ $entries->links() }}</div>
</section>
@endsection
