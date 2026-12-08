<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_cash_accounts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('finance_account_id')->constrained('finance_accounts')->restrictOnDelete();
            $table->string('account_kind', 20)->index(); // bank, cash
            $table->string('account_name', 140);
            $table->string('bank_name', 140)->nullable();
            $table->string('account_number', 60)->nullable();
            $table->string('ifsc_code', 30)->nullable();
            $table->string('branch_name', 120)->nullable();
            $table->string('upi_id', 100)->nullable();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->decimal('current_balance', 14, 2)->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table): void {
            $table->id();
            $table->string('vendor_code', 30)->unique();
            $table->string('name', 160);
            $table->string('contact_person', 120)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('gst_number', 40)->nullable();
            $table->string('pan_number', 30)->nullable();
            $table->text('address')->nullable();
            $table->unsignedSmallInteger('payment_terms_days')->default(15);
            $table->text('bank_details')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('expense_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('code', 30)->unique();
            $table->foreignId('finance_account_id')->constrained('finance_accounts')->restrictOnDelete();
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('finance_incomes', function (Blueprint $table): void {
            $table->id();
            $table->string('income_number', 40)->unique();
            $table->date('income_date')->index();
            $table->string('customer_name', 160);
            $table->string('customer_email', 160)->nullable();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->foreignId('invoice_payment_id')->nullable()->unique()->constrained('invoice_payments')->nullOnDelete();
            $table->foreignId('revenue_account_id')->constrained('finance_accounts')->restrictOnDelete();
            $table->foreignId('deposit_account_id')->nullable()->constrained('bank_cash_accounts')->nullOnDelete();
            $table->string('payment_method', 40)->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('tds_deducted', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('received_amount', 14, 2)->default(0);
            $table->string('payment_status', 25)->default('received')->index(); // pending, partial, received
            $table->string('description', 255);
            $table->text('notes')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('recurring_expenses', function (Blueprint $table): void {
            $table->id();
            $table->string('template_code', 30)->unique();
            $table->string('title', 160);
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->foreignId('expense_category_id')->constrained('expense_categories')->restrictOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('bank_cash_accounts')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->string('frequency', 25)->default('monthly'); // monthly, quarterly, yearly
            $table->date('start_date');
            $table->date('next_due_date')->index();
            $table->date('end_date')->nullable();
            $table->date('last_generated_date')->nullable();
            $table->boolean('auto_post')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('finance_expenses', function (Blueprint $table): void {
            $table->id();
            $table->string('expense_number', 40)->unique();
            $table->date('expense_date')->index();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->foreignId('expense_category_id')->constrained('expense_categories')->restrictOnDelete();
            $table->foreignId('recurring_expense_id')->nullable()->constrained('recurring_expenses')->nullOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('bank_cash_accounts')->nullOnDelete();
            $table->string('payment_method', 40)->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->decimal('amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->string('payment_status', 25)->default('unpaid')->index(); // unpaid, partial, paid
            $table->date('due_date')->nullable();
            $table->string('description', 255);
            $table->text('notes')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_expenses');
        Schema::dropIfExists('recurring_expenses');
        Schema::dropIfExists('finance_incomes');
        Schema::dropIfExists('expense_categories');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('bank_cash_accounts');
    }
};
