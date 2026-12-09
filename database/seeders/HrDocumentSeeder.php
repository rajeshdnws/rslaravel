<?php

namespace Database\Seeders;

use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentTemplateVersion;
use App\Models\HrDocuments\HrDocumentType;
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
            } elseif ($def['code'] === 'EMP_OFFER') {
                // Keep prior versions (v1..v4) intact and publish V4.0+ compliant revision when needed
                $latestVer = $template->versions()->orderByDesc('version_number')->first();
                if ($latestVer && ! str_contains((string) $latestVer->body_html, 'will not be withheld solely due to pending')) {
                    $nextVerNum = $latestVer->version_number + 1;
                    $vNext = HrDocumentTemplateVersion::create([
                        'template_id' => $template->id,
                        'version_number' => $nextVerNum,
                        'subject_line' => $this->subjectFor($def['code'], $def['name']),
                        'header_html' => null,
                        'body_html' => $this->bodyHtmlFor($def['code'], $def['name'], $def['scope']),
                        'footer_html' => null,
                        'optional_fields_schema' => $this->optionalFieldsFor($def['code'], $def['scope']),
                        'change_notes' => 'Offer Letter Final Policy, Statutory F&F & 4-Page Layout Upgrade',
                        'is_published' => true,
                    ]);
                    $template->update(['active_version_id' => $vNext->id]);
                }
            } elseif (($def['orientation'] ?? 'portrait') === 'landscape' || $def['code'] === 'INT_OFFER') {
                // Keep untouched v1 certificate & internship offer letter templates aligned with RS OrangeTech design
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
        return match ($code) {
            'EMP_OFFER' => 'Offer of Employment — {{designation}} ({{employee_name}})',
            'EMP_APPOINTMENT' => 'Letter of Appointment — {{employee_name}} ({{employee_id}})',
            'EMP_EXPERIENCE' => 'Experience Certificate — {{employee_name}}',
            'EMP_RELIEVING' => 'Relieving Letter — {{employee_name}}',
            'INT_OFFER' => 'Internship Offer Letter — {{employee_designation}} ({{employee_name}})',
            'INT_COMPLETION' => 'Certificate Of Internship',
            'INT_EXPERIENCE' => 'Internship Experience Certificate',
            'INT_APPRECIATION' => 'Certificate Of Appreciation',
            'TRN_CERTIFICATE', 'TRN_COMPLETION' => 'Certificate Of Training',
            default => $name.' — {{employee_name}}',
        };
    }

    private function bodyHtmlFor(string $code, string $name, string $scope): string
    {
        return match ($code) {
            'EMP_OFFER' => <<<'HTML'
<div style="margin-bottom:8px;">
<p style="margin:0;"><strong>To,</strong></p>
<p style="margin:0;"><strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}</p>
{{#if employee_address}}<p style="margin:0;">{{employee_address}}</p>{{/if}}
{{#if employee_email}}<p style="margin:0;">Email: {{employee_email}}{{#if employee_phone}} &nbsp;|&nbsp; Mobile: {{employee_phone}}{{/if}}</p>{{/if}}
{{#unless employee_email}}{{#if employee_phone}}<p style="margin:0;">Mobile: {{employee_phone}}</p>{{/if}}{{/unless}}
</div>

<p><strong>Subject: Offer of Employment — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>With reference to your application and subsequent evaluations, we are pleased to offer you{{#if employment_type}} <strong>{{employment_type}}</strong>{{/if}} employment with <strong>{{company_name}}</strong> as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}.</p>
<p>This Offer Letter outlines your employment particulars, compensation structure, probation and notice terms, working hours, leave policy, and key covenants governing your engagement with <strong>{{company_name}}</strong>:</p>

<h3>1. Employment &amp; Appointment Summary</h3>
<table>
<tbody>
<tr><td style="width:32%; font-weight:700;">Employee Name</td><td style="width:18%;">{{employee_name}}</td><td style="width:28%; font-weight:700;">Employee ID</td><td style="width:22%;">{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}To be assigned on joining{{/unless}}</td></tr>
<tr><td style="font-weight:700;">Designation</td><td>{{designation}}</td><td style="font-weight:700;">Department</td><td>{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}</td></tr>
<tr><td style="font-weight:700;">Employment Type</td><td>{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Full Time{{/unless}}</td><td style="font-weight:700;">Date of Joining</td><td>{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}As confirmed by HR{{/unless}}</td></tr>
<tr><td style="font-weight:700;">Reporting Manager</td><td>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}As assigned by Department Head{{/unless}}</td><td style="font-weight:700;">Reporting Department</td><td>{{#if reporting_department}}{{reporting_department}}{{/if}}{{#unless reporting_department}}{{department}}{{/unless}}</td></tr>
<tr><td style="font-weight:700;">Working Days</td><td>{{working_days}}</td><td style="font-weight:700;">Weekly Off</td><td>{{weekly_off}}</td></tr>
<tr><td style="font-weight:700;">Working Hours</td><td>{{working_hours}}</td><td style="font-weight:700;">Probation Period</td><td>{{probation_period}}</td></tr>
<tr><td style="font-weight:700;">Notice Period</td><td>{{notice_period}} (Post-Confirmation)</td><td style="font-weight:700;">Work Location</td><td>{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}</td></tr>
</tbody>
</table>

<h3>2. Compensation &amp; Salary Structure</h3>
{{#if annual_ctc}}<p>Your annualized Cost to Company (CTC) will be <strong>{{annual_ctc}}</strong>{{#if monthly_ctc}} (Monthly CTC: <strong>{{monthly_ctc}}</strong>){{/if}}. Your Gross Monthly Salary is <strong>{{monthly_salary}}</strong>{{#if net_take_home}}, with an estimated Monthly Net Take-Home Pay of <strong>{{net_take_home}}</strong>{{/if}}, subject to applicable statutory deductions under Indian law (such as EPF, ESI, Professional Tax, and Income Tax / TDS, strictly wherever applicable to your compensation band and statutory status).</p>{{/if}}
{{#unless annual_ctc}}<p>Your compensation package, statutory deductions (EPF, ESI, Professional Tax, and TDS wherever applicable), and monthly disbursement schedule shall be governed by the approved salary structure recorded with Human Resources.</p>{{/unless}}
{{#if salary_structure}}{{salary_structure}}{{/if}}
<p><em>Note:</em> Cost to Company (CTC) includes Gross Salary plus applicable employer statutory contributions; Net Take-Home reflects Gross Salary less applicable employee statutory and policy deductions. Performance reviews and compensation revisions are evaluated periodically at management discretion based on individual performance, role deliverables, and company milestones.</p>

<h3>3. Probation Period &amp; Employment Confirmation</h3>
<p>Your employment shall commence with a standard probation period of <strong>{{probation_period}}</strong> from your actual date of joining. During probation, your performance, conduct, attendance, and role suitability will be reviewed periodically. <strong>{{company_name}}</strong> reserves the right to extend the probation period based on performance or business requirements; any such extension shall be communicated to you in writing.</p>
<p>Confirmation of employment is <strong>never automatic</strong> upon expiry of the probation period and shall take effect only upon issuance of an official written Confirmation Letter by Human Resources.</p>

<h3>4. Working Hours, Attendance, Holidays &amp; Leave Policy</h3>
<p>Your official work schedule follows <strong>{{working_days}}</strong> with daily working hours from <strong>{{working_hours}}</strong>, including scheduled lunch and break timings ({{lunch_break_timings}}), and designated weekly holidays on <strong>{{weekly_off}}</strong>. Daily attendance check-ins, accurate timesheet/task logging, and prior Manager/HR approval for planned leave are mandatory.</p>
<p><strong>Leave &amp; Remote Work Policy:</strong> Paid leave entitlements are governed by configured <strong>{{company_name}}</strong> HR policy and applicable statutory rules ({{leave_policy_summary}}), together with the official annual public holiday calendar notified by HR. {{remote_work_policy}}</p>

<h3>5. Roles &amp; Responsibilities</h3>
<p>In your capacity as <strong>{{designation}}</strong>, your key responsibilities include:</p>
{{role_responsibilities}}
<p>You shall perform all assigned duties diligently and ethically, and <strong>{{company_name}}</strong> may reasonably update responsibilities, project allocations, reporting lines, or work location based on business requirements.</p>

<h3>6. Confidentiality, Data Security &amp; Intellectual Property</h3>
<p><strong>Confidentiality &amp; Data Protection:</strong> You shall maintain strict confidentiality during your employment and thereafter with respect to proprietary software, source code, system architecture, client data, credentials, business documents, and commercial or pricing information belonging to <strong>{{company_name}}</strong> or its clients, except as required in the lawful performance of duties or by law. Upon separation or management request, all confidential files, copies, and credentials must be promptly returned or permanently deleted.</p>
<p><strong>Intellectual Property &amp; Pre-Existing IP:</strong> All source code, inventions, designs, architectures, workflows, and deliverables conceived or developed by you during employment or using company time, equipment, or proprietary assets shall be the sole intellectual property of <strong>{{company_name}}</strong>. For clarity, any pre-existing personal intellectual property independently owned by you prior to joining or unrelated personal side projects created wholly on personal time without company assets, confidential information, or competing business overlap are not automatically transferred under this offer. Separate NDA or IP assignment deeds may be executed wherever required for client or project engagements.</p>

<h3>7. Company Policies, Code of Conduct &amp; Conflict of Interest</h3>
<p>You agree to comply with the Code of Conduct, Information Security Guidelines, and Human Resources policies of <strong>{{company_name}}</strong> as updated from time to time. During employment, you shall devote your full working hours to company responsibilities and avoid any competing commercial engagement or undisclosed conflict of interest without prior written management approval.</p>

<h3>8. Resignation, Termination, Notice Period &amp; Full and Final Settlement</h3>
<p><strong>Notice Period &amp; Resignation:</strong> Following employment confirmation, either party may separate by serving <strong>{{notice_period}}</strong> written notice. During probation, a configurable notice period of <strong>{{probation_notice_period}}</strong> applies in accordance with HR policy. Notice buyout or salary adjustment in lieu of unserved notice may be permitted strictly subject to company approval and applicable law, and <strong>{{company_name}}</strong> reserves the discretion to waive or reduce notice requirements through formal written approval.</p>
<p><strong>Termination, Handover &amp; Full and Final Settlement:</strong> Employment may be terminated by the company in accordance with disciplinary due process or separation terms under applicable Indian law. Undisputed earned wages and statutory dues shall be processed and paid strictly within statutory timelines under Indian employment laws and will not be withheld solely due to pending administrative handover formalities. Complete knowledge transfer, repository handover, return of all company hardware, IDs, and assets, and immediate access revocation remain mandatory exit formalities prior to no-dues clearance and issuance of your Relieving Letter and Experience Certificate; any recovery for unreturned company property shall strictly follow documented company policy and law.</p>
{{#if special_conditions}}<p><strong>Special Conditions &amp; Covenants:</strong><br>{{special_conditions}}</p>{{/if}}

<h3>9. Pre-Employment Verification &amp; Onboarding Documents</h3>
<p>This offer is contingent upon satisfactory background verification and submission of self-attested copies (with originals for verification) on or before your date of joining:</p>
<ul>
<li>Government-issued Photo Identity &amp; Address Proof (Aadhaar Card and PAN Card).</li>
<li>Cancelled cheque or bank passbook front page for salary disbursement.</li>
<li>Educational degree/diploma certificates and mark sheets.</li>
<li>Relieving letter, experience certificate, and last 3 months’ salary slips from previous employer(s), if applicable.</li>
<li>Recent passport-size photographs and signed NDA / Policy Acceptance declaration.</li>
</ul>
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}

<h3>10. Offer Validity &amp; Candidate Acceptance</h3>
<p>{{#if acceptance_deadline}}This offer remains valid until <strong>{{acceptance_deadline}}</strong>, unless extended or withdrawn earlier in writing by Human Resources. {{/if}}Please confirm acceptance by signing below and returning a signed copy to <strong>{{company_email}}</strong>{{#if company_phone}} (or contacting <strong>{{company_phone}}</strong> for any clarifications){{/if}}. Submission of an electronically or physically signed copy constitutes acceptance; this document shall not be treated as accepted merely upon PDF generation.</p>

<div style="margin-top:8px; padding:9px 11px; border:1px solid #CBD5E1; background:#F8FAFC; page-break-inside:avoid;">
<p style="margin:0 0 5px 0;"><strong>CANDIDATE ACCEPTANCE DECLARATION</strong></p>
<p style="margin:0 0 6px 0;">I, <strong>{{employee_name}}</strong>, confirm that I have read, understood, and unconditionally accept Offer Reference <strong>{{offer_letter_number}}</strong> (<strong>{{document_version}}</strong>) for the position of <strong>{{designation}}</strong> with <strong>{{company_name}}</strong> on all terms and policies set forth above.</p>
<table style="width:100%; border-collapse:collapse; margin:0; font-size:8.6pt;">
<tr>
<td style="border:none; padding:2px 0; width:44%; white-space:nowrap;">Candidate Signature: ____________________</td>
<td style="border:none; padding:2px 0; width:34%; white-space:nowrap;">Acceptance Date: ___________</td>
<td style="border:none; padding:2px 0; width:22%; text-align:right; white-space:nowrap;">Status: <strong>{{acceptance_status}}</strong></td>
</tr>
</table>
</div>
HTML,

            'INT_OFFER' => <<<'HTML'
<p><strong>Subject: Internship Offer — {{employee_designation}} | RS ORANGE TECH PRIVATE LIMITED</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>We are thrilled to offer you an Internship position as <strong>{{employee_designation}}</strong> at <strong>{{company_name}}</strong>{{#if college_institution}} (Institution: <strong>{{college_institution}}</strong>){{/if}}. Your technical foundation, curiosity, and problem-solving approach impressed our evaluation panel, and we are excited to support your hands-on growth on live industry projects.</p>

<h3>1. Internship Program Summary</h3>
<ul>
<li><strong>Internship Role:</strong> {{employee_designation}}</li>
{{#if employee_id}}<li><strong>Intern ID:</strong> {{employee_id}}</li>{{/if}}
{{#if training_domain}}<li><strong>Technology / Training Track:</strong> {{training_domain}}</li>{{/if}}
{{#if internship_start_date}}<li><strong>Start Date:</strong> {{internship_start_date}}</li>{{/if}}
{{#if internship_end_date}}<li><strong>Expected End Date:</strong> {{internship_end_date}}</li>{{/if}}
{{#if internship_duration}}<li><strong>Program Duration:</strong> {{internship_duration}}</li>{{/if}}
{{#if stipend}}<li><strong>Monthly Stipend:</strong> {{stipend}}</li>{{/if}}
{{#if reporting_manager}}<li><strong>Mentor / Reporting Manager:</strong> {{reporting_manager}}</li>{{/if}}
<li><strong>Work Location:</strong> {{company_address}}</li>
</ul>

<h3>2. Scope of Learning, Deliverables &amp; Evaluation</h3>
<p>During your internship, you will collaborate closely with our software engineering and project delivery teams, participate in daily stand-ups, code reviews, documentation, and module testing, and submit progress updates to your assigned mentor. Your performance will be evaluated on technical execution, communication, punctuality, and ownership.</p>

<h3>3. Attendance, Work Schedule &amp; Stipend Policy</h3>
<p>You are expected to adhere to assigned working hours and maintain consistent attendance throughout the program. Any planned leave must be approved in advance by your mentor and HR.</p>
{{#if stipend}}<p>You will receive a monthly stipend of <strong>{{stipend}}</strong>, subject to active participation, satisfactory monthly mentor sign-off, and completion of attendance logs.</p>{{/if}}
{{#if special_conditions}}<p><strong>Special Terms &amp; Program Guidelines:</strong><br>{{special_conditions}}</p>{{/if}}

<h3>4. Confidentiality, Intellectual Property &amp; Professional Conduct</h3>
<p>All source code, UI assets, databases, documentation, client specifications, and business materials accessed or created during your internship remain the exclusive intellectual property of <strong>{{company_name}}</strong>. Sharing company code, client identities, credentials, or internal documents outside the organization during or after the internship is strictly prohibited and requires execution of an Internship NDA / Confidentiality Declaration.</p>

<h3>5. Completion Certificate, Termination &amp; Onboarding Checklist</h3>
<ul>
<li>Upon successful completion of the internship duration, project evaluation, and repository/asset handover, <strong>{{company_name}}</strong> will award an official <strong>Internship Completion Certificate</strong>.</li>
<li>Either party may conclude the engagement with prior written notice in accordance with company policy.</li>
<li>Please submit copies of your Government ID (Aadhaar/PAN), College ID/NOC, updated resume, and bank details (for stipend transfers, if applicable) before onboarding.</li>
</ul>
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
<p>If you have any questions, reach out to HR at <strong>{{company_email}}</strong> or call <strong>{{company_phone}}</strong>. We welcome you to <strong>{{company_name}}</strong>!</p>

<div style="margin-top:14px; padding:12px 14px; border:1px solid #CBD5E1; background:#F8FAFC;">
<p style="margin:0 0 8px 0;"><strong>INTERN ACCEPTANCE DECLARATION</strong></p>
<p style="margin:0 0 12px 0;">I, <strong>{{employee_name}}</strong>, accept this Internship Offer as <strong>{{employee_designation}}</strong> at <strong>{{company_name}}</strong> and agree to abide by all confidentiality, attendance, and conduct guidelines.</p>
<p style="margin:0;">Intern Signature: ___________________________ &nbsp;&nbsp;&nbsp; Date: ___________________</p>
</div>
HTML,

            'EMP_APPOINTMENT' => <<<'HTML'
<p>Dear <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}},</p>
<p>Further to your acceptance of our offer, we are delighted to confirm your formal appointment as <strong>{{employee_designation}}</strong>{{#if employee_department}} in <strong>{{employee_department}}</strong>{{/if}} effective from <strong>{{joining_date}}</strong>.</p>
<ul>
<li><strong>Employee ID:</strong> {{employee_id}}</li>
<li><strong>Joining Date:</strong> {{joining_date}}</li>
{{#if salary}}<li><strong>Compensation:</strong> {{salary}}</li>{{/if}}
{{#if reporting_manager}}<li><strong>Reporting Manager:</strong> {{reporting_manager}}</li>{{/if}}
</ul>
{{#if special_conditions}}<p><strong>Appointment Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Your employment shall be governed by the standard HR policies, NDA, and Code of Conduct of <strong>{{company_name}}</strong>.</p>
HTML,

            'EMP_RELIEVING', 'EMP_EXPERIENCE' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} was employed with <strong>{{company_name}}</strong> as <strong>{{employee_designation}}</strong>{{#if employee_department}} in the <strong>{{employee_department}}</strong> department{{/if}} from <strong>{{joining_date}}</strong>{{#if last_working_date}} to <strong>{{last_working_date}}</strong>{{/if}}{{#if experience_duration}} ({{experience_duration}}){{/if}}.</p>
<p>During their tenure with us, their conduct, professionalism, and performance were found to be sincere and satisfactory. They have been formally relieved from their duties after completing all handover formalities.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>We wish them all the very best in their future endeavors.</p>
HTML,

            'EMP_SALARY_CERT' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} is a bonafide employee of <strong>{{company_name}}</strong> holding the designation of <strong>{{employee_designation}}</strong>{{#if employee_department}} ({{employee_department}}){{/if}} since <strong>{{joining_date}}</strong>.</p>
{{#if salary}}<p>Their current gross monthly remuneration is <strong>{{salary}}</strong>.</p>{{/if}}
<p>This certificate is issued at the request of the employee for official verification purposes only.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            'INT_COMPLETION', 'INT_EXPERIENCE', 'INT_APPRECIATION', 'TRN_CERTIFICATE', 'TRN_COMPLETION' => <<<'HTML'
<p>For successfully completing the <strong>{{employee_designation}}</strong> Program under RS OrangeTech{{#if internship_start_date}} from <strong>{{internship_start_date}}</strong>{{/if}}{{#if internship_end_date}} to <strong>{{internship_end_date}}</strong>{{/if}}{{#if internship_duration}} ({{internship_duration}}){{/if}}.</p>
<p>{{#if training_domain}}During this program, they demonstrated strong <strong>{{training_domain}}</strong> skills and contributed effectively to live projects through dedication, responsibility, and problem-solving ability.{{/if}}{{#unless training_domain}}During this program, they demonstrated strong technical skills and contributed effectively to live projects through dedication, responsibility, and problem-solving ability.{{/unless}}</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            default => $this->genericCorporateBody($name, $scope),
        };
    }

    private function genericCorporateBody(string $name, string $scope): string
    {
        if (in_array($scope, ['intern', 'trainee', 'intern_trainee'], true)) {
            return <<<HTML
<p>Dear <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}},</p>
<p>This official <strong>{$name}</strong> is issued by <strong>{{company_name}}</strong> regarding your engagement as <strong>{{employee_designation}}</strong>{{#if employee_department}} ({{employee_department}}){{/if}}.</p>
<ul>
{{#if internship_start_date}}<li><strong>Program Start Date:</strong> {{internship_start_date}}</li>{{/if}}
{{#if internship_end_date}}<li><strong>Program End Date:</strong> {{internship_end_date}}</li>{{/if}}
{{#if internship_duration}}<li><strong>Duration:</strong> {{internship_duration}}</li>{{/if}}
{{#if stipend}}<li><strong>Stipend:</strong> {{stipend}}</li>{{/if}}
{{#if reporting_manager}}<li><strong>Mentor / Manager:</strong> {{reporting_manager}}</li>{{/if}}
</ul>
{{#if special_conditions}}<p><strong>Details &amp; Conditions:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Issued on <strong>{{issue_date}}</strong> under reference <strong>{{document_number}}</strong>.</p>
HTML;
        }

        return <<<HTML
<p>Dear <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}},</p>
<p>With reference to company records at <strong>{{company_name}}</strong>, this official <strong>{$name}</strong> is issued in connection with your role as <strong>{{employee_designation}}</strong>{{#if employee_department}} in the <strong>{{employee_department}}</strong> department{{/if}}.</p>
<ul>
{{#if joining_date}}<li><strong>Joining Date:</strong> {{joining_date}}</li>{{/if}}
{{#if effective_date}}<li><strong>Effective Date:</strong> {{effective_date}}</li>{{/if}}
{{#if reporting_manager}}<li><strong>Reporting Manager:</strong> {{reporting_manager}}</li>{{/if}}
</ul>
{{#if special_conditions}}<p><strong>Terms / Specifics:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Issued on <strong>{{issue_date}}</strong> under reference <strong>{{document_number}}</strong>.</p>
HTML;
    }

    /**
     * @return array<int, string>
     */
    private function optionalFieldsFor(string $code, string $scope): array
    {
        if (in_array($scope, ['intern', 'trainee', 'intern_trainee'], true)) {
            return [
                'internship_start_date',
                'internship_end_date',
                'internship_duration',
                'stipend',
                'training_domain',
                'college_institution',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ];
        }

        return match ($code) {
            'EMP_OFFER' => [
                'employment_type',
                'work_location',
                'joining_date',
                'probation_period',
                'working_days',
                'working_hours',
                'acceptance_deadline',
                'salary_presentation',
                'monthly_salary',
                'annual_ctc',
                'basic_salary',
                'hra',
                'allowances',
                'deductions',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ],
            'EMP_RELIEVING', 'EMP_EXPERIENCE', 'EMP_SERVICE_CERT', 'EMP_RESIGNATION_ACC', 'EMP_TERMINATION', 'EMP_FNF' => [
                'joining_date',
                'last_working_date',
                'experience_duration',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ],
            default => [
                'joining_date',
                'effective_date',
                'salary',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ],
        };
    }
}
