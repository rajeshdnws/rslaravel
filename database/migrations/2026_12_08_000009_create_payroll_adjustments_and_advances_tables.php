<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_adjustments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->string('adjustment_type', 20); // earning, deduction
            $table->string('category', 30); // bonus, incentive, reimbursement, deduction, penalty
            $table->string('title', 160);
            $table->decimal('amount', 12, 2);
            $table->boolean('is_taxable')->default(true);
            $table->string('status', 20)->default('pending')->index(); // pending, applied, cancelled
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'year', 'month', 'status'], 'payroll_adj_emp_period_status_idx');
        });

        Schema::create('salary_advances', function (Blueprint $table): void {
            $table->id();
            $table->string('advance_number', 30)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->decimal('principal_amount', 12, 2);
            $table->decimal('monthly_installment', 12, 2);
            $table->decimal('recovered_amount', 12, 2)->default(0);
            $table->decimal('remaining_amount', 12, 2);
            $table->date('issued_date');
            $table->unsignedSmallInteger('recovery_start_year');
            $table->unsignedTinyInteger('recovery_start_month');
            $table->string('status', 20)->default('pending')->index(); // pending, approved, recovering, recovered, rejected, cancelled
            $table->text('reason');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_advances');
        Schema::dropIfExists('payroll_adjustments');
    }
};
