<?php

namespace Database\Seeders;

use App\Models\Payroll\PayrollConfiguration;
use Illuminate\Database\Seeder;

class PayrollConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        if (PayrollConfiguration::query()->exists()) {
            return;
        }

        PayrollConfiguration::create([
            'company_state' => 'Uttar Pradesh',
            'proration_basis' => 'calendar_days',
            'pf_enabled' => true,
            'pf_employee_rate' => 12.000,
            'pf_employer_rate' => 12.000,
            'pf_wage_ceiling' => 15000.00,
            'pf_cap_at_ceiling' => true,
            'esi_enabled' => true,
            'esi_employee_rate' => 0.750,
            'esi_employer_rate' => 3.250,
            'esi_gross_ceiling' => 21000.00,
            'pt_enabled' => true,
            'pt_slabs' => [
                ['min_gross' => 0, 'max_gross' => 15000, 'tax_amount' => 0],
                ['min_gross' => 15000.01, 'max_gross' => 25000, 'tax_amount' => 150],
                ['min_gross' => 25000.01, 'max_gross' => null, 'tax_amount' => 200],
            ],
            'tds_enabled' => true,
            'tds_standard_deduction' => 75000.00,
            'tds_cess_rate' => 4.000,
            'tds_slabs' => [
                ['min_annual' => 0, 'max_annual' => 300000, 'rate_percent' => 0],
                ['min_annual' => 300000, 'max_annual' => 700000, 'rate_percent' => 5],
                ['min_annual' => 700000, 'max_annual' => 1000000, 'rate_percent' => 10],
                ['min_annual' => 1000000, 'max_annual' => 1200000, 'rate_percent' => 15],
                ['min_annual' => 1200000, 'max_annual' => 1500000, 'rate_percent' => 20],
                ['min_annual' => 1500000, 'max_annual' => null, 'rate_percent' => 30],
            ],
            'lwf_enabled' => false,
            'lwf_employee_amount' => 0,
            'lwf_employer_amount' => 0,
            'salary_expense_account_code' => '5100',
            'salary_expense_account_name' => 'Salaries & Wages Expense',
            'salary_payable_account_code' => '2100',
            'salary_payable_account_name' => 'Net Salary Payable',
            'statutory_payable_account_code' => '2200',
            'statutory_payable_account_name' => 'Statutory Dues Payable (PF/ESI/PT/TDS)',
            'advance_asset_account_code' => '1300',
            'advance_asset_account_name' => 'Employee Salary Advances',
        ]);
    }
}
