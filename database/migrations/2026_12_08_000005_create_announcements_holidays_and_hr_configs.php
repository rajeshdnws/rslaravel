<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->text('content');
            $table->string('priority', 20)->default('normal')->index(); // normal, important, urgent
            $table->foreignId('target_department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->date('publish_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 140);
            $table->date('holiday_date')->index();
            $table->string('holiday_type', 30)->default('public'); // public, optional, company
            $table->boolean('is_recurring')->default(false);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['holiday_date', 'name']);
        });

        Schema::create('hr_configurations', function (Blueprint $table): void {
            $table->id();
            $table->string('work_start_time', 10)->default('09:30');
            $table->string('work_end_time', 10)->default('18:30');
            $table->unsignedInteger('grace_minutes')->default(15);
            $table->decimal('half_day_hours', 4, 2)->default(4.50);
            $table->decimal('full_day_hours', 4, 2)->default(8.00);
            $table->json('weekly_off_days')->nullable();
            $table->boolean('allow_wfh')->default(true);
            $table->boolean('require_manager_approval_for_leave')->default(true);
            $table->boolean('require_hr_approval_for_leave')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_configurations');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('announcements');
    }
};
