<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('payment_mode', 50)->nullable()->default('Account Transfer')->after('balance_due');
            $table->boolean('show_account_details')->default(true)->after('payment_mode');
            $table->text('account_details')->nullable()->after('show_account_details');
            $table->string('estimated_duration', 120)->nullable()->after('account_details');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'payment_mode',
                'show_account_details',
                'account_details',
                'estimated_duration',
            ]);
        });
    }
};
