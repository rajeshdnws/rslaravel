@extends('admin.layout', ['heading' => 'Expense Categories', 'title' => 'Expense Categories'])

@section('content')
<p class="invoice-subtitle">Map operational expense categories to Chart of Accounts expense ledgers</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head"><h2>Add Expense Category</h2></div>
    <form method="POST" action="{{ route('admin.finance.categories.store') }}" class="invoice-form-grid">
        @csrf
        <label>
            Category Name
            <input type="text" name="name" required>
        </label>
        <label>
            Short Code
            <input type="text" name="code" placeholder="e.g. TRAVEL" required>
        </label>
        <label>
            Mapped GL Expense Account
            <select name="finance_account_id" required>
                @foreach ($expenseGlAccounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Description
            <input type="text" name="description">
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Save Category</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Name</th><th>GL Expense Account</th><th>Description</th></tr></thead>
            <tbody>
                @foreach ($categories as $cat)
                    <tr>
                        <td><code>{{ $cat->code }}</code></td>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td>{{ $cat->glAccount?->code }} — {{ $cat->glAccount?->name }}</td>
                        <td>{{ $cat->description ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
