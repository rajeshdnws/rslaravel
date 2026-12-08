@extends('admin.layout', ['heading' => 'Journal Entries', 'title' => 'Journal Entries'])

@section('content')
<p class="invoice-subtitle">Balanced double-entry journal vouchers. Posted entries are immutable and can only be corrected via Reversal or Adjustment entries.</p>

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
    <div class="invoice-panel-head"><h2>Create Manual / Adjustment Journal Entry</h2></div>
    <form method="POST" action="{{ route('admin.finance.journals.store') }}">
        @csrf
        <div class="invoice-form-grid" style="margin-bottom:14px;">
            <label>Entry Date <input type="date" name="entry_date" value="{{ old('entry_date', now()->toDateString()) }}" required></label>
            <label>Entry Type
                <select name="entry_type" required>
                    <option value="manual">Manual Journal</option>
                    <option value="adjustment">Audit / Adjustment Entry</option>
                </select>
            </label>
            <label>Description <input type="text" name="description" value="{{ old('description') }}" required></label>
            <label>Action
                <select name="action">
                    <option value="post">Post Immediately</option>
                    <option value="draft">Save as Draft</option>
                </select>
            </label>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Debit &amp; Credit Lines (Must Balance)</h3>
            @for ($i = 0; $i < 4; $i++)
                <div class="invoice-form-grid" style="margin-bottom:8px;">
                    <label>
                        Account Line #{{ $i + 1 }}
                        <select name="line_account_ids[]" {{ $i < 2 ? 'required' : '' }}>
                            @foreach ($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Debit (&#8377;) <input type="number" step="0.01" min="0" name="line_debits[]" value="0"></label>
                    <label>Credit (&#8377;) <input type="number" step="0.01" min="0" name="line_credits[]" value="0"></label>
                    <label>Line Narration <input type="text" name="line_descriptions[]" placeholder="Optional"></label>
                </div>
            @endfor
        </div>

        <div style="margin-top:14px;">
            <button type="submit" class="admin-button">Submit Journal Entry</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Journal Register</h2>
        <form method="GET" action="{{ route('admin.finance.journals') }}" style="display:flex; gap:8px;">
            <select name="status" style="width:auto; min-height:38px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Finance\JournalEntry::STATUSES as $k => $lbl)
                    <option value="{{ $k }}" @selected($activeStatus === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Entry #</th><th>Date</th><th>Type &amp; Ref</th><th>Lines (Dr / Cr)</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr>
                        <td><strong>{{ $entry->entry_number }}</strong></td>
                        <td>{{ $entry->entry_date->format('M j, Y') }}</td>
                        <td>
                            {{ \App\Models\Finance\JournalEntry::TYPES[$entry->entry_type] ?? $entry->entry_type }}<br>
                            <small style="color:#64748b;">{{ $entry->description }} {{ $entry->reference_number ? '('.$entry->reference_number.')' : '' }}</small>
                        </td>
                        <td>
                            @foreach ($entry->lines as $line)
                                <div style="font-size:12px;">
                                    <code>{{ $line->account?->code }}</code> {{ $line->account?->name }}:
                                    @if ((float) $line->debit > 0) <strong>Dr &#8377;{{ number_format((float) $line->debit, 2) }}</strong> @endif
                                    @if ((float) $line->credit > 0) <strong>Cr &#8377;{{ number_format((float) $line->credit, 2) }}</strong> @endif
                                </div>
                            @endforeach
                        </td>
                        <td><strong>&#8377;{{ number_format((float) $entry->total_debit, 2) }}</strong></td>
                        <td>
                            <span class="status-pill {{ $entry->status === 'posted' ? 'status-pill--active' : ($entry->status === 'reversed' ? 'status-pill--overdue' : 'status-pill--draft') }}">
                                {{ ucfirst($entry->status) }}
                            </span>
                            @if ($entry->reversedByEntry)
                                <br><small>Rev: {{ $entry->reversedByEntry->entry_number }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($entry->status === 'draft')
                                <form method="POST" action="{{ route('admin.finance.journals.post', $entry) }}">
                                    @csrf
                                    <button type="submit" class="admin-button" style="padding:4px 10px; font-size:11px; min-height:28px;">Post</button>
                                </form>
                            @elseif ($entry->status === 'posted')
                                <form method="POST" action="{{ route('admin.finance.journals.reverse', $entry) }}" style="display:flex; gap:4px;">
                                    @csrf
                                    <input type="text" name="reversal_reason" placeholder="Reversal reason" required style="width:120px; min-height:28px; font-size:11px; padding:3px 6px;">
                                    <button type="submit" class="admin-button secondary" style="padding:4px 8px; font-size:11px; min-height:28px;">Reverse</button>
                                </form>
                            @else
                                <span style="font-size:11px; color:#64748b;">Immutable</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No journal entries posted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $entries->links() }}</div>
</section>
@endsection
