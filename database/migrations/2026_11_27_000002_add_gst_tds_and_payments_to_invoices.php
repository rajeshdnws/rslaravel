<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('customer_country', 100)->nullable()->default('India')->after('customer_phone');
            $table->string('customer_gst_number', 50)->nullable()->after('customer_country');
            $table->boolean('gst_registered')->default(true)->after('customer_gst_number');
            $table->decimal('gst_rate', 5, 2)->default(18.00)->after('subtotal');
            $table->decimal('discount_rate', 5, 2)->default(0.00)->after('tax_amount');
            $table->boolean('tds_required')->default(false)->after('discount_amount');
            $table->decimal('tds_rate', 5, 2)->default(10.00)->after('tds_required');
            $table->decimal('tds_amount', 12, 2)->default(0.00)->after('tds_rate');
            $table->decimal('advance_received', 12, 2)->default(0.00)->after('total_amount');
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->string('service_type', 50)->default('Service')->after('description');
            $table->string('sac_code', 40)->nullable()->after('service_type');
        });

        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->date('payment_date');
            $table->string('payment_method', 50)->default('UPI');
            $table->string('reference_number', 100)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('notes', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_payments');

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn(['service_type', 'sac_code']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'customer_country',
                'customer_gst_number',
                'gst_registered',
                'gst_rate',
                'discount_rate',
                'tds_required',
                'tds_rate',
                'tds_amount',
                'advance_received',
            ]);
        });
    }
};
