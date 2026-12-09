<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_configurations', function (Blueprint $table): void {
            if (! Schema::hasColumn('hr_configurations', 'probation_period_months')) {
                $table->unsignedTinyInteger('probation_period_months')->default(3)->after('require_hr_approval_for_leave');
            }
            if (! Schema::hasColumn('hr_configurations', 'probation_notice_days')) {
                $table->unsignedSmallInteger('probation_notice_days')->default(15)->after('probation_period_months');
            }
            if (! Schema::hasColumn('hr_configurations', 'notice_period_days')) {
                $table->unsignedSmallInteger('notice_period_days')->default(60)->after('probation_notice_days');
            }
            if (! Schema::hasColumn('hr_configurations', 'lunch_break_timings')) {
                $table->string('lunch_break_timings', 100)->nullable()->after('notice_period_days');
            }
            if (! Schema::hasColumn('hr_configurations', 'offer_validity_days')) {
                $table->unsignedSmallInteger('offer_validity_days')->default(7)->after('lunch_break_timings');
            }
        });

        Schema::table('hr_generated_documents', function (Blueprint $table): void {
            if (! Schema::hasColumn('hr_generated_documents', 'sent_at')) {
                $table->timestamp('sent_at')->nullable()->after('issued_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_generated_documents', function (Blueprint $table): void {
            if (Schema::hasColumn('hr_generated_documents', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
        });

        Schema::table('hr_configurations', function (Blueprint $table): void {
            foreach (['offer_validity_days', 'lunch_break_timings', 'notice_period_days', 'probation_notice_days', 'probation_period_months'] as $col) {
                if (Schema::hasColumn('hr_configurations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
