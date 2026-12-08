@extends('admin.layout', ['heading' => 'Income & Customer Receipts', 'title' => 'Income Management'])

@section('content')
<p class="invoice-subtitle">Record direct customer income, sync invoice payments, and post approved payroll accounting batches to the General Ledger</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

@if ($pendingInvoicePayments->isNotEmpty() || $pendingPayrollEntries->isNotEmpty())
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Pending ERP Ledger Integrations (Reference-Tracked)</h2>
    </div>
    <div class="invoice-doc-grid">
        @if ($pendingInvoicePayments->isNotEmpty())
        <div>
            <h3 class="invoice-section-title">Unsynced Invoice Payments</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Invoice</th><th>Customer</th><th>Amount</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach ($pendingInvoicePayments as $pay)
                            <tr>
                                <td><strong>{{ $pay->invoice?->invoice_number }}</strong><br><small>{{ $pay->payment_date->format('M j, Y') }}</small></td>
                                <td>{{ $pay->invoice?->customer_name }}</td>
                                <td>&#8377;{{ number_format((float) $pay->amount, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.finance.incomes.sync-payment', $pay) }}">
                                        @csrf
                                        <button type="submit" class="admin-button" style="padding:4px 10px; font-size:11px; min-height:28px;">Post Receipt</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        @if ($pendingPayrollEntries->isNotEmpty())
        <div>
            <h3 class="invoice-section-title">Unsynced Approved Payroll Batches</h3>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Batch Entry #</th><th>Description</th><th>Total</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach ($pendingPayrollEntries as $pEntry)
                            <tr>
                                <td><strong>{{ $pEntry->entry_number }}</strong></td>
                                <td>{{ $pEntry->description }}</td>
                                <td>&#8377;{{ number_format((float) $pEntry->total_debit, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.finance.incomes.sync-payroll', $pEntry) }}">
                                        @csrf
                                        <button type="submit" class="admin-button" style="padding:4px 10px; font-size:11px; min-height:28px;">Post to Finance GL</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</section>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Record New Customer Income / Receipt</h2>
    </div>
    <form method="POST" action="{{ route('admin.finance.incomes.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Income Date
            <input type="date" name="income_date" value="{{ old('income_date', now()->toDateString()) }}" required>
        </label>
        <label>
            Customer Name
            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
        </label>
        <label>
            Customer Email
            <input type="email" name="customer_email" value="{{ old('customer_email') }}">
        </label>
        <label>
            Revenue Account
            <select name="revenue_account_id" required>
                @foreach ($revenueAccounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Deposit Bank / Cash Account (Optional if receivable)
            <select name="deposit_account_id">
                <option value="">Pending (Book as Accounts Receivable)</option>
                @foreach ($depositAccounts as $dAcc)
                    <option value="{{ $dAcc->id }}">{{ ucfirst($dAcc->account_kind) }}: {{ $dAcc->account_name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Subtotal (&#8377;)
            <input type="number" step="0.01" min="0.01" name="subtotal" value="{{ old('subtotal') }}" required>
        </label>
        <label>
            GST / Tax Amount (&#8377;)
            <input type="number" step="0.01" min="0" name="tax_amount" value="{{ old('tax_amount', 0) }}">
        </label>
        <label>
            TDS Deducted by Customer (&#8377;)
            <input type="number" step="0.01" min="0" name="tds_deducted" value="{{ old('tds_deducted', 0) }}">
        </label>
        <label>
            Received Amount (Leave blank if full)
            <input type="number" step="0.01" min="0" name="received_amount" value="{{ old('received_amount') }}">
        </label>
        <label>
            Payment Method
            <input type="text" name="payment_method" value="{{ old('payment_method', 'Bank Transfer') }}">
        </label>
        <label>
            Reference / UTR
            <input type="text" name="reference_number" value="{{ old('reference_number') }}">
        </label>
        <label>
            Description
            <input type="text" name="description" value="{{ old('description') }}" required>
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Record &amp; Post Income</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Customer Income Ledger</h2>
        <form method="GET" action="{{ route('admin.finance.incomes') }}" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search customer / #" style="width:180px; min-height:38px;">
            <select name="status" style="width:auto; min-height:38px;">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Finance\FinanceIncome::STATUSES as $k => $lbl)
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
                    <th>Income #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Invoice Ref</th>
                    <th>Account</th>
                    <th>Total</th>
                    <th>Received</th>
                    <th>GL Entry</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($incomes as $inc)
                    <tr>
                        <td><strong>{{ $inc->income_number }}</strong></td>
                        <td>{{ $inc->income_date->format('M j, Y') }}</td>
                        <td>{{ $inc->customer_name }}<br><small style="color:#64748b;">{{ $inc->description }}</small></td>
                        <td>{{ $inc->invoice?->invoice_number ?: ($inc->reference_number ?: '-') }}</td>
                        <td>{{ $inc->depositAccount?->account_name ?? 'Accounts Receivable' }}</td>
                        <td>&#8377;{{ number_format((float) $inc->total_amount, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $inc->received_amount, 2) }}</strong></td>
                        <td><code>{{ $inc->journalEntry?->entry_number }}</code></td>
                        <td><span class="status-pill {{ $inc->payment_status === 'received' ? 'status-pill--active' : 'status-pill--probation' }}">{{ ucfirst($inc->payment_status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center; padding:24px; color:#64748b;">No customer income records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $incomes->links() }}</div>
</section>
@endsection
