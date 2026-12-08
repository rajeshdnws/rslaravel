@extends('admin.layout', ['heading' => 'Statutory Indian Payroll Rules', 'title' => 'Payroll Settings'])

@section('content')
<p class="invoice-subtitle">Configure EPF, ESI, state Professional Tax slabs, TDS income tax slabs, LWF, and accounting GL accounts (no hardcoded rates)</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel">
    <form method="POST" action="{{ route('admin.payroll.settings.update') }}" class="invoice-form-sections">
        @csrf
        @method('PUT')

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">General &amp; Proration Settings</h3>
            <div class="invoice-form-grid">
                <label>
                    Company State (PT / LWF Jurisdiction)
                    <input type="text" name="company_state" value="{{ old('company_state', $config->company_state) }}" required>
                </label>
                <label>
                    Monthly Proration Basis
                    <select name="proration_basis" required>
                        @foreach (\App\Models\Payroll\PayrollConfiguration::PRORATION_BASES as $key => $label)
                            <option value="{{ $key }}" @selected(old('proration_basis', $config->proration_basis) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">EPF (Employee Provident Fund) &amp; ESI</h3>
            <div class="invoice-form-grid">
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="pf_enabled" value="1" @checked(old('pf_enabled', $config->pf_enabled)) style="width:18px; min-height:18px;">
                    <span>Enable EPF Statutory Deduction</span>
                </label>
                <label>
                    EPF Employee Rate (%)
                    <input type="number" step="0.001" min="0" max="50" name="pf_employee_rate" value="{{ old('pf_employee_rate', $config->pf_employee_rate) }}" required>
                </label>
                <label>
                    EPF Employer Rate (%)
                    <input type="number" step="0.001" min="0" max="50" name="pf_employer_rate" value="{{ old('pf_employer_rate', $config->pf_employer_rate) }}" required>
                </label>
                <label>
                    EPF Statutory Wage Ceiling (&#8377;)
                    <input type="number" step="0.01" min="0" name="pf_wage_ceiling" value="{{ old('pf_wage_ceiling', $config->pf_wage_ceiling) }}" required>
                </label>
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="pf_cap_at_ceiling" value="1" @checked(old('pf_cap_at_ceiling', $config->pf_cap_at_ceiling)) style="width:18px; min-height:18px;">
                    <span>Cap PF Basic Wage at Ceiling</span>
                </label>
            </div>

            <div class="invoice-form-grid" style="margin-top:14px;">
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="esi_enabled" value="1" @checked(old('esi_enabled', $config->esi_enabled)) style="width:18px; min-height:18px;">
                    <span>Enable ESI Deduction</span>
                </label>
                <label>
                    ESI Employee Rate (%)
                    <input type="number" step="0.001" min="0" max="25" name="esi_employee_rate" value="{{ old('esi_employee_rate', $config->esi_employee_rate) }}" required>
                </label>
                <label>
                    ESI Employer Rate (%)
                    <input type="number" step="0.001" min="0" max="25" name="esi_employer_rate" value="{{ old('esi_employer_rate', $config->esi_employer_rate) }}" required>
                </label>
                <label>
                    ESI Gross Eligibility Ceiling (&#8377;)
                    <input type="number" step="0.01" min="0" name="esi_gross_ceiling" value="{{ old('esi_gross_ceiling', $config->esi_gross_ceiling) }}" required>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Professional Tax (PT), TDS &amp; LWF</h3>
            <div class="invoice-form-grid">
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="pt_enabled" value="1" @checked(old('pt_enabled', $config->pt_enabled)) style="width:18px; min-height:18px;">
                    <span>Enable Professional Tax (PT)</span>
                </label>
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="tds_enabled" value="1" @checked(old('tds_enabled', $config->tds_enabled)) style="width:18px; min-height:18px;">
                    <span>Enable TDS / Income Tax</span>
                </label>
                <label>
                    TDS Standard Deduction (Annual &#8377;)
                    <input type="number" step="0.01" min="0" name="tds_standard_deduction" value="{{ old('tds_standard_deduction', $config->tds_standard_deduction) }}" required>
                </label>
                <label>
                    Health &amp; Education Cess (%)
                    <input type="number" step="0.001" min="0" max="25" name="tds_cess_rate" value="{{ old('tds_cess_rate', $config->tds_cess_rate) }}" required>
                </label>
                <label style="display:flex; align-items:center; gap:8px; flex-direction:row;">
                    <input type="checkbox" name="lwf_enabled" value="1" @checked(old('lwf_enabled', $config->lwf_enabled)) style="width:18px; min-height:18px;">
                    <span>Enable LWF</span>
                </label>
                <label>
                    LWF Employee (&#8377;)
                    <input type="number" step="0.01" min="0" name="lwf_employee_amount" value="{{ old('lwf_employee_amount', $config->lwf_employee_amount) }}" required>
                </label>
                <label>
                    LWF Employer (&#8377;)
                    <input type="number" step="0.01" min="0" name="lwf_employer_amount" value="{{ old('lwf_employer_amount', $config->lwf_employer_amount) }}" required>
                </label>
            </div>

            <div class="invoice-form-grid" style="margin-top:14px;">
                <label>
                    Professional Tax Slabs (JSON)
                    <textarea name="pt_slabs_json" rows="6" style="font-family:monospace; font-size:12px;">{{ old('pt_slabs_json', json_encode($config->pt_slabs ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                </label>
                <label>
                    TDS Income Tax Slabs (JSON)
                    <textarea name="tds_slabs_json" rows="6" style="font-family:monospace; font-size:12px;">{{ old('tds_slabs_json', json_encode($config->tds_slabs ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Accounting Integration GL Account Mapping</h3>
            <div class="invoice-form-grid">
                <label>
                    Salary Expense Account Code
                    <input type="text" name="salary_expense_account_code" value="{{ old('salary_expense_account_code', $config->salary_expense_account_code) }}" required>
                </label>
                <label>
                    Salary Expense Account Name
                    <input type="text" name="salary_expense_account_name" value="{{ old('salary_expense_account_name', $config->salary_expense_account_name) }}" required>
                </label>
                <label>
                    Net Salary Payable Code
                    <input type="text" name="salary_payable_account_code" value="{{ old('salary_payable_account_code', $config->salary_payable_account_code) }}" required>
                </label>
                <label>
                    Net Salary Payable Name
                    <input type="text" name="salary_payable_account_name" value="{{ old('salary_payable_account_name', $config->salary_payable_account_name) }}" required>
                </label>
                <label>
                    Statutory Dues Payable Code
                    <input type="text" name="statutory_payable_account_code" value="{{ old('statutory_payable_account_code', $config->statutory_payable_account_code) }}" required>
                </label>
                <label>
                    Statutory Dues Payable Name
                    <input type="text" name="statutory_payable_account_name" value="{{ old('statutory_payable_account_name', $config->statutory_payable_account_name) }}" required>
                </label>
                <label>
                    Advance Asset Account Code
                    <input type="text" name="advance_asset_account_code" value="{{ old('advance_asset_account_code', $config->advance_asset_account_code) }}" required>
                </label>
                <label>
                    Advance Asset Account Name
                    <input type="text" name="advance_asset_account_name" value="{{ old('advance_asset_account_name', $config->advance_asset_account_name) }}" required>
                </label>
            </div>
        </div>

        <div style="margin-top:16px;">
            <button type="submit" class="admin-button">Save Statutory &amp; Accounting Rules</button>
        </div>
    </form>
</section>
@endsection
