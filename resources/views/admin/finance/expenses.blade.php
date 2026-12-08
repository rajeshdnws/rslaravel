@extends('admin.layout', ['heading' => 'Expenses & Vendor Bills', 'title' => 'Expense Management'])

@section('content')
<p class="invoice-subtitle">Record direct expenses and vendor bills with automatic double-entry GL posting and payable settlement tracking</p>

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
    <div class="invoice-panel-head">
        <h2>Record New Expense / Vendor Bill</h2>
    </div>
    <form method="POST" action="{{ route('admin.finance.expenses.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Expense Date
            <input type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" required>
        </label>
        <label>
            Category
            <select name="expense_category_id" required>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                @endforeach
            </select>
        </label>
        <label>
            Vendor
            <select name="vendor_id">
                <option value="">Direct / Non-Vendor Expense</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->vendor_code }})</option>
                @endforeach
            </select>
        </label>
        <label>
            Payment Account (Leave blank for Unpaid AP)
            <select name="payment_account_id">
                <option value="">Unpaid (Record as Accounts Payable)</option>
                @foreach ($paymentAccounts as $pAcc)
                    <option value="{{ $pAcc->id }}">{{ ucfirst($pAcc->account_kind) }}: {{ $pAcc->account_name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Amount (Excl. Tax &#8377;)
            <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required>
        </label>
        <label>
            Input GST / Tax (&#8377;)
            <input type="number" step="0.01" min="0" name="tax_amount" value="{{ old('tax_amount', 0) }}">
        </label>
        <label>
            Paid Now (Blank if full or 0)
            <input type="number" step="0.01" min="0" name="paid_amount" value="{{ old('paid_amount') }}">
        </label>
        <label>
            Due Date
            <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(15)->toDateString()) }}">
        </label>
        <label>
            Reference #
            <input type="text" name="reference_number" value="{{ old('reference_number') }}">
        </label>
        <label>
            Description
            <input type="text" name="description" value="{{ old('description') }}" required>
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Record &amp; Post Expense</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Expense Register</h2>
        <form method="GET" action="{{ route('admin.finance.expenses') }}" style="display:flex; gap:8px;">
            <select name="category_id" style="width:auto; min-height:38px;">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" style="width:auto; min-height:38px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Finance\FinanceExpense::STATUSES as $k => $lbl)
                    <option value="{{ $k }}" @selected($activeStatus === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Bill #</th>
                    <th>Date</th>
                    <th>Vendor / Description</th>
                    <th>Category</th>
                    <th>Total</th>
                    <th>Paid / Due</th>
                    <th>GL Entry</th>
                    <th>Status &amp; Settle</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expenses as $exp)
                    <tr>
                        <td><strong>{{ $exp->expense_number }}</strong></td>
                        <td>{{ $exp->expense_date->format('M j, Y') }}</td>
                        <td>{{ $exp->vendor?->name ?? 'Direct' }}<br><small style="color:#64748b;">{{ $exp->description }}</small></td>
                        <td>{{ $exp->category?->name }}</td>
                        <td><strong>&#8377;{{ number_format((float) $exp->total_amount, 2) }}</strong></td>
                        <td>
                            &#8377;{{ number_format((float) $exp->paid_amount, 2) }}<br>
                            <small style="color:#dc2626;">Due: &#8377;{{ number_format($exp->balanceDue(), 2) }}</small>
                        </td>
                        <td><code>{{ $exp->journalEntry?->entry_number }}</code></td>
                        <td>
                            <span class="status-pill {{ $exp->payment_status === 'paid' ? 'status-pill--active' : 'status-pill--probation' }}">{{ ucfirst($exp->payment_status) }}</span>
                            @if ($exp->balanceDue() > 0 && $paymentAccounts->isNotEmpty())
                                <form method="POST" action="{{ route('admin.finance.expenses.settle', $exp) }}" style="margin-top:6px; display:flex; gap:4px; flex-wrap:wrap;">
                                    @csrf
                                    <select name="payment_account_id" style="width:120px; min-height:28px; font-size:11px; padding:2px 4px;">
                                        @foreach ($paymentAccounts as $pAcc)
                                            <option value="{{ $pAcc->id }}">{{ $pAcc->account_name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="amount" value="{{ $exp->balanceDue() }}">
                                    <input type="hidden" name="payment_date" value="{{ now()->toDateString() }}">
                                    <button type="submit" class="admin-button" style="padding:3px 8px; font-size:11px; min-height:28px;">Pay Due</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; padding:24px; color:#64748b;">No expenses recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $expenses->links() }}</div>
</section>
@endsection
