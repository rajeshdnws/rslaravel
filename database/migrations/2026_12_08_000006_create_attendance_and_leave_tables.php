<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('attendance_date')->index();
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->string('work_mode', 20)->default('office'); // office, wfh
            $table->string('status', 30)->default('present')->index(); // present, late, half_day, absent, on_leave, holiday, weekly_off
            $table->unsignedInteger('worked_minutes')->default(0);
            $table->unsignedInteger('late_minutes')->default(0);
            $table->boolean('is_late')->default(false);
            $table->string('check_in_ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['employee_id', 'attendance_date']);
        });

        Schema::create('attendance_corrections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('attendance_record_id')->nullable()->constrained('attendance_records')->nullOnDelete();
            $table->date('attendance_date')->index();
            $table->timestamp('requested_check_in_at')->nullable();
            $table->timestamp('requested_check_out_at')->nullable();
            $table->string('requested_work_mode', 20)->default('office');
            $table->string('requested_status', 30)->default('present');
            $table->text('reason');
            $table->string('status', 20)->default('pending')->index(); // pending, approved, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80);
            $table->string('code', 20)->unique();
            $table->decimal('annual_quota', 5, 1)->default(12.0);
            $table->boolean('is_paid')->default(true);
            $table->boolean('requires_approval')->default(true);
            $table->boolean('allow_half_day')->default(true);
            $table->unsignedInteger('max_consecutive_days')->nullable();
            $table->boolean('carry_forward')->default(false);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('leave_balances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->cascadeOnDelete();
            $table->unsignedSmallInteger('year')->index();
            $table->decimal('allocated_days', 5, 1)->default(0.0);
            $table->decimal('carried_forward_days', 5, 1)->default(0.0);
            $table->decimal('used_days', 5, 1)->default(0.0);
            $table->decimal('pending_days', 5, 1)->default(0.0);
            $table->timestamps();

            $table->unique(['employee_id', 'leave_type_id', 'year']);
        });

        Schema::create('leave_applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->cascadeOnDelete();
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->boolean('is_half_day')->default(false);
            $table->string('half_day_session', 20)->nullable(); // first_half, second_half
            $table->decimal('total_days', 5, 1);
            $table->text('reason');
            $table->string('status', 30)->default('pending_manager')->index(); // pending_manager, pending_hr, approved, rejected, cancelled
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('manager_status', 20)->default('pending'); // pending, approved, rejected, skipped
            $table->text('manager_remarks')->nullable();
            $table->timestamp('manager_decided_at')->nullable();
            $table->foreignId('hr_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('hr_status', 20)->default('pending'); // pending, approved, rejected, skipped
            $table->text('hr_remarks')->nullable();
            $table->timestamp('hr_decided_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_applications');
        Schema::dropIfExists('leave_balances');
        Schema::dropIfExists('leave_types');
        Schema::dropIfExists('attendance_corrections');
        Schema::dropIfExists('attendance_records');
    }
};
