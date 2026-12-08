@extends('admin.layout', ['heading' => 'Salary Structures', 'title' => 'Salary Structures'])

@section('content')
<p class="invoice-subtitle">Define compensation structures with Basic, HRA, Allowances, and Fixed Deductions while preserving historical revisions</p>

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
        <h2>Create / Revise Employee Salary Structure</h2>
    </div>

    <form method="POST" action="{{ route('admin.payroll.structures.store') }}" class="invoice-form-sections">
        @csrf
        <div class="invoice-form-grid">
            <label>
                Employee
                <select name="employee_id" required>
                    <option value="">Select Employee</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}" @selected((int) old('employee_id', $selectedEmployeeId) === $emp->id)>
                            {{ $emp->employee_code }} — {{ $emp->fullName() }} ({{ $emp->department?->name ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Structure Name
                <input type="text" name="structure_name" value="{{ old('structure_name', 'Standard Monthly CTC') }}" required>
            </label>
            <label>
                Effective From
                <input type="date" name="effective_from" value="{{ old('effective_from', now()->startOfMonth()->toDateString()) }}" required>
            </label>
            <label>
                Basic Salary (&#8377;)
                <input type="number" step="0.01" min="0" name="basic_salary" value="{{ old('basic_salary', 25000) }}" required>
            </label>
            <label>
                HRA (&#8377;)
                <input type="number" step="0.01" min="0" name="hra" value="{{ old('hra', 10000) }}" required>
            </label>
            <label>
                Conveyance Allowance (&#8377;)
                <input type="number" step="0.01" min="0" name="conveyance_allowance" value="{{ old('conveyance_allowance', 1600) }}">
            </label>
            <label>
                Medical Allowance (&#8377;)
                <input type="number" step="0.01" min="0" name="medical_allowance" value="{{ old('medical_allowance', 1250) }}">
            </label>
            <label>
                Special Allowance (&#8377;)
                <input type="number" step="0.01" min="0" name="special_allowance" value="{{ old('special_allowance', 2150) }}">
            </label>
            <label>
                Monthly TDS Override (Optional &#8377;)
                <input type="number" step="0.01" min="0" name="tds_override_monthly" value="{{ old('tds_override_monthly') }}" placeholder="Auto-compute if blank">
            </label>
        </div>

        <div class="invoice-section-card" style="margin-top:16px;">
            <h3 class="invoice-section-title">Custom Allowances &amp; Fixed Deductions</h3>
            <div class="invoice-form-grid">
                <label>
                    Custom Allowance Label
                    <input type="text" name="custom_allowance_names[]" placeholder="e.g. Internet / Shift Allowance">
                </label>
                <label>
                    Custom Allowance Amount (&#8377;)
                    <input type="number" step="0.01" min="0" name="custom_allowance_amounts[]" placeholder="0.00">
                </label>
                <label>
                    Fixed Deduction Label
                    <input type="text" name="custom_deduction_names[]" placeholder="e.g. Meal Coupon / Club Fee">
                </label>
                <label>
                    Fixed Deduction Amount (&#8377;)
                    <input type="number" step="0.01" min="0" name="custom_deduction_amounts[]" placeholder="0.00">
                </label>
            </div>
        </div>

        <div style="display:flex; gap:18px; flex-wrap:wrap; margin:14px 0;">
            <label class="perm-check-item">
                <input type="checkbox" name="pf_applicable" value="1" checked>
                <span>EPF Applicable</span>
            </label>
            <label class="perm-check-item">
                <input type="checkbox" name="esi_applicable" value="1" checked>
                <span>ESI Applicable</span>
            </label>
            <label class="perm-check-item">
                <input type="checkbox" name="pt_applicable" value="1" checked>
                <span>Professional Tax Applicable</span>
            </label>
            <label class="perm-check-item">
                <input type="checkbox" name="tds_applicable" value="1" checked>
                <span>TDS Applicable</span>
            </label>
        </div>

        <label>
            Revision Notes
            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Annual appraisal / joining compensation">
        </label>

        <div style="margin-top:14px;">
            <button type="submit" class="admin-button">Save Salary Revision</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Salary Structure Revision History</h2>
        <form method="GET" action="{{ route('admin.payroll.structures') }}" style="display:flex; gap:8px;">
            <select name="employee_id" style="width:auto; min-height:38px;">
                <option value="">All Employees</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" @selected((int) $selectedEmployeeId === $emp->id)>{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-button secondary" style="min-height:38px;">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Rev</th>
                    <th>Effective Window</th>
                    <th>Basic</th>
                    <th>HRA</th>
                    <th>Allowances</th>
                    <th>Fixed Ded.</th>
                    <th>Gross Monthly</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($structures as $st)
                    <tr>
                        <td>
                            <strong>{{ $st->employee?->fullName() }}</strong><br>
                            <small style="color:#64748b;">{{ $st->structure_name }}</small>
                        </td>
                        <td>#{{ $st->revision_number }}</td>
                        <td>
                            {{ $st->effective_from->format('M j, Y') }}
                            &ndash;
                            {{ $st->effective_to ? $st->effective_to->format('M j, Y') : 'Present' }}
                        </td>
                        <td>&#8377;{{ number_format((float) $st->basic_salary, 2) }}</td>
                        <td>&#8377;{{ number_format((float) $st->hra, 2) }}</td>
                        <td>&#8377;{{ number_format($st->totalAllowances(), 2) }}</td>
                        <td>&#8377;{{ number_format($st->totalCustomDeductions(), 2) }}</td>
                        <td><strong>&#8377;{{ number_format((float) $st->gross_monthly_salary, 2) }}</strong></td>
                        <td>
                            @if ($st->is_current)
                                <span class="status-pill status-pill--active">Current</span>
                            @else
                                <span class="status-pill status-pill--draft">Historical</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:24px; color:#64748b;">No salary structures defined yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $structures->links() }}</div>
</section>
@endsection
