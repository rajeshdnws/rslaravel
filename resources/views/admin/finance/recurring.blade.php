@extends('admin.layout', ['heading' => 'Recurring Expenses', 'title' => 'Recurring Expenses'])

@section('content')
<p class="invoice-subtitle">Automate monthly, quarterly, or yearly rent, cloud hosting, and subscription bills</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>New Recurring Expense Schedule</h2>
        <form method="POST" action="{{ route('admin.finance.recurring.process') }}">
            @csrf
            <button type="submit" class="admin-button" style="background:#0f172a;">Process Due Recurring Expenses</button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.finance.recurring.store') }}" class="invoice-form-grid">
        @csrf
        <label>Title <input type="text" name="title" placeholder="e.g. AWS Production Cloud" required></label>
        <label>Category
            <select name="expense_category_id" required>
                @foreach ($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
            </select>
        </label>
        <label>Vendor
            <select name="vendor_id">
                <option value="">None</option>
                @foreach ($vendors as $v) <option value="{{ $v->id }}">{{ $v->name }}</option> @endforeach
            </select>
        </label>
        <label>Frequency
            <select name="frequency" required>
                @foreach (\App\Models\Finance\RecurringExpense::FREQUENCIES as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Amount (&#8377;) <input type="number" step="0.01" min="1" name="amount" required></label>
        <label>Tax (&#8377;) <input type="number" step="0.01" min="0" name="tax_amount" value="0"></label>
        <label>Start / First Due Date <input type="date" name="start_date" value="{{ now()->toDateString() }}" required></label>
        <label>Auto-Pay From Account (Optional)
            <select name="payment_account_id">
                <option value="">Create as Unpaid Payable</option>
                @foreach ($paymentAccounts as $pa) <option value="{{ $pa->id }}">{{ $pa->account_name }}</option> @endforeach
            </select>
        </label>
        <label style="display:flex; align-items:center; gap:8px; flex-direction:row; align-self:end; min-height:42px;">
            <input type="checkbox" name="auto_post" value="1" checked style="width:18px; min-height:18px;">
            <span>Auto-pay if account selected</span>
        </label>
        <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Save Schedule</button></div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Schedule</th><th>Category / Vendor</th><th>Amount + Tax</th><th>Frequency</th><th>Next Due</th><th>Last Generated</th></tr></thead>
            <tbody>
                @forelse ($templates as $tpl)
                    <tr>
                        <td><code>{{ $tpl->template_code }}</code></td>
                        <td><strong>{{ $tpl->title }}</strong></td>
                        <td>{{ $tpl->category?->name }} / {{ $tpl->vendor?->name ?? 'Direct' }}</td>
                        <td>&#8377;{{ number_format((float) $tpl->amount + (float) $tpl->tax_amount, 2) }}</td>
                        <td>{{ ucfirst($tpl->frequency) }}</td>
                        <td>{{ $tpl->next_due_date->format('M j, Y') }}</td>
                        <td>{{ $tpl->last_generated_date?->format('M j, Y') ?? 'Never' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color:#64748b;">No recurring expense templates yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
