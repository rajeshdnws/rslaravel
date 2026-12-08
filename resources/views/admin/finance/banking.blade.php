@extends('admin.layout', ['heading' => 'Bank & Cash Accounts', 'title' => 'Banking & Cash'])

@section('content')
<p class="invoice-subtitle">Manage bank accounts, petty cash drawers, live GL balances, and contra transfers</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<div class="invoice-doc-grid" style="margin-bottom:20px;">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head"><h2>Add Bank or Cash Account</h2></div>
        <form method="POST" action="{{ route('admin.finance.banking.accounts.store') }}" class="invoice-form-grid">
            @csrf
            <label>Account Type
                <select name="account_kind" required>
                    @foreach (\App\Models\Finance\BankCashAccount::KINDS as $k => $lbl)
                        <option value="{{ $k }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>Account Name <input type="text" name="account_name" required></label>
            <label>Bank Name <input type="text" name="bank_name" placeholder="Optional for cash"></label>
            <label>Account Number <input type="text" name="account_number"></label>
            <label>IFSC Code <input type="text" name="ifsc_code"></label>
            <label>Opening Balance (&#8377;) <input type="number" step="0.01" min="0" name="opening_balance" value="0" required></label>
            <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Create Account</button></div>
        </form>
    </section>

    <section class="panel invoice-panel">
        <div class="invoice-panel-head"><h2>Bank / Cash Contra Transfer</h2></div>
        <form method="POST" action="{{ route('admin.finance.banking.transfer') }}" class="invoice-form-grid">
            @csrf
            <label>From Account
                <select name="from_account_id" required>
                    @foreach ($accounts as $a) <option value="{{ $a->id }}">{{ $a->account_name }} (&#8377;{{ number_format((float) $a->current_balance, 2) }})</option> @endforeach
                </select>
            </label>
            <label>To Account
                <select name="to_account_id" required>
                    @foreach ($accounts as $a) <option value="{{ $a->id }}">{{ $a->account_name }}</option> @endforeach
                </select>
            </label>
            <label>Amount (&#8377;) <input type="number" step="0.01" min="0.01" name="amount" required></label>
            <label>Date <input type="date" name="transfer_date" value="{{ now()->toDateString() }}" required></label>
            <label>Reference <input type="text" name="reference_number" placeholder="UTR / Voucher #"></label>
            <label>Description <input type="text" name="description" placeholder="Cash withdrawal / Deposit"></label>
            <div style="display:flex; align-items:end;"><button type="submit" class="admin-button" style="background:#0f172a;">Post Transfer</button></div>
        </form>
    </section>
</div>

<section class="panel invoice-panel">
    <div class="invoice-panel-head"><h2>Active Bank &amp; Cash Ledgers</h2></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Kind</th><th>Account Name</th><th>Bank / A/C Details</th><th>GL Code</th><th>Opening</th><th>Current Ledger Balance</th></tr></thead>
            <tbody>
                @foreach ($accounts as $acct)
                    <tr>
                        <td><span class="status-pill {{ $acct->account_kind === 'bank' ? 'status-pill--sent' : 'status-pill--active' }}">{{ ucfirst($acct->account_kind) }}</span></td>
                        <td><strong>{{ $acct->account_name }}</strong></td>
                        <td>{{ $acct->bank_name ?: '-' }} {{ $acct->account_number ? '· '.$acct->account_number : '' }} {{ $acct->ifsc_code ? '('.$acct->ifsc_code.')' : '' }}</td>
                        <td><code>{{ $acct->glAccount?->code }}</code></td>
                        <td>&#8377;{{ number_format((float) $acct->opening_balance, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $acct->current_balance, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
