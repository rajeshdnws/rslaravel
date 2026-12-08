<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payslip {{ $item->payslip_number }} | RS Orange Tech</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; background: #f1f5f9; margin: 0; padding: 24px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 25px rgba(15,23,42,.08); }
        .top-bar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { background: #f97316; color: #fff; border: 0; padding: 9px 16px; border-radius: 7px; font-weight: 600; text-decoration: none; cursor: pointer; font-size: 13px; }
        .btn.sec { background: #1e293b; }
        .head { background: linear-gradient(135deg, #ea580c, #f97316); color: #fff; padding: 24px 28px; display: flex; justify-content: space-between; align-items: center; }
        .body { padding: 24px 28px; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 24px; font-size: 13px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin-bottom: 16px; }
        .strip { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; font-size: 12.5px; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #0f172a; color: #fff; padding: 10px 12px; text-align: left; }
        td { padding: 9px 12px; border-bottom: 1px solid #e2e8f0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .totals { background: #f1f5f9; font-weight: 700; }
        .net-box { margin-top: 18px; background: #ecfdf5; border: 1.5px solid #16a34a; border-radius: 8px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; }
        @media print { body { background: #fff; padding: 0; } .top-bar { display: none; } .sheet { border: 0; box-shadow: none; } }
    </style>
</head>
<body>
    <div class="top-bar">
        <a class="btn sec" href="{{ route('admin.payroll.payslip.download', $item) }}">Download PDF</a>
        <button class="btn" onclick="window.print()">Print Payslip</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div>
                <h1 style="margin:0; font-size:20px;">RS ORANGE TECH PVT LTD</h1>
                <p style="margin:4px 0 0; font-size:12px; opacity:.92;">C 120, Harsh Vihar, Chipyana Noida Extension, G.B. Nagar, UP - 201009</p>
            </div>
            <div style="text-align:right;">
                <div style="font-size:17px; font-weight:700;">SALARY PAYSLIP</div>
                <div style="font-size:13px;">{{ $item->periodLabel() }}</div>
            </div>
        </div>

        <div class="body">
            @php
                $emp = $item->employee;
                $acct = $emp?->bank_account_number;
                $masked = $acct ? str_repeat('*', max(0, strlen($acct) - 4)).substr($acct, -4) : 'N/A';
            @endphp

            <div class="meta">
                <div><strong>Payslip #:</strong> {{ $item->payslip_number }}</div>
                <div><strong>Batch Code:</strong> {{ $item->payrollRun?->run_code }}</div>
                <div><strong>Employee:</strong> {{ $emp?->fullName() }} ({{ $emp?->employee_code }})</div>
                <div><strong>Department:</strong> {{ $emp?->department?->name ?? 'N/A' }}</div>
                <div><strong>Designation:</strong> {{ $emp?->designation?->name ?? 'N/A' }}</div>
                <div><strong>PAN / UAN:</strong> {{ $emp?->pan_number ?: 'N/A' }} / {{ $emp?->uan_number ?: 'N/A' }}</div>
                <div><strong>Bank A/C:</strong> {{ $emp?->bank_name ?: 'N/A' }} ({{ $masked }})</div>
                <div><strong>Payment Status:</strong> {{ strtoupper($item->payment_status) }} {{ $item->payment_reference ? '('.$item->payment_reference.')' : '' }}</div>
            </div>

            <div class="strip">
                <span><strong>Calendar Days:</strong> {{ $item->calendar_days }}</span>
                <span><strong>Payable Days:</strong> {{ $item->payable_days }}</span>
                <span><strong>Present:</strong> {{ $item->present_days }}</span>
                <span><strong>Paid Leave:</strong> {{ $item->paid_leave_days }}</span>
                <span><strong>LOP Days:</strong> {{ $item->lop_days }}</span>
                <span><strong>Holidays / Offs:</strong> {{ (float) $item->holiday_days + (float) $item->weekly_off_days }}</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Earnings</th>
                        <th class="num">Amount (&#8377;)</th>
                        <th>Deductions</th>
                        <th class="num">Amount (&#8377;)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="num">{{ number_format((float) $item->basic_salary, 2) }}</td>
                        <td>Provident Fund (EPF)</td>
                        <td class="num">{{ number_format((float) $item->pf_employee, 2) }}</td>
                    </tr>
                    <tr>
                        <td>House Rent Allowance (HRA)</td>
                        <td class="num">{{ number_format((float) $item->hra, 2) }}</td>
                        <td>ESI Employee</td>
                        <td class="num">{{ number_format((float) $item->esi_employee, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Allowances (Conv / Med / Special)</td>
                        <td class="num">{{ number_format((float) $item->allowances_total, 2) }}</td>
                        <td>Professional Tax (PT)</td>
                        <td class="num">{{ number_format((float) $item->professional_tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Bonus</td>
                        <td class="num">{{ number_format((float) $item->bonus_amount, 2) }}</td>
                        <td>Income Tax (TDS)</td>
                        <td class="num">{{ number_format((float) $item->tds_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Performance Incentives</td>
                        <td class="num">{{ number_format((float) $item->incentive_amount, 2) }}</td>
                        <td>Advance Salary Recovery</td>
                        <td class="num">{{ number_format((float) $item->advance_deduction, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Other Earnings / Arrears</td>
                        <td class="num">{{ number_format((float) $item->other_earnings, 2) }}</td>
                        <td>LWF / Other Deductions</td>
                        <td class="num">{{ number_format((float) $item->lwf_employee + (float) $item->other_deductions, 2) }}</td>
                    </tr>
                    <tr class="totals">
                        <td>Gross Earnings</td>
                        <td class="num">&#8377;{{ number_format((float) $item->gross_earnings, 2) }}</td>
                        <td>Total Deductions</td>
                        <td class="num">&#8377;{{ number_format((float) $item->total_deductions, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="net-box">
                <div>
                    <div style="font-size:12px; color:#15803d; font-weight:700;">NET PAYABLE SALARY</div>
                    <div style="font-size:11.5px; color:#334155;">Employer PF: &#8377;{{ number_format((float) $item->pf_employer, 2) }} &middot; Employer ESI: &#8377;{{ number_format((float) $item->esi_employer, 2) }} &middot; LOP Adjustment: &#8377;{{ number_format((float) $item->lop_deduction, 2) }}</div>
                </div>
                <div style="font-size:22px; font-weight:800; color:#14532d;">&#8377;{{ number_format((float) $item->net_salary, 2) }}</div>
            </div>

            <p style="margin-top:16px; font-size:11.5px; color:#64748b;">This is a computer-generated salary statement from RS ORANGETECH ERP.</p>
        </div>
    </div>
</body>
</html>
