<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_generated_documents', function (Blueprint $table): void {
            if (! Schema::hasColumn('hr_generated_documents', 'acceptance_status')) {
                $table->string('acceptance_status', 24)->nullable()->index()->after('portal_visible');
            }
            if (! Schema::hasColumn('hr_generated_documents', 'acceptance_deadline')) {
                $table->date('acceptance_deadline')->nullable()->index()->after('effective_date');
            }
            if (! Schema::hasColumn('hr_generated_documents', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('acceptance_deadline');
            }
            if (! Schema::hasColumn('hr_generated_documents', 'acceptance_remarks')) {
                $table->text('acceptance_remarks')->nullable()->after('accepted_at');
            }
            if (! Schema::hasColumn('hr_generated_documents', 'acceptance_updated_by')) {
                $table->foreignId('acceptance_updated_by')->nullable()->after('acceptance_remarks')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('hr_generated_documents', function (Blueprint $table): void {
            if (Schema::hasColumn('hr_generated_documents', 'acceptance_updated_by')) {
                $table->dropConstrainedForeignId('acceptance_updated_by');
            }
            foreach (['acceptance_remarks', 'accepted_at', 'acceptance_deadline', 'acceptance_status'] as $col) {
                if (Schema::hasColumn('hr_generated_documents', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
