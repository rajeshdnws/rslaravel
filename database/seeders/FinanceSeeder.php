<?php

namespace Database\Seeders;

use App\Models\Finance\BankCashAccount;
use App\Models\Finance\ExpenseCategory;
use App\Models\Finance\FinanceAccount;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['code' => FinanceAccount::CODE_CASH, 'name' => 'Cash in Hand', 'account_type' => 'asset', 'sub_type' => 'cash', 'is_system' => true, 'description' => 'Petty cash & physical cash drawer'],
            ['code' => FinanceAccount::CODE_BANK_PRIMARY, 'name' => 'Kotak Mahindra Primary Bank', 'account_type' => 'asset', 'sub_type' => 'bank', 'is_system' => true, 'description' => 'Primary corporate operating bank account'],
            ['code' => FinanceAccount::CODE_AR, 'name' => 'Accounts Receivable', 'account_type' => 'asset', 'sub_type' => 'receivable', 'is_system' => true, 'description' => 'Customer trade receivables & billed dues'],
            ['code' => FinanceAccount::CODE_ADVANCE_ASSET, 'name' => 'Employee Salary Advances', 'account_type' => 'asset', 'sub_type' => 'advance_asset', 'is_system' => true, 'description' => 'Recoverable employee advances'],
            ['code' => FinanceAccount::CODE_GST_INPUT, 'name' => 'GST Input Tax Credit', 'account_type' => 'asset', 'sub_type' => 'tax_asset', 'is_system' => true, 'description' => 'Input tax credit on vendor bills'],
            ['code' => FinanceAccount::CODE_TDS_RECEIVABLE, 'name' => 'TDS Receivable', 'account_type' => 'asset', 'sub_type' => 'tax_asset', 'is_system' => true, 'description' => 'Tax deducted at source by customers'],

            ['code' => FinanceAccount::CODE_AP, 'name' => 'Accounts Payable', 'account_type' => 'liability', 'sub_type' => 'payable', 'is_system' => true, 'description' => 'Unpaid vendor bills & supplier dues'],
            ['code' => FinanceAccount::CODE_SALARY_PAYABLE, 'name' => 'Net Salary Payable', 'account_type' => 'liability', 'sub_type' => 'payroll', 'is_system' => true, 'description' => 'Approved payroll net payable liability'],
            ['code' => FinanceAccount::CODE_STATUTORY_PAYABLE, 'name' => 'Statutory Dues Payable (PF/ESI/PT/TDS)', 'account_type' => 'liability', 'sub_type' => 'tax', 'is_system' => true, 'description' => 'PF, ESI, PT, and payroll TDS payable'],
            ['code' => FinanceAccount::CODE_GST_OUTPUT, 'name' => 'GST Output Tax Payable', 'account_type' => 'liability', 'sub_type' => 'tax', 'is_system' => true, 'description' => 'CGST/SGST/IGST collected on sales'],

            ['code' => FinanceAccount::CODE_EQUITY, 'name' => 'Owner Capital & Retained Earnings', 'account_type' => 'equity', 'sub_type' => 'equity', 'is_system' => true, 'description' => 'Shareholder capital and accumulated equity'],

            ['code' => FinanceAccount::CODE_SERVICE_REVENUE, 'name' => 'IT & Software Services Revenue', 'account_type' => 'revenue', 'sub_type' => 'operating_revenue', 'is_system' => true, 'description' => 'Primary software, web, app & consulting revenue'],
            ['code' => FinanceAccount::CODE_OTHER_INCOME, 'name' => 'Other Operating Income', 'account_type' => 'revenue', 'sub_type' => 'other_income', 'is_system' => true, 'description' => 'Interest, support retainers & miscellaneous income'],

            ['code' => FinanceAccount::CODE_OPERATING_EXPENSE, 'name' => 'General Operating Expenses', 'account_type' => 'expense', 'sub_type' => 'operating_expense', 'is_system' => true, 'description' => 'General office & administrative expenses'],
            ['code' => FinanceAccount::CODE_SALARY_EXPENSE, 'name' => 'Salaries & Wages Expense', 'account_type' => 'expense', 'sub_type' => 'payroll_expense', 'is_system' => true, 'description' => 'Gross employee salaries and employer statutory contributions'],
            ['code' => '5200', 'name' => 'Cloud Hosting & SaaS Infrastructure', 'account_type' => 'expense', 'sub_type' => 'operating_expense', 'is_system' => false, 'description' => 'Servers, domains, cloud APIs & software licenses'],
            ['code' => '5300', 'name' => 'Office Rent & Utilities', 'account_type' => 'expense', 'sub_type' => 'operating_expense', 'is_system' => false, 'description' => 'Office lease, electricity, internet & maintenance'],
            ['code' => '5400', 'name' => 'Marketing & Client Acquisition', 'account_type' => 'expense', 'sub_type' => 'operating_expense', 'is_system' => false, 'description' => 'Advertising, events, and promotional spend'],
            ['code' => '5500', 'name' => 'Professional & Legal Fees', 'account_type' => 'expense', 'sub_type' => 'operating_expense', 'is_system' => false, 'description' => 'CA, audit, legal, and compliance retainers'],
        ];

        $accountMap = [];
        foreach ($accounts as $item) {
            $acc = FinanceAccount::firstOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'account_type' => $item['account_type'],
                    'sub_type' => $item['sub_type'],
                    'normal_balance' => FinanceAccount::normalBalanceForType($item['account_type']),
                    'opening_balance' => 0,
                    'is_system' => $item['is_system'],
                    'is_active' => true,
                    'description' => $item['description'],
                ]
            );
            $accountMap[$acc->code] = $acc;
        }

        // Seed default Primary Bank Account and Cash Account
        BankCashAccount::firstOrCreate(
            ['finance_account_id' => $accountMap[FinanceAccount::CODE_BANK_PRIMARY]->id],
            [
                'account_kind' => 'bank',
                'account_name' => 'RS Orange Tech Corporate Current A/C',
                'bank_name' => 'Kotak Mahindra Bank',
                'account_number' => '8050761933',
                'ifsc_code' => 'KKBK0005295',
                'branch_name' => 'Ghaziabad',
                'upi_id' => 'rs.limited87@kotak',
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_default' => true,
                'is_active' => true,
            ]
        );

        BankCashAccount::firstOrCreate(
            ['finance_account_id' => $accountMap[FinanceAccount::CODE_CASH]->id],
            [
                'account_kind' => 'cash',
                'account_name' => 'Main Office Petty Cash',
                'opening_balance' => 0,
                'current_balance' => 0,
                'is_default' => true,
                'is_active' => true,
            ]
        );

        // Seed Expense Categories linked to expense GL accounts
        $categories = [
            ['code' => 'OPS', 'name' => 'Office & Admin Expenses', 'account_code' => FinanceAccount::CODE_OPERATING_EXPENSE, 'description' => 'Stationery, office supplies & general expenses'],
            ['code' => 'CLOUD', 'name' => 'Cloud & Software Subscriptions', 'account_code' => '5200', 'description' => 'AWS, VPS, domains, SaaS tools & APIs'],
            ['code' => 'RENT', 'name' => 'Rent & Utilities', 'account_code' => '5300', 'description' => 'Office rent, electricity, internet & broadband'],
            ['code' => 'MKT', 'name' => 'Marketing & Ads', 'account_code' => '5400', 'description' => 'Digital ads, campaigns & outreach'],
            ['code' => 'PROF', 'name' => 'Legal & Professional Fees', 'account_code' => '5500', 'description' => 'CA compliance, legal & consulting charges'],
            ['code' => 'PAY', 'name' => 'Salaries & Payroll Cost', 'account_code' => FinanceAccount::CODE_SALARY_EXPENSE, 'description' => 'Employee salaries & employer statutory costs'],
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::firstOrCreate(
                ['code' => $cat['code']],
                [
                    'name' => $cat['name'],
                    'finance_account_id' => $accountMap[$cat['account_code']]->id,
                    'description' => $cat['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
