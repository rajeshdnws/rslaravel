@extends('admin.layout', ['heading' => "Payroll Batch {$run->run_code}", 'title' => "Payroll {$run->run_code}"])

@section('content')
<p class="invoice-subtitle">Period: {{ $run->periodLabel() }} ({{ $run->pay_period_start->format('M j') }} – {{ $run->pay_period_end->format('M j, Y') }}) &middot; Status: <strong>{{ $run->statusLabel() }}</strong></p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

@php
    $authUser = auth()->user();
    $stages = ['draft', 'calculated', 'reviewed', 'approved', 'paid'];
    $currentStageIdx = array_search($run->status, $stages, true);
@endphp

{{-- Workflow Stepper --}}
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:space-between;">
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            @foreach ($stages as $idx => $stage)
                @php
                    $done = $currentStageIdx !== false && $idx <= $currentStageIdx;
                @endphp
                <span class="status-pill {{ $done ? 'status-pill--active' : 'status-pill--draft' }}">
                    {{ $idx + 1 }}. {{ \App\Models\Payroll\PayrollRun::STATUSES[$stage] }}
                </span>
                @if ($idx < count($stages) - 1)
                    <span style="color:#94a3b8;">&rarr;</span>
                @endif
            @endforeach
        </div>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @if (in_array($run->status, ['draft', 'calculated'], true) && $authUser->hasPermission('payroll.process'))
                <form method="POST" action="{{ route('admin.payroll.calculate', $run) }}">
                    @csrf
                    <button type="submit" class="admin-button">{{ $run->status === 'draft' ? 'Calculate Salaries' : 'Recalculate Batch' }}</button>
                </form>
            @endif

            @if ($run->status === 'calculated' && $authUser->hasPermission('payroll.process'))
                <form method="POST" action="{{ route('admin.payroll.review', $run) }}" style="display:flex; gap:6px;">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="review_notes" placeholder="Review note" style="width:170px; min-height:38px;">
                    <button type="submit" class="admin-button" style="background:#0f172a;">Mark Reviewed</button>
                </form>
            @endif

            @if ($run->status === 'reviewed' && $authUser->hasPermission('payroll.approve'))
                <form method="POST" action="{{ route('admin.payroll.approve', $run) }}" style="display:flex; gap:6px;">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="approval_notes" placeholder="Approval remark" style="width:170px; min-height:38px;">
                    <button type="submit" class="admin-button" style="background:#15803d;">Approve Payroll</button>
                </form>
            @endif

            @if (in_array($run->status, ['approved', 'paid'], true) && ! $run->accounting_posted && $authUser->hasPermission('payroll.post_accounting'))
                <form method="POST" action="{{ route('admin.payroll.post-accounting', $run) }}">
                    @csrf
                    <button type="submit" class="admin-button secondary">Post to Accounting</button>
                </form>
            @endif

            <a href="{{ route('admin.payroll.index') }}" class="admin-button secondary">Back to Runs</a>
        </div>
    </div>
</section>

{{-- Summary KPIs --}}
<section class="report-kpi-grid" style="margin-bottom:20px;">
    <article class="report-kpi-card">
        <div class="report-kpi-label">Employees Included</div>
        <div class="report-kpi-value">{{ $run->employee_count }}</div>
        <div class="report-kpi-sub">Batch {{ $run->run_code }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Gross Earnings</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $run->total_gross_earnings, 2) }}</div>
        <div class="report-kpi-sub">Employer Statutory: &#8377;{{ number_format((float) $run->total_statutory_employer, 2) }}</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Total Deductions</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $run->total_deductions, 2) }}</div>
        <div class="report-kpi-sub">PF, ESI, PT, TDS, Advance &amp; Other</div>
    </article>
    <article class="report-kpi-card">
        <div class="report-kpi-label">Net Salary Payable</div>
        <div class="report-kpi-value">&#8377;{{ number_format((float) $run->total_net_pay, 2) }}</div>
        <div class="report-kpi-sub">
            @if ($run->accounting_posted && $run->accountingEntry)
                Accounting Posted: {{ $run->accountingEntry->entry_number }}
            @else
                Accounting Not Posted
            @endif
        </div>
    </article>
</section>

@if ($run->status === 'approved' && $authUser->hasPermission('payroll.pay'))
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Batch Disbursement (Manual Confirmation Required)</h2>
    </div>
    <form method="POST" action="{{ route('admin.payroll.pay-all', $run) }}" class="invoice-form-grid">
        @csrf
        <label>
            Payment Method
            <select name="payment_method" required>
                @foreach (\App\Models\Payroll\PayrollItem::PAYMENT_METHODS as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Bank Batch / UTR Reference
            <input type="text" name="payment_reference" placeholder="e.g. NEFT-BATCH-{{ $run->run_code }}">
        </label>
        <label>
            Payment Date
            <input type="date" name="paid_at" value="{{ now()->toDateString() }}">
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button" style="background:#15803d;">Record Payment for All Unpaid Items</button>
        </div>
    </form>
</section>
@endif

{{-- Payroll Items Table --}}
<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Employee Salary Breakdown &amp; Traceability</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Days (Pay/Cal/LOP)</th>
                    <th>Earned Basic + HRA + Allow</th>
                    <th>Bonus / Inc</th>
                    <th>LOP Ded.</th>
                    <th>Gross</th>
                    <th>Statutory (PF/ESI/PT/TDS)</th>
                    <th>Adv / Other Ded</th>
                    <th>Net Salary</th>
                    <th>Payment</th>
                    <th>Payslip &amp; Trace</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($run->items as $item)
                    @php
                        $statutoryTotal = (float) $item->pf_employee + (float) $item->esi_employee + (float) $item->professional_tax + (float) $item->tds_amount + (float) $item->lwf_employee;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $item->employee?->fullName() }}</strong><br>
                            <small style="color:#64748b;">{{ $item->employee?->employee_code }} &middot; {{ $item->employee?->department?->name }}</small>
                        </td>
                        <td>
                            <strong>{{ $item->payable_days }}</strong> / {{ $item->calendar_days }}<br>
                            <small style="color:{{ (float) $item->lop_days > 0 ? '#dc2626' : '#64748b' }};">
                                LOP: {{ $item->lop_days }}d (Pd Lv: {{ $item->paid_leave_days }}d)
                            </small>
                        </td>
                        <td>
                            &#8377;{{ number_format((float) $item->basic_salary, 2) }}<br>
                            <small style="color:#64748b;">HRA: &#8377;{{ number_format((float) $item->hra, 2) }} | Allw: &#8377;{{ number_format((float) $item->allowances_total, 2) }}</small>
                        </td>
                        <td>&#8377;{{ number_format((float) $item->bonus_amount + (float) $item->incentive_amount + (float) $item->other_earnings, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $item->lop_deduction, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $item->gross_earnings, 2) }}</strong></td>
                        <td>
                            &#8377;{{ number_format($statutoryTotal, 2) }}<br>
                            <small style="color:#64748b;">
                                PF:{{ number_format((float) $item->pf_employee, 0) }}
                                ESI:{{ number_format((float) $item->esi_employee, 0) }}
                                PT:{{ number_format((float) $item->professional_tax, 0) }}
                                TDS:{{ number_format((float) $item->tds_amount, 0) }}
                            </small>
                        </td>
                        <td>&#8377;{{ number_format((float) $item->advance_deduction + (float) $item->other_deductions, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $item->net_salary, 2) }}</strong></td>
                        <td>
                            @if ($item->payment_status === 'paid')
                                <span class="status-pill status-pill--active">Paid</span><br>
                                <small style="color:#64748b;">{{ $item->payment_reference ?: $item->payment_method }}</small>
                            @else
                                <span class="status-pill status-pill--draft">Unpaid</span>
                                @if (in_array($run->status, ['approved', 'paid'], true) && $authUser->hasPermission('payroll.pay'))
                                    <form method="POST" action="{{ route('admin.payroll.items.pay', $item) }}" style="margin-top:6px; display:flex; flex-direction:column; gap:4px;">
                                        @csrf
                                        <input type="hidden" name="payment_method" value="bank_transfer">
                                        <input type="text" name="payment_reference" placeholder="UTR / Ref" style="width:110px; min-height:28px; padding:3px 6px; font-size:11px;">
                                        <button type="submit" class="admin-button" style="padding:4px 8px; font-size:11px; min-height:26px;">Mark Paid</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                <a href="{{ route('admin.payroll.payslip.download', $item) }}" class="admin-button secondary" style="padding:4px 8px; font-size:11px; min-height:28px;">PDF Payslip</a>
                                <a href="{{ route('admin.payroll.payslip.download', ['item' => $item, 'format' => 'html']) }}" target="_blank" class="admin-button secondary" style="padding:4px 8px; font-size:11px; min-height:28px;">Print View</a>
                                <details>
                                    <summary style="cursor:pointer; font-size:11px; color:#ea580c;">Trace</summary>
                                    <pre style="font-size:10px; max-width:260px; white-space:pre-wrap; background:#f8fafc; padding:6px; border-radius:6px;">{{ json_encode($item->calculation_trace, JSON_PRETTY_PRINT) }}</pre>
                                </details>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align:center; padding:24px; color:#64748b;">No calculated employee rows yet. Click "Calculate Salaries" above.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@if ($run->accountingEntry)
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Posted Accounting Journal ({{ $run->accountingEntry->entry_number }})</h2>
    </div>
    <p style="font-size:13px; color:#475569; margin-bottom:12px;">
        Posting Date: {{ $run->accountingEntry->posting_date->format('M j, Y') }} &middot;
        Status: <strong>{{ strtoupper($run->accountingEntry->status) }}</strong> &middot;
        Balanced Total: <strong>&#8377;{{ number_format((float) $run->accountingEntry->total_debit, 2) }}</strong>
    </p>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Account Code</th>
                    <th>Account Name</th>
                    <th>Narration</th>
                    <th>Debit (&#8377;)</th>
                    <th>Credit (&#8377;)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($run->accountingEntry->lines as $line)
                    <tr>
                        <td><code>{{ $line->account_code }}</code></td>
                        <td>{{ $line->account_name }}</td>
                        <td>{{ $line->narration }}</td>
                        <td>{{ $line->entry_side === 'debit' ? '₹'.number_format((float) $line->amount, 2) : '-' }}</td>
                        <td>{{ $line->entry_side === 'credit' ? '₹'.number_format((float) $line->amount, 2) : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endif
@endsection
