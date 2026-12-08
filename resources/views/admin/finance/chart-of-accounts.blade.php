@extends('admin.layout', ['heading' => 'Chart of Accounts', 'title' => 'Chart of Accounts'])

@section('content')
<p class="invoice-subtitle">Double-entry General Ledger account hierarchy across Assets, Liabilities, Equity, Revenue, and Expenses</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Add GL Account</h2></div>
    <form method="POST" action="{{ route('admin.finance.coa.store') }}" class="invoice-form-grid">
        @csrf
        <label>Account Code <input type="text" name="code" placeholder="e.g. 5600" required></label>
        <label>Account Name <input type="text" name="name" required></label>
        <label>Type
            <select name="account_type" required>
                @foreach (\App\Models\Finance\FinanceAccount::TYPES as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Sub Type
            <select name="sub_type">
                <option value="">General</option>
                @foreach (\App\Models\Finance\FinanceAccount::SUB_TYPES as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                @endforeach
            </select>
        </label>
        <label>Opening Balance (&#8377;) <input type="number" step="0.01" name="opening_balance" value="0"></label>
        <label>Description <input type="text" name="description"></label>
        <div style="display:flex; align-items:end;"><button type="submit" class="admin-button">Create GL Account</button></div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Account Name</th><th>Type</th><th>Normal Bal.</th><th>Opening</th><th>Current Balance</th><th>Ledger</th></tr></thead>
            <tbody>
                @foreach ($accounts as $acc)
                    <tr>
                        <td><code>{{ $acc->code }}</code></td>
                        <td><strong>{{ $acc->name }}</strong></td>
                        <td>{{ ucfirst($acc->account_type) }}</td>
                        <td>{{ ucfirst($acc->normal_balance) }}</td>
                        <td>&#8377;{{ number_format((float) $acc->opening_balance, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $acc->computed_balance, 2) }}</strong></td>
                        <td><a href="{{ route('admin.finance.gl', ['account_id' => $acc->id]) }}" class="admin-button secondary" style="padding:4px 10px; font-size:11px;">View GL</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
