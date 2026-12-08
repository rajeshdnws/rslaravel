<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_accounting_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('entry_number', 40)->unique();
            $table->string('source_type', 40)->default('payroll_run');
            $table->unsignedBigInteger('source_id');
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->date('posting_date');
            $table->string('description', 255);
            $table->decimal('total_debit', 14, 2)->default(0);
            $table->decimal('total_credit', 14, 2)->default(0);
            $table->string('status', 20)->default('posted')->index();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();

            $table->unique(['source_type', 'source_id'], 'payroll_acc_source_unique');
        });

        Schema::create('payroll_accounting_lines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('accounting_entry_id')
                ->constrained('payroll_accounting_entries')
                ->cascadeOnDelete();
            $table->string('account_code', 40);
            $table->string('account_name', 140);
            $table->string('entry_side', 10); // debit, credit
            $table->decimal('amount', 14, 2);
            $table->string('narration', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_runs', function (Blueprint $table): void {
            $table->id();
            $table->string('run_code', 30)->unique();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->date('pay_period_start');
            $table->date('pay_period_end');
            $table->string('status', 25)->default('draft')->index(); // draft, calculated, reviewed, approved, paid

            $table->unsignedInteger('employee_count')->default(0);
            $table->decimal('total_gross_earnings', 14, 2)->default(0);
            $table->decimal('total_deductions', 14, 2)->default(0);
            $table->decimal('total_statutory_employer', 14, 2)->default(0);
            $table->decimal('total_net_pay', 14, 2)->default(0);
            $table->text('notes')->nullable();

            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();

            $table->boolean('accounting_posted')->default(false);
            $table->foreignId('accounting_entry_id')
                ->nullable()
                ->constrained('payroll_accounting_entries')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['year', 'month', 'status']);
        });

        Schema::create('payroll_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('salary_structure_id')->nullable()->constrained('salary_structures')->nullOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->string('payslip_number', 40)->unique();

            // Attendance & leave metrics
            $table->decimal('calendar_days', 5, 1)->default(0);
            $table->decimal('payable_days', 5, 1)->default(0);
            $table->decimal('present_days', 5, 1)->default(0);
            $table->decimal('paid_leave_days', 5, 1)->default(0);
            $table->decimal('unpaid_leave_days', 5, 1)->default(0);
            $table->decimal('absent_days', 5, 1)->default(0);
            $table->decimal('half_days', 5, 1)->default(0);
            $table->decimal('holiday_days', 5, 1)->default(0);
            $table->decimal('weekly_off_days', 5, 1)->default(0);
            $table->decimal('lop_days', 5, 1)->default(0);

            // Earnings
            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('hra', 12, 2)->default(0);
            $table->decimal('allowances_total', 12, 2)->default(0);
            $table->decimal('bonus_amount', 12, 2)->default(0);
            $table->decimal('incentive_amount', 12, 2)->default(0);
            $table->decimal('other_earnings', 12, 2)->default(0);
            $table->decimal('lop_deduction', 12, 2)->default(0);
            $table->decimal('gross_earnings', 12, 2)->default(0);

            // Statutory & Deductions
            $table->decimal('pf_employee', 12, 2)->default(0);
            $table->decimal('pf_employer', 12, 2)->default(0);
            $table->decimal('esi_employee', 12, 2)->default(0);
            $table->decimal('esi_employer', 12, 2)->default(0);
            $table->decimal('professional_tax', 12, 2)->default(0);
            $table->decimal('tds_amount', 12, 2)->default(0);
            $table->decimal('lwf_employee', 12, 2)->default(0);
            $table->decimal('lwf_employer', 12, 2)->default(0);
            $table->decimal('advance_deduction', 12, 2)->default(0);
            $table->decimal('other_deductions', 12, 2)->default(0);
            $table->decimal('total_deductions', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);

            // Calculation trace & snapshots
            $table->json('salary_structure_snapshot');
            $table->json('attendance_summary');
            $table->json('calculation_trace');
            $table->json('statutory_breakdown');

            // Payment tracking (never auto-marked paid)
            $table->string('payment_status', 20)->default('unpaid')->index(); // unpaid, paid
            $table->string('payment_method', 30)->nullable();
            $table->string('payment_reference', 100)->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('payment_notes', 255)->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'year', 'month'], 'payroll_items_employee_period_unique');
        });

        Schema::create('salary_advance_repayments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('salary_advance_id')->constrained('salary_advances')->cascadeOnDelete();
            $table->foreignId('payroll_item_id')->constrained('payroll_items')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('pending'); // pending, committed
            $table->timestamp('committed_at')->nullable();
            $table->timestamps();

            $table->unique(['salary_advance_id', 'payroll_item_id'], 'adv_repay_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_advance_repayments');
        Schema::dropIfExists('payroll_items');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('payroll_accounting_lines');
        Schema::dropIfExists('payroll_accounting_entries');
    }
};
