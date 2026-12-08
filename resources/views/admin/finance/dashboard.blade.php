@extends('admin.layout', ['heading' => 'Finance & Accounts Dashboard', 'title' => 'Finance Dashboard'])

@section('content')
<p class="invoice-subtitle">Double-entry financial overview for {{ $metrics['period_label'] }} &mdash; Revenue, Expenses, Balances, Receivables &amp; Payables</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

@php
    $series = $metrics['monthly_series'];
    $maxBar = 100.0;
    foreach ($series as $pt) {
        $maxBar = max($maxBar, (float) $pt['revenue'], (float) $pt['expense']);
    }
    $svgW = 660;
    $svgH = 210;
    $topPad = 16;
    $botPad = 32;
    $plotH = $svgH - $topPad - $botPad;
    $leftPad = 56;
    $slotW = ($svgW - $leftPad - 20) / max(1, count($series));
@endphp

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head" style="margin-bottom:10px;">
        <h2>Period Snapshot ({{ $metrics['period_label'] }})</h2>
        <form method="GET" action="{{ route('admin.finance.dashboard') }}" style="display:flex; gap:8px; align-items:center;">
            <input type="number" name="year" value="{{ $metrics['year'] }}" min="2020" max="2099" style="width:95px; min-height:36px;">
            <select name="month" style="width:auto; min-height:36px;">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($metrics['month'] === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                @endfor
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:36px;">Load</button>
        </form>
    </div>

    @if (($unsyncedInvoicesCount ?? 0) > 0 || $unsyncedInvoicePaymentsCount > 0 || $unsyncedPayrollCount > 0)
        <div class="admin-notice" style="margin-bottom:0; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                Integration Pending:
                @if (($unsyncedInvoicesCount ?? 0) > 0)
                    <strong>{{ $unsyncedInvoicesCount }}</strong> invoice(s) &middot;
                @endif
                @if ($unsyncedInvoicePaymentsCount > 0)
                    <strong>{{ $unsyncedInvoicePaymentsCount }}</strong> invoice payment(s) &middot;
                @endif
                @if ($unsyncedPayrollCount > 0)
                    <strong>{{ $unsyncedPayrollCount }}</strong> approved payroll batch(es)
                @endif
                ready to sync on <a href="{{ route('admin.finance.incomes') }}" style="text-decoration:underline; font-weight:700;">Income &amp; Ledger Sync</a>.
            </div>
            @if (($unsyncedInvoicesCount ?? 0) > 0 && auth()->user()?->hasPermission('finance.income'))
                <form method="POST" action="{{ route('admin.finance.incomes.sync-all-invoices') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="admin-button" style="padding:5px 12px; font-size:12px; min-height:32px;">Sync Invoices to Ledger</button>
                </form>
            @endif
        </div>
    @endif
</section>

{{-- Primary Financial KPIs --}}
<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Monthly Revenue</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['monthly_revenue'], 2) }}</div>
        <div class="report-kpi-sub">{{ $metrics['period_label'] }} GL Credits</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Monthly Expenses</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['monthly_expenses'], 2) }}</div>
        <div class="report-kpi-sub">Operating + Payroll Expenses</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Net Profit / (Loss)</div>
        <div class="report-kpi-value" style="color:{{ $metrics['net_profit'] >= 0 ? '#15803d' : '#dc2626' }};">
            &#8377;{{ number_format($metrics['net_profit'], 2) }}
        </div>
        <div class="report-kpi-sub">Revenue minus Expenses</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Bank &amp; Cash Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['bank_balance'] + $metrics['cash_balance'], 2) }}</div>
        <div class="report-kpi-sub">Bank: &#8377;{{ number_format($metrics['bank_balance'], 2) }} &middot; Cash: &#8377;{{ number_format($metrics['cash_balance'], 2) }}</div>
    </article>
</section>

<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Cash Account Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['cash_balance'], 2) }}</div>
        <div class="report-kpi-sub">Petty &amp; cash in hand</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Bank Accounts Balance</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['bank_balance'], 2) }}</div>
        <div class="report-kpi-sub">All active bank accounts</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Outstanding Invoices</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['outstanding_invoices_total'], 2) }}</div>
        <div class="report-kpi-sub">{{ $metrics['outstanding_invoices_count'] }} open invoice(s)</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Pending Payments (Payables)</div>
        <div class="report-kpi-value">&#8377;{{ number_format($metrics['pending_payments_total'], 2) }}</div>
        <div class="report-kpi-sub">{{ $metrics['pending_payments_count'] }} unpaid/partial vendor bill(s)</div>
    </article>
</section>

{{-- Revenue vs Expense Chart + Expense Breakdown --}}
<div class="invoice-doc-grid" style="margin-bottom:20px;">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>6-Month Revenue vs. Expense Chart</h2>
        </div>
        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width:100%; height:auto; display:block;" role="img" aria-label="Revenue vs Expense Chart">
            @for ($grid = 0; $grid <= 4; $grid++)
                @php
                    $gy = $topPad + ($plotH * $grid / 4);
                    $gVal = $maxBar * (1 - $grid / 4);
                @endphp
                <line x1="{{ $leftPad }}" y1="{{ $gy }}" x2="{{ $svgW - 12 }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-width="1" />
                <text x="6" y="{{ $gy + 4 }}" font-size="10" fill="#64748b">&#8377;{{ $gVal >= 1000 ? round($gVal / 1000, 1).'k' : round($gVal) }}</text>
            @endfor

            @foreach ($series as $idx => $pt)
                @php
                    $x0 = $leftPad + ($idx * $slotW) + 14;
                    $revH = ($pt['revenue'] / $maxBar) * $plotH;
                    $expH = ($pt['expense'] / $maxBar) * $plotH;
                    $revY = $topPad + $plotH - $revH;
                    $expY = $topPad + $plotH - $expH;
                @endphp
                <rect x="{{ $x0 }}" y="{{ $revY }}" width="22" height="{{ max(2, $revH) }}" rx="4" fill="#16a34a" />
                <rect x="{{ $x0 + 26 }}" y="{{ $expY }}" width="22" height="{{ max(2, $expH) }}" rx="4" fill="#ea580c" />
                <text x="{{ $x0 + 24 }}" y="{{ $svgH - 10 }}" text-anchor="middle" font-size="10.5" fill="#334155">{{ $pt['label'] }}</text>
            @endforeach
        </svg>
        <div style="display:flex; gap:16px; margin-top:8px; font-size:12px;">
            <span><strong style="color:#16a34a;">&#9632;</strong> Revenue</span>
            <span><strong style="color:#ea580c;">&#9632;</strong> Expenses</span>
        </div>
    </section>

    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Monthly Expense Breakdown</h2>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Account</th>
                        <th>Amount</th>
                        <th>Share</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($metrics['expense_breakdown'] as $row)
                        @php
                            $pct = $metrics['monthly_expenses'] > 0 ? round(($row['amount'] / $metrics['monthly_expenses']) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td><code>{{ $row['code'] }}</code> {{ $row['name'] }}</td>
                            <td><strong>&#8377;{{ number_format($row['amount'], 2) }}</strong></td>
                            <td>{{ $pct }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; color:#64748b; padding:18px;">No posted expenses in {{ $metrics['period_label'] }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="invoice-doc-grid">
    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Outstanding Invoices</h2>
            <a href="{{ route('admin.invoices') }}" class="admin-button secondary" style="padding:5px 10px; font-size:12px;">View Invoices</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Due Date</th>
                        <th>Balance Due</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($outstandingInvoices as $inv)
                        <tr>
                            <td><strong>{{ $inv->invoice_number }}</strong></td>
                            <td>{{ $inv->customer_name }}</td>
                            <td>{{ $inv->due_date?->format('M j, Y') ?? '-' }}</td>
                            <td><strong>&#8377;{{ number_format((float) $inv->balance_due, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; color:#64748b;">No outstanding invoices.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel invoice-panel">
        <div class="invoice-panel-head">
            <h2>Pending Vendor Bills</h2>
            <a href="{{ route('admin.finance.expenses') }}" class="admin-button secondary" style="padding:5px 10px; font-size:12px;">Manage Bills</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Bill #</th>
                        <th>Vendor</th>
                        <th>Due Date</th>
                        <th>Due Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingExpenses as $exp)
                        <tr>
                            <td><strong>{{ $exp->expense_number }}</strong></td>
                            <td>{{ $exp->vendor?->name ?? 'Direct Vendor' }}</td>
                            <td>{{ $exp->due_date?->format('M j, Y') ?? '-' }}</td>
                            <td><strong>&#8377;{{ number_format($exp->balanceDue(), 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; color:#64748b;">No unpaid vendor bills.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<section class="panel invoice-panel" style="margin-top:20px;">
    <div class="invoice-panel-head">
        <div>
            <h2>Paid Invoices</h2>
            <p class="invoice-subtitle" style="margin:2px 0 0;">
                {{ $paidInvoicesCount }} paid invoice(s) &middot; Total: &#8377;{{ number_format((float) $paidInvoicesTotal, 2) }}
            </p>
        </div>
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            @if (($unsyncedInvoicesCount ?? 0) > 0 && auth()->user()?->hasPermission('finance.income'))
                <form method="POST" action="{{ route('admin.finance.incomes.sync-all-invoices') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="admin-button" style="padding:5px 10px; font-size:12px; min-height:32px;">Sync All ({{ $unsyncedInvoicesCount }})</button>
                </form>
            @endif
            <a href="{{ route('admin.invoices', ['status' => \App\Models\Invoice::STATUS_PAID]) }}" class="admin-button secondary" style="padding:5px 10px; font-size:12px;">All Paid Invoices</a>
        </div>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Invoice Date</th>
                    <th>Paid Date</th>
                    <th>Total Amount</th>
                    <th>Paid Amount</th>
                    <th>Ledger Sync</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($paidInvoices as $inv)
                    @php
                        $isUnsynced = in_array($inv->id, $unsyncedInvoiceIds ?? [], true);
                    @endphp
                    <tr>
                        <td>
                            <a class="invoice-number-link" href="{{ route('admin.invoices.show', $inv) }}">
                                <strong>{{ $inv->invoice_number }}</strong>
                            </a>
                        </td>
                        <td>{{ $inv->customer_name }}</td>
                        <td>{{ $inv->invoice_date?->format('M j, Y') ?? '-' }}</td>
                        <td>{{ ($inv->paid_at ?? $inv->invoice_date)?->format('M j, Y') ?? '-' }}</td>
                        <td><strong>{{ $inv->currency ?? 'INR' }} {{ number_format((float) $inv->total_amount, 2) }}</strong></td>
                        <td>{{ $inv->currency ?? 'INR' }} {{ number_format((float) $inv->paid_amount, 2) }}</td>
                        <td>
                            @if (! $isUnsynced)
                                <x-admin.badge variant="PAID">Synced</x-admin.badge>
                            @elseif (auth()->user()?->hasPermission('finance.income'))
                                <form method="POST" action="{{ route('admin.finance.incomes.sync-invoice', $inv) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="admin-button secondary" style="padding:4px 10px; font-size:11px; min-height:28px;">Sync to Ledger</button>
                                </form>
                            @else
                                <x-admin.badge variant="OVERDUE">Pending Sync</x-admin.badge>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:#64748b;">No paid invoices recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
