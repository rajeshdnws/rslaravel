<?php

namespace Database\Seeders;

use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentTemplateVersion;
use App\Models\HrDocuments\HrDocumentType;
use App\Services\HrDocuments\CorporateDocumentTemplateCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HrDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSigRelPath = 'hr-signatories/default-authorized-signatory.jpg';
        $bundledSigPath = resource_path('assets/hr-signatory-seal.jpg');
        if (is_file($bundledSigPath) && is_readable($bundledSigPath) && ! Storage::disk('local')->exists($defaultSigRelPath)) {
            $bytes = file_get_contents($bundledSigPath);
            if ($bytes !== false && $bytes !== '') {
                Storage::disk('local')->put($defaultSigRelPath, $bytes);
            }
        }

        $signatory = HrDocumentSignatory::firstOrCreate(
            ['name' => 'Authorized Signatory', 'designation' => 'Director & Head of Human Resources'],
            [
                'email' => 'hr@rsorangetech.com',
                'signature_path' => Storage::disk('local')->exists($defaultSigRelPath) ? $defaultSigRelPath : null,
                'is_default' => true,
                'is_active' => true,
            ]
        );

        if (! $signatory->signature_path && Storage::disk('local')->exists($defaultSigRelPath)) {
            $signatory->update(['signature_path' => $defaultSigRelPath]);
        }

        $categories = [
            [
                'code' => HrDocumentCategory::CODE_EMPLOYEE,
                'name' => 'Employee Documents',
                'slug' => 'employee-documents',
                'description' => 'Official offer, appointment, confirmation, appraisal, disciplinary, and exit letters for regular employees.',
                'recipient_scope' => 'employee',
                'sort_order' => 1,
            ],
            [
                'code' => HrDocumentCategory::CODE_INTERNSHIP_TRAINEE,
                'name' => 'Internship & Trainee Documents',
                'slug' => 'internship-trainee-documents',
                'description' => 'Internship offers, agreements, stipend letters, evaluation reports, and completion certificates.',
                'recipient_scope' => 'intern_trainee',
                'sort_order' => 2,
            ],
            [
                'code' => HrDocumentCategory::CODE_GENERAL_HR,
                'name' => 'General HR Documents',
                'slug' => 'general-hr-documents',
                'description' => 'Cross-organization HR verification, leave/WFH approvals, travel, asset handover, and compliance declarations.',
                'recipient_scope' => 'all',
                'sort_order' => 3,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $category = HrDocumentCategory::updateOrCreate(
                ['code' => $catData['code']],
                $catData + ['is_active' => true]
            );
            $categoryMap[$category->code] = $category;
        }

        $types = $this->documentTypeDefinitions();

        foreach ($types as $idx => $def) {
            $cat = $categoryMap[$def['category']];
            $docType = HrDocumentType::updateOrCreate(
                ['code' => $def['code']],
                [
                    'category_id' => $cat->id,
                    'name' => $def['name'],
                    'slug' => Str::slug($def['name']),
                    'description' => $def['description'] ?? "Standard {$def['name']} for RS ORANGETECH.",
                    'number_prefix' => $def['prefix'],
                    'number_format' => $def['format'] ?? '{PREFIX}/{YEAR}/{SEQ}',
                    'year_mode' => $def['year_mode'] ?? 'calendar',
                    'sequence_padding' => $def['padding'] ?? 4,
                    'recipient_scope' => $def['scope'],
                    'requires_approval' => $def['approval'] ?? true,
                    'approval_levels' => $def['levels'] ?? 1,
                    'is_confidential' => $def['confidential'] ?? false,
                    'portal_visible' => $def['portal'] ?? true,
                    'allow_stamp' => $def['stamp'] ?? true,
                    'sort_order' => $idx + 1,
                    'is_system' => true,
                    'is_active' => true,
                ]
            );

            $templateCode = 'TPL-'.$def['code'].'-DEFAULT';
            $template = HrDocumentTemplate::updateOrCreate(
                ['code' => $templateCode],
                [
                    'category_id' => $cat->id,
                    'document_type_id' => $docType->id,
                    'signatory_id' => $signatory->id,
                    'name' => $def['name'].' — Official Corporate Template',
                    'description' => "Default RS ORANGETECH corporate template for {$def['name']}.",
                    'page_size' => 'A4',
                    'orientation' => $def['orientation'] ?? 'portrait',
                    'is_default' => true,
                    'requires_approval' => $def['approval'] ?? true,
                    'approval_levels' => $def['levels'] ?? 1,
                    'show_logo' => true,
                    'show_header' => true,
                    'show_footer' => true,
                    'show_stamp' => $def['stamp'] ?? true,
                    'is_active' => true,
                ]
            );

            if (! $template->active_version_id) {
                $version = HrDocumentTemplateVersion::create([
                    'template_id' => $template->id,
                    'version_number' => 1,
                    'subject_line' => $this->subjectFor($def['code'], $def['name']),
                    'header_html' => null,
                    'body_html' => $this->bodyHtmlFor($def['code'], $def['name'], $def['scope']),
                    'footer_html' => null,
                    'optional_fields_schema' => $this->optionalFieldsFor($def['code'], $def['scope']),
                    'change_notes' => 'Initial system-seeded corporate template v1',
                    'is_published' => true,
                ]);

                $template->update(['active_version_id' => $version->id]);
            } elseif (($upgradeSpec = CorporateDocumentTemplateCatalog::upgradeSpecFor($def['code'])) !== null) {
                $marker = $upgradeSpec['marker'];
                $notes = $upgradeSpec['notes'];
                $latestVer = $template->versions()->orderByDesc('version_number')->first();
                if ($latestVer && ! str_contains((string) $latestVer->body_html, $marker)) {
                    $nextVerNum = $latestVer->version_number + 1;
                    $vNext = HrDocumentTemplateVersion::create([
                        'template_id' => $template->id,
                        'version_number' => $nextVerNum,
                        'subject_line' => $this->subjectFor($def['code'], $def['name']),
                        'header_html' => null,
                        'body_html' => $this->bodyHtmlFor($def['code'], $def['name'], $def['scope']),
                        'footer_html' => null,
                        'optional_fields_schema' => $this->optionalFieldsFor($def['code'], $def['scope']),
                        'change_notes' => $notes,
                        'is_published' => true,
                    ]);
                    $template->update(['active_version_id' => $vNext->id]);
                } elseif ($latestVer && $latestVer->change_notes === $notes) {
                    $latestVer->update([
                        'subject_line' => $this->subjectFor($def['code'], $def['name']),
                        'body_html' => $this->bodyHtmlFor($def['code'], $def['name'], $def['scope']),
                        'optional_fields_schema' => $this->optionalFieldsFor($def['code'], $def['scope']),
                    ]);
                }
            } elseif (($def['orientation'] ?? 'portrait') === 'landscape') {
                // Keep untouched v1 certificate templates aligned with RS OrangeTech landscape certificate design
                $v1 = $template->versions()->where('version_number', 1)->first();
                if ($v1 && $template->versions()->count() === 1) {
                    $v1->update([
                        'subject_line' => $this->subjectFor($def['code'], $def['name']),
                        'body_html' => $this->bodyHtmlFor($def['code'], $def['name'], $def['scope']),
                    ]);
                }
            }

            if (! $docType->default_template_id) {
                $docType->update(['default_template_id' => $template->id]);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function documentTypeDefinitions(): array
    {
        $emp = HrDocumentCategory::CODE_EMPLOYEE;
        $int = HrDocumentCategory::CODE_INTERNSHIP_TRAINEE;
        $gen = HrDocumentCategory::CODE_GENERAL_HR;

        return [
            // A. EMPLOYEE DOCUMENTS (24)
            ['category' => $emp, 'code' => 'EMP_OFFER', 'name' => 'Offer Letter', 'prefix' => 'RSOT/HR/OFFER', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_APPOINTMENT', 'name' => 'Appointment Letter', 'prefix' => 'RSOT/HR/APPT', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_AGREEMENT', 'name' => 'Employment Agreement', 'prefix' => 'RSOT/HR/AGREE', 'scope' => 'employee', 'confidential' => true],
            ['category' => $emp, 'code' => 'EMP_JOINING', 'name' => 'Joining Letter', 'prefix' => 'RSOT/HR/JOIN', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_WELCOME', 'name' => 'Welcome Letter', 'prefix' => 'RSOT/HR/WEL', 'scope' => 'employee', 'approval' => false],
            ['category' => $emp, 'code' => 'EMP_NDA', 'name' => 'NDA', 'prefix' => 'RSOT/HR/NDA', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_COC', 'name' => 'Code of Conduct', 'prefix' => 'RSOT/HR/COC', 'scope' => 'employee', 'approval' => false],
            ['category' => $emp, 'code' => 'EMP_CONFIRMATION', 'name' => 'Confirmation Letter', 'prefix' => 'RSOT/HR/CONF', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_SALARY_REVISION', 'name' => 'Salary Revision Letter', 'prefix' => 'RSOT/HR/REV', 'scope' => 'employee', 'confidential' => true],
            ['category' => $emp, 'code' => 'EMP_PROMOTION', 'name' => 'Promotion Letter', 'prefix' => 'RSOT/HR/PROM', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_TRANSFER', 'name' => 'Transfer Letter', 'prefix' => 'RSOT/HR/TRN', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_WARNING', 'name' => 'Warning Letter', 'prefix' => 'RSOT/HR/WARN', 'scope' => 'employee', 'confidential' => true, 'portal' => false],
            ['category' => $emp, 'code' => 'EMP_SHOW_CAUSE', 'name' => 'Show Cause Notice', 'prefix' => 'RSOT/HR/SCN', 'scope' => 'employee', 'confidential' => true, 'portal' => false],
            ['category' => $emp, 'code' => 'EMP_PIP', 'name' => 'Performance Improvement Plan', 'prefix' => 'RSOT/HR/PIP', 'scope' => 'employee', 'confidential' => true, 'portal' => false],
            ['category' => $emp, 'code' => 'EMP_RESIGNATION_ACC', 'name' => 'Resignation Acceptance Letter', 'prefix' => 'RSOT/HR/RES', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_RELIEVING', 'name' => 'Relieving Letter', 'prefix' => 'RSOT/HR/REL', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_EXPERIENCE', 'name' => 'Experience Certificate', 'prefix' => 'RSOT/HR/EXP', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_SALARY_CERT', 'name' => 'Salary Certificate', 'prefix' => 'RSOT/HR/SAL', 'scope' => 'employee', 'confidential' => true],
            ['category' => $emp, 'code' => 'EMP_VERIFICATION', 'name' => 'Employment Verification Letter', 'prefix' => 'RSOT/HR/VER', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_NOC', 'name' => 'NOC', 'prefix' => 'RSOT/HR/NOC', 'scope' => 'employee'],
            ['category' => $emp, 'code' => 'EMP_TERMINATION', 'name' => 'Termination Letter', 'prefix' => 'RSOT/HR/TERM', 'scope' => 'employee', 'confidential' => true, 'levels' => 2, 'portal' => false],
            ['category' => $emp, 'code' => 'EMP_FNF', 'name' => 'Full & Final Settlement Statement', 'prefix' => 'RSOT/HR/FNF', 'scope' => 'employee', 'confidential' => true, 'levels' => 2],
            ['category' => $emp, 'code' => 'EMP_APPRECIATION', 'name' => 'Appreciation Letter', 'prefix' => 'RSOT/HR/APPR', 'scope' => 'employee', 'approval' => false],
            ['category' => $emp, 'code' => 'EMP_SERVICE_CERT', 'name' => 'Service Certificate', 'prefix' => 'RSOT/HR/SERV', 'scope' => 'employee'],

            // B. INTERNSHIP AND TRAINEE DOCUMENTS (17)
            ['category' => $int, 'code' => 'INT_OFFER', 'name' => 'Internship Offer Letter', 'prefix' => 'RSOT/INT/OFFER', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_AGREEMENT', 'name' => 'Internship Agreement', 'prefix' => 'RSOT/INT/AGREE', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_JOINING', 'name' => 'Internship Joining Letter', 'prefix' => 'RSOT/INT/JOIN', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_WELCOME', 'name' => 'Internship Welcome Letter', 'prefix' => 'RSOT/INT/WEL', 'scope' => 'intern', 'approval' => false],
            ['category' => $int, 'code' => 'INT_EXTENSION', 'name' => 'Internship Extension Letter', 'prefix' => 'RSOT/INT/EXT', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_STIPEND', 'name' => 'Internship Stipend Letter', 'prefix' => 'RSOT/INT/STIP', 'scope' => 'intern', 'confidential' => true],
            ['category' => $int, 'code' => 'INT_COMPLETION', 'name' => 'Internship Completion Certificate', 'prefix' => 'RSOINT', 'format' => '{PREFIX}{YEAR}{SEQ}', 'padding' => 5, 'scope' => 'intern', 'orientation' => 'landscape'],
            ['category' => $int, 'code' => 'INT_EXPERIENCE', 'name' => 'Internship Experience Certificate', 'prefix' => 'RSOT/INT/EXP', 'scope' => 'intern', 'orientation' => 'landscape'],
            ['category' => $int, 'code' => 'INT_APPRECIATION', 'name' => 'Internship Appreciation Certificate', 'prefix' => 'RSOT/INT/APPR', 'scope' => 'intern', 'orientation' => 'landscape'],
            ['category' => $int, 'code' => 'INT_RECOMMENDATION', 'name' => 'Internship Recommendation Letter', 'prefix' => 'RSOT/INT/REC', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_PROJECT_ASSIGN', 'name' => 'Internship Project Assignment Letter', 'prefix' => 'RSOT/INT/PROJ', 'scope' => 'intern', 'approval' => false],
            ['category' => $int, 'code' => 'INT_EVALUATION', 'name' => 'Internship Evaluation Report', 'prefix' => 'RSOT/INT/EVAL', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_NOC', 'name' => 'Internship NOC', 'prefix' => 'RSOT/INT/NOC', 'scope' => 'intern'],
            ['category' => $int, 'code' => 'INT_TERMINATION', 'name' => 'Internship Termination Letter', 'prefix' => 'RSOT/INT/TERM', 'scope' => 'intern', 'confidential' => true, 'portal' => false],
            ['category' => $int, 'code' => 'TRN_CERTIFICATE', 'name' => 'Training Certificate', 'prefix' => 'RSOTRN', 'format' => '{PREFIX}{YEAR}{SEQ}', 'padding' => 5, 'scope' => 'trainee', 'orientation' => 'landscape'],
            ['category' => $int, 'code' => 'TRN_APPOINTMENT', 'name' => 'Trainee Appointment Letter', 'prefix' => 'RSOT/TRN/APPT', 'scope' => 'trainee'],
            ['category' => $int, 'code' => 'TRN_COMPLETION', 'name' => 'Trainee Completion Certificate', 'prefix' => 'RSOT/TRN/COMP', 'scope' => 'trainee', 'orientation' => 'landscape'],

            // C. GENERAL HR DOCUMENTS (12)
            ['category' => $gen, 'code' => 'GEN_EMP_VERIFICATION', 'name' => 'Employee Verification Letter', 'prefix' => 'RSOT/GEN/VER', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_BANK_VERIFICATION', 'name' => 'Bank Account Verification Request', 'prefix' => 'RSOT/GEN/BANK', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_DOC_SUBMISSION', 'name' => 'Document Submission Request', 'prefix' => 'RSOT/GEN/DOCS', 'scope' => 'all', 'approval' => false],
            ['category' => $gen, 'code' => 'GEN_LEAVE_APPROVAL', 'name' => 'Leave Approval Letter', 'prefix' => 'RSOT/GEN/LEAVE', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_WFH_APPROVAL', 'name' => 'Work From Home Approval', 'prefix' => 'RSOT/GEN/WFH', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_TRAVEL_AUTH', 'name' => 'Business Travel Authorization', 'prefix' => 'RSOT/GEN/TRVL', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_ASSET_HANDOVER', 'name' => 'Asset Handover Form', 'prefix' => 'RSOT/GEN/ASSET', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_PROPERTY_RETURN', 'name' => 'Company Property Return Form', 'prefix' => 'RSOT/GEN/RET', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_CONFIDENTIALITY', 'name' => 'Confidentiality Declaration', 'prefix' => 'RSOT/GEN/CONF', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_POLICY_ACCEPTANCE', 'name' => 'Policy Acceptance Form', 'prefix' => 'RSOT/GEN/POL', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_UNDERTAKING', 'name' => 'Employee Undertaking', 'prefix' => 'RSOT/GEN/UND', 'scope' => 'all'],
            ['category' => $gen, 'code' => 'GEN_ATTENDANCE_NOTICE', 'name' => 'Attendance Clarification Notice', 'prefix' => 'RSOT/GEN/ATTN', 'scope' => 'all'],
        ];
    }

    private function subjectFor(string $code, string $name): string
    {
        return CorporateDocumentTemplateCatalog::subjectFor($code, $name);
    }

    private function bodyHtmlFor(string $code, string $name, string $scope): string
    {
        $catalogBody = CorporateDocumentTemplateCatalog::bodyHtmlFor($code);
        if ($catalogBody !== null) {
            return $catalogBody;
        }

        if (in_array($code, ['INT_COMPLETION', 'INT_EXPERIENCE', 'INT_APPRECIATION', 'TRN_CERTIFICATE', 'TRN_COMPLETION'], true)) {
            return <<<'HTML'
<p>For successfully completing the <strong>{{employee_designation}}</strong> Program under RS OrangeTech{{#if internship_start_date}} from <strong>{{internship_start_date}}</strong>{{/if}}{{#if internship_end_date}} to <strong>{{internship_end_date}}</strong>{{/if}}{{#if internship_duration}} ({{internship_duration}}){{/if}}.</p>
<p>{{#if training_domain}}During this program, they demonstrated strong <strong>{{training_domain}}</strong> skills and contributed effectively to live projects through dedication, responsibility, and problem-solving ability.{{/if}}{{#unless training_domain}}During this program, they demonstrated strong technical skills and contributed effectively to live projects through dedication, responsibility, and problem-solving ability.{{/unless}}</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML;
        }

        return CorporateDocumentTemplateCatalog::bodyHtmlFor('GEN_EMP_VERIFICATION') ?? '';
    }

    /**
     * @return array<int, string>
     */
    private function optionalFieldsFor(string $code, string $scope): array
    {
        return CorporateDocumentTemplateCatalog::optionalFieldsFor($code, $scope);
    }
}
