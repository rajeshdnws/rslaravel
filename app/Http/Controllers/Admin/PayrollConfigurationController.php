<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll\PayrollConfiguration;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PayrollConfigurationController extends Controller
{
    public function edit(): View
    {
        return view('admin.payroll.settings', [
            'config' => PayrollConfiguration::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_state' => ['required', 'string', 'max:80'],
            'proration_basis' => ['required', Rule::in(array_keys(PayrollConfiguration::PRORATION_BASES))],
            'pf_enabled' => ['nullable', 'boolean'],
            'pf_employee_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'pf_employer_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'pf_wage_ceiling' => ['required', 'numeric', 'min:0'],
            'pf_cap_at_ceiling' => ['nullable', 'boolean'],
            'esi_enabled' => ['nullable', 'boolean'],
            'esi_employee_rate' => ['required', 'numeric', 'min:0', 'max:25'],
            'esi_employer_rate' => ['required', 'numeric', 'min:0', 'max:25'],
            'esi_gross_ceiling' => ['required', 'numeric', 'min:0'],
            'pt_enabled' => ['nullable', 'boolean'],
            'pt_slabs_json' => ['nullable', 'string'],
            'tds_enabled' => ['nullable', 'boolean'],
            'tds_standard_deduction' => ['required', 'numeric', 'min:0'],
            'tds_cess_rate' => ['required', 'numeric', 'min:0', 'max:25'],
            'tds_slabs_json' => ['nullable', 'string'],
            'lwf_enabled' => ['nullable', 'boolean'],
            'lwf_employee_amount' => ['required', 'numeric', 'min:0'],
            'lwf_employer_amount' => ['required', 'numeric', 'min:0'],
            'salary_expense_account_code' => ['required', 'string', 'max:40'],
            'salary_expense_account_name' => ['required', 'string', 'max:140'],
            'salary_payable_account_code' => ['required', 'string', 'max:40'],
            'salary_payable_account_name' => ['required', 'string', 'max:140'],
            'statutory_payable_account_code' => ['required', 'string', 'max:40'],
            'statutory_payable_account_name' => ['required', 'string', 'max:140'],
            'advance_asset_account_code' => ['required', 'string', 'max:40'],
            'advance_asset_account_name' => ['required', 'string', 'max:140'],
        ]);

        $config = PayrollConfiguration::current();

        $ptSlabs = $config->pt_slabs ?? [];
        if (! empty($validated['pt_slabs_json'])) {
            $decoded = json_decode($validated['pt_slabs_json'], true);
            if (! is_array($decoded)) {
                return back()->withErrors(['pt_slabs_json' => 'Invalid JSON format for Professional Tax slabs.'])->withInput();
            }
            $ptSlabs = $decoded;
        }

        $tdsSlabs = $config->tds_slabs ?? [];
        if (! empty($validated['tds_slabs_json'])) {
            $decodedTds = json_decode($validated['tds_slabs_json'], true);
            if (! is_array($decodedTds)) {
                return back()->withErrors(['tds_slabs_json' => 'Invalid JSON format for TDS slabs.'])->withInput();
            }
            $tdsSlabs = $decodedTds;
        }

        $config->update([
            'company_state' => $validated['company_state'],
            'proration_basis' => $validated['proration_basis'],
            'pf_enabled' => $request->boolean('pf_enabled'),
            'pf_employee_rate' => $validated['pf_employee_rate'],
            'pf_employer_rate' => $validated['pf_employer_rate'],
            'pf_wage_ceiling' => $validated['pf_wage_ceiling'],
            'pf_cap_at_ceiling' => $request->boolean('pf_cap_at_ceiling'),
            'esi_enabled' => $request->boolean('esi_enabled'),
            'esi_employee_rate' => $validated['esi_employee_rate'],
            'esi_employer_rate' => $validated['esi_employer_rate'],
            'esi_gross_ceiling' => $validated['esi_gross_ceiling'],
            'pt_enabled' => $request->boolean('pt_enabled'),
            'pt_slabs' => $ptSlabs,
            'tds_enabled' => $request->boolean('tds_enabled'),
            'tds_standard_deduction' => $validated['tds_standard_deduction'],
            'tds_cess_rate' => $validated['tds_cess_rate'],
            'tds_slabs' => $tdsSlabs,
            'lwf_enabled' => $request->boolean('lwf_enabled'),
            'lwf_employee_amount' => $validated['lwf_employee_amount'],
            'lwf_employer_amount' => $validated['lwf_employer_amount'],
            'salary_expense_account_code' => $validated['salary_expense_account_code'],
            'salary_expense_account_name' => $validated['salary_expense_account_name'],
            'salary_payable_account_code' => $validated['salary_payable_account_code'],
            'salary_payable_account_name' => $validated['salary_payable_account_name'],
            'statutory_payable_account_code' => $validated['statutory_payable_account_code'],
            'statutory_payable_account_name' => $validated['statutory_payable_account_name'],
            'advance_asset_account_code' => $validated['advance_asset_account_code'],
            'advance_asset_account_name' => $validated['advance_asset_account_name'],
            'updated_by' => $request->user()->id,
        ]);

        AuditLogger::log('payroll_configuration_updated', $config, 'Updated statutory Indian payroll rates and accounting codes');

        return redirect()
            ->route('admin.payroll.settings')
            ->with('status', 'Indian statutory payroll configuration updated.');
    }
}
