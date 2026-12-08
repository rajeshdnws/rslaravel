@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', ['heading' => 'My Payslips', 'title' => 'My Payslips'])

@section('content')
<p class="invoice-subtitle">View and download your approved monthly salary statements for {{ $employee->fullName() }} ({{ $employee->employee_code }})</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Salary Statements</h2>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Payslip #</th>
                    <th>Pay Period</th>
                    <th>Payable / LOP Days</th>
                    <th>Gross Earnings</th>
                    <th>Total Deductions</th>
                    <th>Net Salary</th>
                    <th>Payment Status</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><strong>{{ $item->payslip_number }}</strong></td>
                        <td>{{ $item->periodLabel() }}</td>
                        <td>{{ $item->payable_days }}d (LOP: {{ $item->lop_days }}d)</td>
                        <td>&#8377;{{ number_format((float) $item->gross_earnings, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $item->total_deductions, 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $item->net_salary, 2) }}</strong></td>
                        <td>
                            @if ($item->payment_status === 'paid')
                                <span class="status-pill status-pill--active">Paid</span>
                                @if ($item->payment_reference)
                                    <br><small style="color:#64748b;">Ref: {{ $item->payment_reference }}</small>
                                @endif
                            @else
                                <span class="status-pill status-pill--sent">Approved (Processing)</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route($isPortalRoute ? 'employee.payslips.download' : 'admin.payroll.payslip.download', $item) }}" class="admin-button" style="padding:5px 12px; font-size:12px;">PDF Payslip</a>
                                <a href="{{ route($isPortalRoute ? 'employee.payslips.download' : 'admin.payroll.payslip.download', ['item' => $item, 'format' => 'html']) }}" target="_blank" class="admin-button secondary" style="padding:5px 12px; font-size:12px;">Print</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:28px; color:#64748b;">No approved payslips available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $items->links() }}</div>
</section>
@endsection
