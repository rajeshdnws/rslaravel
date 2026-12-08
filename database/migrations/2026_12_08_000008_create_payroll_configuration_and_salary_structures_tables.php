<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_configurations', function (Blueprint $table): void {
            $table->id();
            $table->string('company_state', 80)->default('Uttar Pradesh');
            $table->string('proration_basis', 30)->default('calendar_days');

            // EPF (Configurable via DB / Settings UI)
            $table->boolean('pf_enabled')->default(false);
            $table->decimal('pf_employee_rate', 6, 3)->default(0);
            $table->decimal('pf_employer_rate', 6, 3)->default(0);
            $table->decimal('pf_wage_ceiling', 12, 2)->default(0);
            $table->boolean('pf_cap_at_ceiling')->default(true);

            // ESI (Configurable via DB / Settings UI)
            $table->boolean('esi_enabled')->default(false);
            $table->decimal('esi_employee_rate', 6, 3)->default(0);
            $table->decimal('esi_employer_rate', 6, 3)->default(0);
            $table->decimal('esi_gross_ceiling', 12, 2)->default(0);

            // Professional Tax slabs [{min_gross, max_gross, tax_amount}]
            $table->boolean('pt_enabled')->default(false);
            $table->json('pt_slabs')->nullable();

            // Income Tax / TDS slabs [{min_annual, max_annual, rate_percent}]
            $table->boolean('tds_enabled')->default(false);
            $table->decimal('tds_standard_deduction', 12, 2)->default(0);
            $table->decimal('tds_cess_rate', 6, 3)->default(0);
            $table->json('tds_slabs')->nullable();

            // Labour Welfare Fund
            $table->boolean('lwf_enabled')->default(false);
            $table->decimal('lwf_employee_amount', 10, 2)->default(0);
            $table->decimal('lwf_employer_amount', 10, 2)->default(0);

            // Accounting GL handoff defaults
            $table->string('salary_expense_account_code', 40)->default('5100');
            $table->string('salary_expense_account_name', 140)->default('Salaries & Wages Expense');
            $table->string('salary_payable_account_code', 40)->default('2100');
            $table->string('salary_payable_account_name', 140)->default('Net Salary Payable');
            $table->string('statutory_payable_account_code', 40)->default('2200');
            $table->string('statutory_payable_account_name', 140)->default('Statutory Dues Payable (PF/ESI/PT/TDS)');
            $table->string('advance_asset_account_code', 40)->default('1300');
            $table->string('advance_asset_account_name', 140)->default('Employee Salary Advances');

            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('salary_structures', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedInteger('revision_number')->default(1);
            $table->string('structure_name', 120)->default('Standard Compensation');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true)->index();

            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('hra', 12, 2)->default(0);
            $table->decimal('conveyance_allowance', 12, 2)->default(0);
            $table->decimal('medical_allowance', 12, 2)->default(0);
            $table->decimal('special_allowance', 12, 2)->default(0);
            $table->json('custom_allowances')->nullable();
            $table->json('custom_deductions')->nullable();
            $table->decimal('gross_monthly_salary', 12, 2)->default(0);

            $table->boolean('pf_applicable')->default(true);
            $table->boolean('esi_applicable')->default(true);
            $table->boolean('pt_applicable')->default(true);
            $table->boolean('tds_applicable')->default(true);
            $table->decimal('tds_override_monthly', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'is_current']);
            $table->index(['employee_id', 'effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_structures');
        Schema::dropIfExists('payroll_configurations');
    }
};
