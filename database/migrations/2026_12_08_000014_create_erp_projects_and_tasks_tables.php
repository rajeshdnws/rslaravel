<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erp_projects', function (Blueprint $table): void {
            $table->id();
            $table->string('project_code', 30)->unique();
            $table->string('name', 180);
            $table->string('client_name', 160)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('project_manager_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('status', 25)->default('planning')->index(); // planning, active, on_hold, completed, cancelled
            $table->string('priority', 20)->default('medium')->index(); // low, medium, high, critical
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('budget_amount', 14, 2)->nullable();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('erp_project_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained('erp_projects')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('project_role', 60)->default('Member');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'employee_id'], 'erp_project_member_unique');
        });

        Schema::create('erp_tasks', function (Blueprint $table): void {
            $table->id();
            $table->string('task_code', 30)->unique();
            $table->foreignId('project_id')->constrained('erp_projects')->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 25)->default('todo')->index(); // todo, in_progress, review, completed, blocked
            $table->string('priority', 20)->default('medium')->index(); // low, medium, high, urgent
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('estimated_hours', 6, 1)->nullable();
            $table->decimal('actual_hours', 6, 1)->nullable();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamps();

            $table->index(['assigned_to', 'status']);
        });

        Schema::create('erp_task_comments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('task_id')->constrained('erp_tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_task_comments');
        Schema::dropIfExists('erp_tasks');
        Schema::dropIfExists('erp_project_members');
        Schema::dropIfExists('erp_projects');
    }
};
