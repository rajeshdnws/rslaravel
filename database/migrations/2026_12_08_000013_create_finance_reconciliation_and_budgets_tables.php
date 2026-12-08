<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_reconciliations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bank_cash_account_id')->constrained('bank_cash_accounts')->cascadeOnDelete();
            $table->string('reconciliation_number', 40)->unique();
            $table->date('statement_start_date');
            $table->date('statement_end_date');
            $table->decimal('statement_closing_balance', 14, 2);
            $table->decimal('book_balance', 14, 2)->default(0);
            $table->decimal('reconciled_balance', 14, 2)->default(0);
            $table->decimal('difference_amount', 14, 2)->default(0);
            $table->string('status', 20)->default('draft')->index(); // draft, reconciled
            $table->text('notes')->nullable();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reconciled_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('bank_reconciliation_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bank_reconciliation_id')->constrained('bank_reconciliations')->cascadeOnDelete();
            $table->foreignId('journal_entry_line_id')->nullable()->constrained('journal_entry_lines')->nullOnDelete();
            $table->date('transaction_date');
            $table->string('description', 255);
            $table->decimal('amount', 14, 2);
            $table->boolean('is_cleared')->default(false);
            $table->timestamps();
        });

        Schema::create('finance_budgets', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 140);
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('period_type', 20)->default('monthly'); // monthly, quarterly, annual
            $table->unsignedTinyInteger('month')->nullable();
            $table->foreignId('finance_account_id')->constrained('finance_accounts')->cascadeOnDelete();
            $table->foreignId('expense_category_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->decimal('allocated_amount', 14, 2);
            $table->unsignedTinyInteger('alert_threshold_percent')->default(80);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['fiscal_year', 'period_type', 'month', 'finance_account_id'], 'finance_budget_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_budgets');
        Schema::dropIfExists('bank_reconciliation_items');
        Schema::dropIfExists('bank_reconciliations');
    }
};
