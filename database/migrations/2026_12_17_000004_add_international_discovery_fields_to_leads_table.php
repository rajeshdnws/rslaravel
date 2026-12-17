<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            if (! Schema::hasColumn('leads', 'website')) {
                $table->string('website', 200)->nullable()->after('company');
            }
            if (! Schema::hasColumn('leads', 'country')) {
                $table->string('country', 100)->nullable()->after('website');
            }
            if (! Schema::hasColumn('leads', 'project_type')) {
                $table->string('project_type', 120)->nullable()->after('subject_or_service');
            }
            if (! Schema::hasColumn('leads', 'engagement_model')) {
                $table->string('engagement_model', 120)->nullable()->after('timeline');
            }
            if (! Schema::hasColumn('leads', 'lead_source')) {
                $table->string('lead_source', 160)->nullable()->after('reference_page');
            }
            if (! Schema::hasColumn('leads', 'privacy_consent_at')) {
                $table->timestamp('privacy_consent_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            $cols = array_filter(
                ['website', 'country', 'project_type', 'engagement_model', 'lead_source', 'privacy_consent_at'],
                fn ($c) => Schema::hasColumn('leads', $c)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
