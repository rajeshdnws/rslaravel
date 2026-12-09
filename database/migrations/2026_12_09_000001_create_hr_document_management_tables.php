<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            if (! Schema::hasColumn('employees', 'internship_start_date')) {
                $table->date('internship_start_date')->nullable()->after('joining_date');
            }
            if (! Schema::hasColumn('employees', 'internship_end_date')) {
                $table->date('internship_end_date')->nullable()->after('internship_start_date');
            }
            if (! Schema::hasColumn('employees', 'stipend_monthly')) {
                $table->decimal('stipend_monthly', 12, 2)->nullable()->after('salary_monthly');
            }
            if (! Schema::hasColumn('employees', 'training_domain')) {
                $table->string('training_domain', 120)->nullable()->after('stipend_monthly');
            }
            if (! Schema::hasColumn('employees', 'college_institution')) {
                $table->string('college_institution', 160)->nullable()->after('training_domain');
            }
        });

        Schema::create('hr_document_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->string('slug', 60)->unique();
            $table->text('description')->nullable();
            $table->string('recipient_scope', 30)->default('all')->index(); // employee, intern_trainee, all
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('hr_document_types', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('hr_document_categories')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 140);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('number_prefix', 50);
            $table->string('number_format', 80)->default('{PREFIX}/{YEAR}/{SEQ}');
            $table->string('year_mode', 20)->default('calendar'); // calendar, financial
            $table->unsignedTinyInteger('sequence_padding')->default(4);
            $table->string('recipient_scope', 30)->default('employee')->index(); // employee, intern, trainee, intern_trainee, all
            $table->boolean('requires_approval')->default(true);
            $table->unsignedTinyInteger('approval_levels')->default(1);
            $table->boolean('is_confidential')->default(false)->index();
            $table->boolean('portal_visible')->default(true);
            $table->boolean('allow_stamp')->default(true);
            $table->unsignedBigInteger('default_template_id')->nullable()->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
        });

        Schema::create('hr_document_signatories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('name', 140);
            $table->string('designation', 140);
            $table->string('email', 160)->nullable();
            $table->string('signature_path', 255)->nullable();
            $table->string('stamp_path', 255)->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('hr_document_templates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('hr_document_categories')->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained('hr_document_types')->cascadeOnDelete();
            $table->foreignId('signatory_id')->nullable()->constrained('hr_document_signatories')->nullOnDelete();
            $table->string('code', 60)->unique();
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->string('page_size', 10)->default('A4');
            $table->string('orientation', 15)->default('portrait'); // portrait, landscape
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('requires_approval')->nullable();
            $table->unsignedTinyInteger('approval_levels')->nullable();
            $table->boolean('show_logo')->default(true);
            $table->boolean('show_header')->default(true);
            $table->boolean('show_footer')->default(true);
            $table->boolean('show_stamp')->default(true);
            $table->unsignedBigInteger('active_version_id')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['document_type_id', 'is_active']);
        });

        Schema::create('hr_document_template_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('template_id')->constrained('hr_document_templates')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('subject_line', 200);
            $table->longText('header_html')->nullable();
            $table->longText('body_html');
            $table->longText('footer_html')->nullable();
            $table->text('custom_css')->nullable();
            $table->json('optional_fields_schema')->nullable();
            $table->json('available_variables')->nullable();
            $table->json('conditional_blocks')->nullable();
            $table->string('change_notes', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['template_id', 'version_number'], 'hr_tpl_ver_unique');
        });

        Schema::create('hr_document_number_sequences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_type_id')->constrained('hr_document_types')->cascadeOnDelete();
            $table->string('prefix', 60);
            $table->string('period_key', 20);
            $table->unsignedBigInteger('last_sequence')->default(0);
            $table->timestamps();

            $table->unique(['document_type_id', 'prefix', 'period_key'], 'hr_doc_seq_unique');
        });

        Schema::create('hr_generated_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('document_number', 80)->nullable()->unique();
            $table->string('document_title', 200);
            $table->foreignId('category_id')->constrained('hr_document_categories')->restrictOnDelete();
            $table->foreignId('document_type_id')->constrained('hr_document_types')->restrictOnDelete();
            $table->foreignId('template_id')->constrained('hr_document_templates')->restrictOnDelete();
            $table->foreignId('template_version_id')->constrained('hr_document_template_versions')->restrictOnDelete();
            $table->foreignId('signatory_id')->nullable()->constrained('hr_document_signatories')->nullOnDelete();
            $table->string('recipient_type', 30)->default('employee')->index(); // employee, intern, trainee, general
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('recipient_name', 160);
            $table->string('recipient_email', 160)->nullable();
            $table->string('recipient_code', 40)->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->boolean('is_confidential')->default(false)->index();
            $table->boolean('portal_visible')->default(true);
            $table->date('issue_date')->nullable()->index();
            $table->date('effective_date')->nullable();
            $table->json('payload_json');
            $table->string('rendered_subject', 200);
            $table->longText('rendered_body_html');
            $table->string('pdf_path', 255)->nullable();
            $table->string('pdf_filename', 255)->nullable();
            $table->unsignedBigInteger('pdf_size')->default(0);
            $table->string('pdf_checksum_sha256', 64)->nullable();
            $table->unsignedBigInteger('superseded_by_document_id')->nullable()->index();
            $table->unsignedBigInteger('supersedes_document_id')->nullable()->index();
            $table->unsignedSmallInteger('revision_number')->default(1);
            $table->foreignId('prepared_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->foreignId('emailed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_id', 'status'], 'hr_gen_doc_emp_status_idx');
            $table->index(['recipient_type', 'status'], 'hr_gen_doc_rec_status_idx');
            $table->index(['category_id', 'document_type_id'], 'hr_gen_doc_cat_type_idx');
        });

        Schema::create('hr_document_approvals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained('hr_generated_documents')->cascadeOnDelete();
            $table->unsignedTinyInteger('step_order')->default(1);
            $table->string('action', 30)->index();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamp('acted_at');
            $table->timestamps();

            $table->index(['document_id', 'step_order']);
        });

        Schema::create('hr_document_revisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained('hr_generated_documents')->cascadeOnDelete();
            $table->unsignedSmallInteger('revision_number');
            $table->foreignId('replacement_document_id')->nullable()->constrained('hr_generated_documents')->nullOnDelete();
            $table->text('reason');
            $table->longText('snapshot_html');
            $table->json('snapshot_payload');
            $table->string('pdf_path', 255)->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_document_revisions');
        Schema::dropIfExists('hr_document_approvals');
        Schema::dropIfExists('hr_generated_documents');
        Schema::dropIfExists('hr_document_number_sequences');
        Schema::dropIfExists('hr_document_template_versions');
        Schema::dropIfExists('hr_document_templates');
        Schema::dropIfExists('hr_document_signatories');
        Schema::dropIfExists('hr_document_types');
        Schema::dropIfExists('hr_document_categories');

        Schema::table('employees', function (Blueprint $table): void {
            $cols = array_filter([
                'internship_start_date',
                'internship_end_date',
                'stipend_monthly',
                'training_domain',
                'college_institution',
            ], fn (string $c): bool => Schema::hasColumn('employees', $c));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
