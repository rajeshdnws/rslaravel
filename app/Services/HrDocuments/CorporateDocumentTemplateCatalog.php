<?php

namespace App\Services\HrDocuments;

class CorporateDocumentTemplateCatalog
{
    use CorporateInternAndGeneralTemplates;

    public static function subjectFor(string $code, string $name): string
    {
        return match ($code) {
            'EMP_OFFER' => 'Offer of Employment — {{designation}} ({{employee_name}})',
            'EMP_APPOINTMENT' => 'Letter of Appointment — {{designation}} ({{employee_name}})',
            'EMP_AGREEMENT' => 'Employment Agreement — {{designation}} ({{employee_name}})',
            'EMP_JOINING' => 'Employee Joining Letter — {{designation}} ({{employee_name}})',
            'EMP_WELCOME' => 'Welcome to RS ORANGETECH — {{employee_name}}',
            'EMP_NDA' => 'Non-Disclosure Agreement (NDA) — {{employee_name}}',
            'EMP_COC' => 'Code of Conduct Declaration — {{employee_name}}',
            'EMP_CONFIRMATION' => 'Confirmation Letter — {{designation}} ({{employee_name}})',
            'EMP_SALARY_REVISION' => 'Salary Revision Letter — {{employee_name}} ({{employee_id}})',
            'EMP_PROMOTION' => 'Promotion Letter — {{designation}} ({{employee_name}})',
            'EMP_TRANSFER' => 'Department / Location Transfer Letter — {{employee_name}}',
            'EMP_WARNING' => 'Disciplinary Warning Letter — {{employee_name}}',
            'EMP_SHOW_CAUSE' => 'Show Cause Notice — {{employee_name}}',
            'EMP_PIP' => 'Performance Improvement Plan (PIP) — {{employee_name}}',
            'EMP_RESIGNATION_ACC' => 'Resignation Acceptance Letter — {{employee_name}}',
            'EMP_RELIEVING' => 'Relieving Letter — {{employee_name}}',
            'EMP_EXPERIENCE' => 'Experience Certificate — {{employee_name}}',
            'EMP_SALARY_CERT' => 'Salary Certificate — {{employee_name}}',
            'EMP_VERIFICATION' => 'Employment Verification Letter — {{employee_name}}',
            'EMP_NOC' => 'No Objection Certificate (NOC) — {{employee_name}}',
            'EMP_TERMINATION' => 'Termination of Employment Notice — {{employee_name}}',
            'EMP_FNF' => 'Full & Final Settlement Statement — {{employee_name}}',
            'EMP_APPRECIATION' => 'Letter of Appreciation — {{employee_name}}',
            'EMP_SERVICE_CERT' => 'Service Certificate — {{employee_name}}',
            'TRN_APPOINTMENT' => 'Trainee Appointment Letter — {{designation}} ({{employee_name}})',
            'INT_OFFER' => 'Internship Offer Letter — {{designation}} ({{employee_name}})',
            'INT_AGREEMENT' => 'Internship Agreement — {{designation}} ({{employee_name}})',
            'INT_JOINING' => 'Internship Joining Letter — {{designation}} ({{employee_name}})',
            'INT_WELCOME' => 'Internship Welcome Letter — {{employee_name}}',
            'INT_EXTENSION' => 'Internship Extension Letter — {{employee_name}}',
            'INT_STIPEND' => 'Internship Stipend Letter — {{employee_name}}',
            'INT_RECOMMENDATION' => 'Internship Letter of Recommendation — {{employee_name}}',
            'INT_PROJECT_ASSIGN' => 'Internship Project Assignment Letter — {{designation}} ({{employee_name}})',
            'INT_EVALUATION' => 'Internship Evaluation Report — {{employee_name}}',
            'INT_NOC' => 'Internship No Objection Certificate (NOC) — {{employee_name}}',
            'INT_TERMINATION' => 'Internship Termination Notice — {{employee_name}}',
            'INT_COMPLETION' => 'Certificate Of Internship',
            'INT_EXPERIENCE' => 'Internship Experience Certificate',
            'INT_APPRECIATION' => 'Certificate Of Appreciation',
            'TRN_CERTIFICATE', 'TRN_COMPLETION' => 'Certificate Of Training',
            default => $name.' — {{employee_name}}',
        };
    }

    public static function bodyHtmlFor(string $code): ?string
    {
        return static::employeeAndTraineeBody($code)
            ?? static::internshipBody($code)
            ?? static::generalBody($code);
    }

    /**
     * Upgrade detection markers and release notes for portrait corporate templates.
     *
     * @return array{marker: string, notes: string}|null
     */
    public static function upgradeSpecFor(string $code): ?array
    {
        return match ($code) {
            'EMP_OFFER' => ['marker' => 'will not be withheld solely due to pending', 'notes' => 'Offer Letter Final Policy, Statutory F&F & 4-Page Layout Upgrade'],
            'EMP_APPOINTMENT' => ['marker' => 'EMPLOYEE APPOINTMENT ACKNOWLEDGEMENT', 'notes' => 'Appointment Letter Corporate Template Enhancement (V2.0)'],
            'TRN_APPOINTMENT' => ['marker' => 'TRAINEE APPOINTMENT ACKNOWLEDGEMENT', 'notes' => 'Trainee Appointment Letter Corporate Template Enhancement (V2.0)'],
            'INT_OFFER' => ['marker' => 'INTERNSHIP OFFER ACCEPTANCE DECLARATION', 'notes' => 'Internship Offer Letter Corporate Template Enhancement (V2.0)'],
            'INT_JOINING' => ['marker' => 'INTERN JOINING &amp; ONBOARDING ACKNOWLEDGEMENT', 'notes' => 'Internship Joining Letter Corporate Template Enhancement (V2.0)'],
            'INT_PROJECT_ASSIGN' => ['marker' => 'PROJECT ASSIGNMENT ACKNOWLEDGEMENT', 'notes' => 'Internship Project Assignment Letter Corporate Template Enhancement (V2.0)'],
            'EMP_AGREEMENT' => ['marker' => 'EMPLOYMENT AGREEMENT EXECUTION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_JOINING' => ['marker' => 'EMPLOYEE JOINING ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_WELCOME' => ['marker' => 'Your First-Week Onboarding Snapshot', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_NDA' => ['marker' => 'EMPLOYEE NDA EXECUTION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_COC' => ['marker' => 'CODE OF CONDUCT COMPLIANCE DECLARATION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_CONFIRMATION' => ['marker' => 'EMPLOYEE CONFIRMATION ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_SALARY_REVISION' => ['marker' => 'SALARY REVISION ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_PROMOTION' => ['marker' => 'PROMOTION ACCEPTANCE ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_TRANSFER' => ['marker' => 'TRANSFER ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_WARNING' => ['marker' => 'WARNING NOTICE RECEIPT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_SHOW_CAUSE' => ['marker' => 'SHOW CAUSE NOTICE RECEIPT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_PIP' => ['marker' => 'PIP ACCEPTANCE &amp; REVIEW SIGN-OFF', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_RESIGNATION_ACC' => ['marker' => 'Resignation &amp; Exit Settlement Summary', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_RELIEVING' => ['marker' => 'Formal Relieving Summary', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_EXPERIENCE' => ['marker' => 'Service Experience Record', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_SALARY_CERT' => ['marker' => 'Certified Monthly &amp; Annual Compensation Summary', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_VERIFICATION' => ['marker' => 'Bonafide Employment Verification Particulars', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_NOC' => ['marker' => 'Subject: No Objection Certificate (NOC)', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_TERMINATION' => ['marker' => 'TERMINATION NOTICE ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_FNF' => ['marker' => 'FULL &amp; FINAL SETTLEMENT RECEIPT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_APPRECIATION' => ['marker' => 'Subject: Official Letter of Appreciation', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'EMP_SERVICE_CERT' => ['marker' => 'Certified Corporate Service Record', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_AGREEMENT' => ['marker' => 'INTERNSHIP AGREEMENT EXECUTION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_WELCOME' => ['marker' => 'Your First-Week Onboarding Snapshot', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_EXTENSION' => ['marker' => 'INTERNSHIP EXTENSION ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_STIPEND' => ['marker' => 'Stipend &amp; Program Particulars', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_RECOMMENDATION' => ['marker' => 'Subject: Letter of Recommendation', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_EVALUATION' => ['marker' => 'MENTOR &amp; INTERN REVIEW SIGN-OFF', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_NOC' => ['marker' => 'Subject: No Objection Certificate (NOC)', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'INT_TERMINATION' => ['marker' => 'TERMINATION NOTICE RECEIPT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_EMP_VERIFICATION' => ['marker' => 'Subject: Employee Verification Letter', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_BANK_VERIFICATION' => ['marker' => 'Subject: Employee Verification Request for Salary Bank Account', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_DOC_SUBMISSION' => ['marker' => 'Mandatory HR &amp; KYC Document Submission Notice', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_LEAVE_APPROVAL' => ['marker' => 'Official Leave Approval Notification', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_WFH_APPROVAL' => ['marker' => 'Conditional Work From Home (WFH) Authorization', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_TRAVEL_AUTH' => ['marker' => 'Official Business Travel Authorization', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_ASSET_HANDOVER' => ['marker' => 'ASSET RECEIPT &amp; CUSTODY ACKNOWLEDGEMENT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_PROPERTY_RETURN' => ['marker' => 'PROPERTY RETURN &amp; CLEARANCE CONFIRMATION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_CONFIDENTIALITY' => ['marker' => 'CONFIDENTIALITY UNDERTAKING', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_POLICY_ACCEPTANCE' => ['marker' => 'POLICY ACCEPTANCE DECLARATION', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_UNDERTAKING' => ['marker' => 'EMPLOYEE UNDERTAKING SIGNATURE', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            'GEN_ATTENDANCE_NOTICE' => ['marker' => 'CLARIFICATION NOTICE RECEIPT', 'notes' => 'Full Corporate Template Suite Upgrade (V2.0)'],
            default => null,
        };
    }

    /**
     * @return array<int, string>
     */
    public static function optionalFieldsFor(string $code, string $scope): array
    {
        if (in_array($scope, ['intern', 'trainee', 'intern_trainee'], true)) {
            return [
                'joining_date',
                'effective_date',
                'internship_start_date',
                'internship_end_date',
                'internship_duration',
                'stipend',
                'training_domain',
                'college_institution',
                'reporting_manager',
                'acceptance_deadline',
                'work_location',
                'special_conditions',
                'additional_remarks',
            ];
        }

        return match ($code) {
            'EMP_OFFER', 'EMP_APPOINTMENT', 'EMP_AGREEMENT', 'EMP_SALARY_REVISION', 'EMP_PROMOTION', 'EMP_SALARY_CERT' => [
                'employment_type',
                'work_location',
                'joining_date',
                'effective_date',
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
            'EMP_RELIEVING', 'EMP_EXPERIENCE', 'EMP_SERVICE_CERT', 'EMP_RESIGNATION_ACC', 'EMP_TERMINATION', 'EMP_FNF', 'GEN_PROPERTY_RETURN' => [
                'joining_date',
                'effective_date',
                'last_working_date',
                'experience_duration',
                'salary',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ],
            default => [
                'joining_date',
                'effective_date',
                'acceptance_deadline',
                'work_location',
                'salary',
                'reporting_manager',
                'special_conditions',
                'additional_remarks',
            ],
        };
    }

    private static function addresseeBlock(string $idLabel = 'Employee ID'): string
    {
        return <<<HTML
<div style="margin-bottom:8px;">
<p style="margin:0;"><strong>To,</strong></p>
<p style="margin:0;"><strong>{{employee_name}}</strong>{{#if employee_id}} ({$idLabel}: <strong>{{employee_id}}</strong>){{/if}}</p>
{{#if employee_address}}<p style="margin:0;">{{employee_address}}</p>{{/if}}
{{#if employee_email}}<p style="margin:0;">Email: {{employee_email}}{{#if employee_phone}} &nbsp;|&nbsp; Mobile: {{employee_phone}}{{/if}}</p>{{/if}}
{{#unless employee_email}}{{#if employee_phone}}<p style="margin:0;">Mobile: {{employee_phone}}</p>{{/if}}{{/unless}}
</div>

HTML;
    }

    /**
     * @param  array<int, array{0: string, 1: string, 2: string, 3: string}>  $rows
     */
    private static function twoColSummaryTable(array $rows): string
    {
        $html = "<table>\n<tbody>\n";
        foreach ($rows as $idx => $row) {
            $widths = $idx === 0
                ? [' style="width:23%; font-weight:700;"', ' style="width:26%;"', ' style="width:22%; font-weight:700;"', ' style="width:29%;"']
                : [' style="font-weight:700;"', '', ' style="font-weight:700;"', ''];
            $html .= "<tr><td{$widths[0]}>{$row[0]}</td><td{$widths[1]}>{$row[1]}</td><td{$widths[2]}>{$row[2]}</td><td{$widths[3]}>{$row[3]}</td></tr>\n";
        }
        $html .= "</tbody>\n</table>";

        return $html;
    }

    private static function acknowledgementBox(
        string $title,
        string $statementHtml,
        string $leftSigLabel = 'Employee Signature',
        string $rightLabel = 'Date'
    ): string {
        return <<<HTML

<div style="margin-top:6px; padding:8px 10px; border:1px solid #CBD5E1; background:#F8FAFC; page-break-inside:avoid;">
<p style="margin:0 0 4px 0;"><strong>{$title}</strong></p>
<p style="margin:0 0 5px 0;">{$statementHtml}</p>
<table style="width:100%; border-collapse:collapse; margin:0; font-size:8.6pt;">
<tr>
<td style="border:none; padding:2px 0; width:55%; white-space:nowrap;">{$leftSigLabel}: ____________________</td>
<td style="border:none; padding:2px 0; width:45%; text-align:right; white-space:nowrap;">{$rightLabel}: _______________</td>
</tr>
</table>
</div>
HTML;
    }

    private static function employeeAndTraineeBody(string $code): ?string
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

            'EMP_APPOINTMENT' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Letter of Appointment — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Further to your acceptance of our Offer of Employment and completion of onboarding formalities, <strong>{{company_name}}</strong> is pleased to formally appoint you as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}{{#if joining_date}}, effective from <strong>{{joining_date}}</strong>{{/if}}.</p>
<p>This Appointment Letter supersedes prior verbal discussions and sets out the formal terms, compensation particulars, statutory policies, and service conditions governing your employment with <strong>{{company_name}}</strong>:</p>

<h3>1. Appointment &amp; Employment Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned on Onboarding{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Employment Type', '{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Full Time{{/unless}}', 'Date of Appointment', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}'],
                    ['Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Head{{/unless}}', 'Reporting Department', '{{#if reporting_department}}{{reporting_department}}{{/if}}{{#unless reporting_department}}{{department}}{{/unless}}'],
                    ['Working Days', '{{working_days}}', 'Weekly Off', '{{weekly_off}}'],
                    ['Working Hours', '{{working_hours}}', 'Probation Period', '{{probation_period}}'],
                    ['Notice Period', '{{notice_period}} (Post-Confirmation)', 'Place of Posting', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Compensation &amp; Statutory Salary Structure</h3>
{{#if annual_ctc}}<p>Your annualized Cost to Company (CTC) is <strong>{{annual_ctc}}</strong>{{#if monthly_ctc}} (Monthly CTC: <strong>{{monthly_ctc}}</strong>){{/if}}. Your Gross Monthly Salary is <strong>{{monthly_salary}}</strong>{{#if net_take_home}}, with an estimated Monthly Net Take-Home Pay of <strong>{{net_take_home}}</strong>{{/if}}, subject to applicable statutory deductions under Indian law (such as EPF, ESI, Professional Tax, and Income Tax / TDS wherever applicable).</p>{{/if}}
{{#unless annual_ctc}}<p>Your monthly remuneration, statutory deductions (EPF, ESI, Professional Tax, and TDS wherever applicable), and salary disbursement schedule shall strictly follow your approved Payroll Salary Structure recorded with Human Resources.</p>{{/unless}}
{{#if salary_structure}}{{salary_structure}}{{/if}}
<p>Salary is disbursed on a monthly cycle via bank transfer to your verified bank account. Increments and performance bonuses are reviewed periodically at management discretion based on individual deliverables and company milestones.</p>

<h3>3. Probation, Performance Evaluation &amp; Confirmation</h3>
<p>You shall serve a probation period of <strong>{{probation_period}}</strong> from your date of joining, during which your technical performance, conduct, and attendance will be periodically evaluated. <strong>{{company_name}}</strong> reserves the right to extend probation in writing based on business or performance needs. Confirmation of employment is <strong>never automatic</strong> and takes effect only upon issuance of a formal written Confirmation Letter by Human Resources.</p>

<h3>4. Working Hours, Attendance, Holidays &amp; Leave Policy</h3>
<p>Your work schedule follows <strong>{{working_days}}</strong> from <strong>{{working_hours}}</strong> (inclusive of {{lunch_break_timings}}), with weekly off on <strong>{{weekly_off}}</strong>. Daily attendance check-ins, accurate timesheet updates, and prior Manager/HR leave approval are mandatory.</p>
<p><strong>Leave &amp; Remote Work Policy:</strong> Paid leave entitlements follow configured HR policy ({{leave_policy_summary}}) along with the official annual holiday calendar. {{remote_work_policy}}</p>

<h3>5. Roles &amp; Core Responsibilities</h3>
<p>In your capacity as <strong>{{designation}}</strong>, you shall faithfully execute all assigned duties including:</p>
{{role_responsibilities}}
<p>Management may reasonably modify project assignments, reporting lines, shift schedules, or work location based on operational requirements.</p>

<h3>6. Confidentiality, Intellectual Property, Security &amp; Conduct</h3>
<p><strong>Confidentiality &amp; Information Security:</strong> You shall protect all proprietary source code, client databases, credentials, commercial proposals, and internal records during employment and indefinitely thereafter. All company policies, Code of Conduct, Information Security Guidelines, and Conflict of Interest rules apply throughout service.</p>
<p><strong>Intellectual Property &amp; Pre-Existing IP:</strong> Work product, software, architectures, and deliverables created during employment or using company assets belong solely to <strong>{{company_name}}</strong>. Unrelated pre-existing personal intellectual property owned prior to joining or independent personal projects developed purely on personal time without company resources or competing overlap are excluded.</p>

<h3>7. Notice Period, Termination &amp; Full and Final Settlement</h3>
<p>Post-confirmation, separation by either party requires <strong>{{notice_period}}</strong> written notice; during probation, a notice period of <strong>{{probation_notice_period}}</strong> applies (subject to company buyout/waiver rules). Upon separation, undisputed earned wages and statutory dues shall be settled within statutory Indian timelines and will not be withheld solely due to pending administrative handover formalities, while completion of knowledge transfer, hardware/ID return, and no-dues clearance remains mandatory prior to issuing your Relieving Letter and Experience Certificate.</p>
{{#if special_conditions}}<p><strong>Special Appointment Conditions:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Notes:</strong><br>{{additional_remarks}}</p>{{/if}}

<h3>8. Governing Law &amp; Compliance</h3>
<p>You are responsible for keeping your KYC, PAN, Aadhaar, bank account, and address details up to date on the Employee Portal. This appointment is governed by the laws of India and subject to jurisdiction at Gautam Buddha Nagar, Uttar Pradesh.</p>
HTML
                .static::acknowledgementBox(
                    'EMPLOYEE APPOINTMENT ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge receipt of Appointment Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) for the role of <strong>{{designation}}</strong> with <strong>{{company_name}}</strong> and accept all terms and policies stated herein.'
                ),

            'EMP_AGREEMENT' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Employment Agreement — {{designation}}</strong></p>
<p>This Employment Agreement ("Agreement") is made on <strong>{{issue_date}}</strong> by and between <strong>{{company_name}}</strong> ("Employer") and <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} ("Employee").</p>

<h3>1. Term, Designation &amp; Scope of Employment</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned at Onboarding{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Commencement Date', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}', 'Employment Type', '{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Full Time{{/unless}}'],
                    ['Probation Period', '{{probation_period}}', 'Notice Period', '{{notice_period}} (Confirmed) / {{probation_notice_period}} (Probation)'],
                    ['Work Schedule', '{{working_days}} ({{working_hours}})', 'Primary Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'
<p>The Employee agrees to devote their full working time, skill, and attention to executing duties as <strong>{{designation}}</strong> under <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Management{{/unless}}</strong>, and shall not engage in competing commercial work without prior written Employer consent.</p>

<h3>2. Remuneration &amp; Statutory Compliance</h3>
{{#if annual_ctc}}<p>Annualized CTC: <strong>{{annual_ctc}}</strong> (Gross Monthly: <strong>{{monthly_salary}}</strong>{{#if net_take_home}}, Estimated Net: <strong>{{net_take_home}}</strong>{{/if}}). Statutory deductions (EPF, ESI, PT, TDS) apply strictly per Indian law.</p>{{/if}}
{{#if salary_structure}}{{salary_structure}}{{/if}}

<h3>3. Confidentiality, Intellectual Property &amp; Lawful Non-Solicitation</h3>
<p>All source code, technical architectures, client lists, databases, pricing, and business secrets remain strictly confidential indefinitely. Work product created using Employer time or resources belongs exclusively to <strong>{{company_name}}</strong>, excluding unrelated pre-existing personal IP created on personal time without Company assets. During service and for 12 months post-separation, Employee shall not directly solicit active clients or employees of the Company.</p>

<h3>4. Separation, Notice, Settlement &amp; Governing Law</h3>
<p>Separation follows written notice of <strong>{{notice_period}}</strong> post-confirmation or <strong>{{probation_notice_period}}</strong> during probation. Undisputed earned wages and statutory dues shall be settled strictly within statutory timelines under Indian law and will not be withheld solely due to pending administrative handover formalities. Complete hardware/ID/repository return is required for clearance. Governed by Indian law under jurisdiction of Gautam Buddha Nagar, Uttar Pradesh.</p>
{{#if special_conditions}}<p><strong>Special Covenants:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'EMPLOYMENT AGREEMENT EXECUTION',
                    'Signed and accepted by <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}} under Employment Agreement Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) with <strong>{{company_name}}</strong>.'
                ),

            'EMP_JOINING' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Employee Joining Confirmation Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>We are delighted to confirm that you have formally reported for duty and joined <strong>{{company_name}}</strong> as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}, effective <strong>{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}</strong>.</p>

<h3>1. Joining &amp; Onboarding Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned at Onboarding{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}', 'Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Head{{/unless}}'],
                    ['Work Schedule', '{{working_days}} ({{working_hours}})', 'Weekly Off', '{{weekly_off}}'],
                    ['Probation Period', '{{probation_period}}', 'Office Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Onboarding Checklists &amp; Portal Access</h3>
<ul>
<li><strong>Identity &amp; Payroll Setup:</strong> Kindly ensure Aadhaar, PAN, and bank proof are verified on your Employee Portal for timely payroll disbursement.</li>
<li><strong>Attendance &amp; Leave Discipline:</strong> Daily check-ins, accurate timesheet updates, and prior Manager/HR leave approval apply from Day 1 ({{leave_policy_summary}}).</li>
<li><strong>IT Access &amp; Confidentiality:</strong> All company emails, Git repositories, and equipment are governed by NDA, Information Security, and Code of Conduct guidelines.</li>
</ul>
{{#if special_conditions}}<p><strong>Joining Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'EMPLOYEE JOINING ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, confirm joining duty with <strong>{{company_name}}</strong> on <strong>{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}</strong> under Reference <strong>{{document_number}}</strong>.',
                    'Employee Signature',
                    'Joining Date'
                ),

            'EMP_WELCOME' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Welcome to RS ORANGETECH — {{employee_name}}!</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Welcome aboard! On behalf of the entire leadership and engineering team at <strong>{{company_name}}</strong>, we are thrilled to have you join us as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}.</p>

<h3>Your First-Week Onboarding Snapshot</h3>
HTML
                .static::twoColSummaryTable([
                    ['Team Member', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned at Induction{{/unless}}'],
                    ['Role &amp; Team', '{{designation}} / {{#if department}}{{department}}{{/if}}{{#unless department}}Core Team{{/unless}}', 'Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Lead{{/unless}}'],
                    ['Work Hours', '{{working_days}} ({{working_hours}})', 'Weekly Off', '{{weekly_off}}'],
                    ['HR Support', '{{company_email}} | hr@rsorangetech.com', 'Base Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>Getting Started at RS ORANGETECH</h3>
<ul>
<li><strong>Employee Portal:</strong> Log into <strong>/portal</strong> to manage KYC/bank details, attendance check-ins, leave requests, payslips, and HR letters.</li>
<li><strong>Induction &amp; Team Alignment:</strong> <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Your Manager{{/unless}}</strong> will walk you through team tools, coding/delivery workflows, and onboarding goals during your first week.</li>
<li><strong>Our Culture:</strong> We value ownership, clean engineering, transparent communication, and continuous growth.</li>
</ul>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Once again, a very warm welcome—we look forward to building remarkable products together!</p>
HTML,

            'EMP_NDA' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Employee Non-Disclosure &amp; Confidentiality Agreement (NDA)</strong></p>
<p>This Non-Disclosure Agreement ("NDA") is executed on <strong>{{issue_date}}</strong> by <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}}, engaged as <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}}, in favor of <strong>{{company_name}}</strong>.</p>

<h3>1. Definition of Confidential Information</h3>
<p>"Confidential Information" means all non-public technical, operational, client, and commercial assets of <strong>{{company_name}}</strong> or its clients, including source code, algorithms, database schemas, API keys, cloud credentials, UI/UX designs, pricing proposals, customer lists, HR/payroll records, and business strategies.</p>

<h3>2. Non-Disclosure, Security &amp; Standard Exclusions</h3>
<ul>
<li>The Employee shall hold all Confidential Information in strict confidence, use it solely for authorized Company duties, and never export code or client data to personal cloud drives, public repositories, or unauthorized third-party AI/external tools.</li>
<li>Confidentiality excludes information already lawfully in the public domain without breach, or disclosures strictly compelled by court order/statute (with prior written notice to HR where legally permissible).</li>
</ul>

<h3>3. Duration, Return of Materials &amp; Remedies</h3>
<p>Obligations under this NDA survive termination or resignation indefinitely for trade secrets and confidential client/proprietary information. Upon separation or management request, all hardware, copies, and credentials must be returned or permanently destroyed. Any breach entitles <strong>{{company_name}}</strong> to injunctive and legal remedies under Indian law.</p>
{{#if special_conditions}}<p><strong>Additional Confidentiality Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'EMPLOYEE NDA EXECUTION',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, agree to be legally bound by Non-Disclosure Agreement Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) with <strong>{{company_name}}</strong>.'
                ),

            'EMP_COC' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Corporate Code of Conduct &amp; Ethics Guidelines</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Every employee at <strong>{{company_name}}</strong> upholds professional integrity, mutual respect, and legal compliance. This Code of Conduct applies to your tenure as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}:</p>
<ol>
<li><strong>Respectful Workplace &amp; Zero Tolerance (POSH):</strong> Maintain professional courtesy; harassment, discrimination, or abusive conduct of any nature is strictly prohibited.</li>
<li><strong>Conflict of Interest &amp; Anti-Bribery:</strong> Never solicit gifts/kickbacks from clients or vendors, or hold competing engagements without written management disclosure.</li>
<li><strong>Information Security &amp; Data Privacy:</strong> Protect company laptops, passwords, source code, and client data; follow InfoSec policies at all times.</li>
<li><strong>Time, Attendance &amp; Honest Reporting:</strong> Observe work hours (<strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong>), log timesheets accurately, and follow prior leave approval protocols.</li>
<li><strong>Compliance Accountability:</strong> Violations may lead to formal warning, suspension, or disciplinary termination per HR policy.</li>
</ol>
{{#if special_conditions}}<p><strong>Departmental Compliance Notes:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'CODE OF CONDUCT COMPLIANCE DECLARATION',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge receipt of the RS ORANGETECH Code of Conduct (Ref <strong>{{document_number}}</strong>) and pledge full compliance.'
                ),

            'EMP_CONFIRMATION' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Employment Confirmation Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Further to successful completion of your <strong>{{probation_period}}</strong> probation period and a formal performance evaluation by <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your Reporting Manager{{/unless}}</strong> and Human Resources, <strong>{{company_name}}</strong> is pleased to confirm your regular employment as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}.</p>

<h3>1. Confirmation Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Confirmed Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Confirmation Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}'],
                    ['Post-Confirmation Notice', '{{notice_period}}', 'Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Head{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Confirmed Service Conditions</h3>
<p>Effective from your confirmation date, standard post-confirmation terms apply—including a mutual separation notice period of <strong>{{notice_period}}</strong> and full paid leave eligibility ({{leave_policy_summary}}) per company HR policy. {{#if annual_ctc}}Your current annualized CTC continues at <strong>{{annual_ctc}}</strong>. {{/if}}All other covenants from your Appointment Letter, NDA, and Code of Conduct remain unchanged. Congratulations on this milestone!</p>
{{#if special_conditions}}<p><strong>Additional Confirmation Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'EMPLOYEE CONFIRMATION ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge Confirmation Letter Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) with <strong>{{company_name}}</strong>.'
                ),

            'EMP_SALARY_REVISION' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Compensation &amp; Salary Revision Letter — Confidential</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>In recognition of your dedication, technical growth, and valuable contributions at <strong>{{company_name}}</strong>, management is pleased to revise your compensation package as <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}}, effective from <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.</p>

<h3>1. Revised Compensation Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Revision Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}'],
                    ['Revised Annual CTC', '{{#if annual_ctc}}<strong>{{annual_ctc}}</strong>{{/if}}{{#unless annual_ctc}}Per Structure Below{{/unless}}', 'Revised Monthly Gross', '{{#if monthly_salary}}{{monthly_salary}}{{/if}}{{#unless monthly_salary}}-{{/unless}}'],
                ])
                .<<<'HTML'
{{#if salary_structure}}{{salary_structure}}{{/if}}
<h3>2. Confidentiality &amp; Continuity of Terms</h3>
<p>Individual compensation particulars are strictly confidential between you and Human Resources. All other terms of your employment—including notice period (<strong>{{notice_period}}</strong>), NDA, and Code of Conduct—remain unchanged. We appreciate your continued excellence!</p>
{{#if special_conditions}}<p><strong>Revision Conditions / Bonus Notes:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'SALARY REVISION ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge revised compensation under Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.'
                ),

            'EMP_PROMOTION' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Official Promotion Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Congratulations! Based on your consistent high performance, leadership readiness, and sustained impact at <strong>{{company_name}}</strong>, management is delighted to promote you to the position of <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}, effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.</p>

<h3>1. Promotion &amp; Role Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Promoted Designation', '<strong>{{designation}}</strong>', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Promotion Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Leadership{{/unless}}'],
                ])
                .<<<'HTML'
{{#if annual_ctc}}<p>Along with this role elevation, your compensation stands revised to <strong>{{annual_ctc}}</strong> (Gross Monthly: <strong>{{monthly_salary}}</strong>{{#if net_take_home}}, Estimated Net: <strong>{{net_take_home}}</strong>{{/if}}).</p>{{/if}}
{{#if salary_structure}}{{salary_structure}}{{/if}}

<h3>2. Expanded Responsibilities</h3>
{{role_responsibilities}}
<p>All existing terms of employment, NDA, and Code of Conduct continue in full force. We wish you tremendous success in this elevated leadership role!</p>
{{#if special_conditions}}<p><strong>Special Promotion Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'PROMOTION ACCEPTANCE ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, gratefully accept promotion to <strong>{{designation}}</strong> under Reference <strong>{{document_number}}</strong> effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.'
                ),

            'EMP_TRANSFER' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Official Department / Location Transfer Order — {{employee_name}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>In view of operational requirements and organizational alignment at <strong>{{company_name}}</strong>, your posting/role stands formally transferred effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong> as per the particulars below:</p>

<h3>1. Transfer Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'New / Assigned Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Transfer Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'New Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Head{{/unless}}'],
                    ['New Place of Posting', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}', 'Work Schedule', '{{working_days}} ({{working_hours}})'],
                ])
                .<<<'HTML'

<h3>2. Handover &amp; Service Continuity</h3>
<p>Kindly complete pending task/knowledge handover in your current team before the transfer effective date and report to <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your new Reporting Manager{{/unless}}</strong>. Your past service tenure, salary structure, leave balances, and all service covenants remain completely uninterrupted.</p>
{{#if special_conditions}}<p><strong>Relocation / Role Transition Details:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'TRANSFER ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge Transfer Order Reference <strong>{{document_number}}</strong> effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.'
                ),

            'EMP_WARNING' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Formal HR Disciplinary Warning Letter — Confidential</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>This formal Warning Letter is issued by Human Resources at <strong>{{company_name}}</strong> regarding documented concerns observed in your role as <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}} under <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Management{{/unless}}</strong>.</p>
{{#if special_conditions}}<p><strong>Observed Violation / Concern Details:</strong><br>{{special_conditions}}</p>{{/if}}
{{#unless special_conditions}}<p><strong>Observed Violation / Concern Details:</strong><br>Repeated non-adherence to attendance discipline, project delivery deadlines, or workplace Code of Conduct guidelines despite prior verbal guidance.</p>{{/unless}}

<h3>Corrective Expectations &amp; Consequence of Recurrence</h3>
<p>You are expected to demonstrate immediate, measurable, and sustained improvement starting <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>, adhere strictly to work hours (<strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong>), and fulfill all managerial instructions. Please note that a copy of this warning is placed in your HR personnel file, and any recurrence or failure to improve may attract stricter disciplinary measures including a Performance Improvement Plan (PIP) or termination of employment.</p>
{{#if additional_remarks}}<p><strong>HR / Manager Follow-Up Schedule:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'WARNING NOTICE RECEIPT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge receipt of Warning Letter Reference <strong>{{document_number}}</strong> dated <strong>{{issue_date}}</strong>.'
                ),

            'EMP_SHOW_CAUSE' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Show Cause Notice — Explanation Required ({{document_number}})</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>It has come to the attention of Management and Human Resources at <strong>{{company_name}}</strong> that certain serious irregularities / policy breaches have been reported against you in your capacity as <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}}:</p>
{{#if special_conditions}}<p><strong>Statement of Alleged Incidents / Breach:</strong><br>{{special_conditions}}</p>{{/if}}
{{#unless special_conditions}}<p><strong>Statement of Alleged Incidents / Breach:</strong><br>Reported violation of Company Code of Conduct, Information Security Guidelines, or prolonged unauthorized absence without prior approval.</p>{{/unless}}

<h3>Opportunity to Submit Written Explanation</h3>
<p>In accordance with principles of natural justice, you are hereby directed to submit a detailed written explanation showing cause why disciplinary action should not be initiated against you, addressed to Human Resources (<strong>hr@rsorangetech.com</strong>) on or before <strong>{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}within 48 hours of receipt{{/unless}}</strong>. Failure to submit a satisfactory written response within the stipulated timeline will constrain Management to decide the matter based on available records.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'SHOW CAUSE NOTICE RECEIPT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge receipt of Show Cause Notice Reference <strong>{{document_number}}</strong> dated <strong>{{issue_date}}</strong>.'
                ),

            'EMP_PIP' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Structured Performance Improvement Plan (PIP) Notice</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>This Performance Improvement Plan (PIP) establishes a structured coaching and evaluation framework to help you meet the core performance standards expected for your role as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}.</p>

<h3>1. PIP Review Period &amp; Objectives</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['PIP Start Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'PIP Evaluation Deadline', '{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}30 Calendar Days from Start{{/unless}}'],
                    ['Reviewing Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Reporting Manager{{/unless}}', 'Review Cadence', 'Weekly Check-Ins with Manager &amp; HR'],
                ])
                .<<<'HTML'

<table>
<thead>
<tr><th style="width:32%;">Key Focus Area</th><th style="width:48%;">Required Performance Standard</th><th style="width:20%;">Target Status</th></tr>
</thead>
<tbody>
<tr><td><strong>Code / Task Delivery Quality</strong></td><td>Zero recurring defects, thorough testing &amp; PR review adherence</td><td>100% Compliance</td></tr>
<tr><td><strong>Sprint Timelines &amp; Ownership</strong></td><td>On-time milestone closure &amp; proactive blocker escalation</td><td>Consistent</td></tr>
<tr><td><strong>Attendance &amp; Communication</strong></td><td>Punctual check-ins, daily tracker updates &amp; documentation</td><td>Daily Compliance</td></tr>
</tbody>
</table>
{{#if special_conditions}}<p><strong>Specific KPIs &amp; Actionable Milestones:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>HR Support &amp; Outcome Clause:</strong><br>{{additional_remarks}}</p>{{/if}}
{{#unless additional_remarks}}<p><strong>Outcome:</strong> Consistent attainment of PIP targets results in successful closure; failure to meet required benchmarks within the PIP period may lead to further HR action including separation per company policy.</p>{{/unless}}
HTML
                .static::acknowledgementBox(
                    'PIP ACCEPTANCE &amp; REVIEW SIGN-OFF',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, have reviewed PIP Reference <strong>{{document_number}}</strong> and understand the performance expectations and review schedule.'
                ),

            'EMP_RESIGNATION_ACC' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Acceptance of Resignation &amp; Exit Formalities — {{employee_name}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>We acknowledge receipt of your resignation letter and confirm that <strong>{{company_name}}</strong> formally accepts your resignation from the position of <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}.</p>

<h3>Resignation &amp; Exit Settlement Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Relieving / Last Working Date', '{{#if last_working_date}}<strong>{{last_working_date}}</strong>{{/if}}{{#unless last_working_date}}End of Applicable Notice{{/unless}}'],
                    ['Applicable Notice Period', '{{notice_period}}', 'Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Head{{/unless}}'],
                ])
                .<<<'HTML'

<h3>Exit Handover, Assets &amp; Full and Final Settlement</h3>
<ul>
<li>Ensure thorough knowledge transfer, documentation, and repository handover to your manager prior to close of business on your Last Working Date.</li>
<li>Return all Company laptops, chargers, ID cards, keys, and confidential data for No-Dues Clearance.</li>
<li>Undisputed earned wages and statutory dues will be settled within statutory Indian timelines (and not withheld solely due to pending administrative formalities). Relieving Letter and Experience Certificate will be issued following exit clearance. Post-employment NDA obligations remain binding.</li>
</ul>
{{#if special_conditions}}<p><strong>Notice Waiver / Exit Notes:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            'EMP_RELIEVING' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Official Relieving Letter — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} was employed with <strong>{{company_name}}</strong> and is hereby formally relieved from duties effective close of business on <strong>{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{issue_date}}{{/unless}}</strong> following acceptance of resignation and completion of exit formalities.</p>

<h3>Formal Relieving Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Last Held Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Last Working Date', '{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{issue_date}}{{/unless}}'],
                    ['Total Tenure', '{{#if experience_duration}}{{experience_duration}}{{/if}}{{#unless experience_duration}}Per Service Records{{/unless}}', 'Exit Clearance Status', 'Handover &amp; Assets Cleared'],
                ])
                .<<<'HTML'
<p>During their association with <strong>{{company_name}}</strong>, their conduct was satisfactory. Post-employment confidentiality and NDA covenants regarding company and client intellectual property remain in effect. We thank them for their contributions and wish them success in future endeavors.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            'EMP_EXPERIENCE' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Official Work Experience Certificate — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} worked with <strong>{{company_name}}</strong> as a full-time professional in the capacity detailed below:</p>

<h3>Service Experience Record</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation Held', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Employment Type', '{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Full Time{{/unless}}', 'Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}'],
                    ['Last Working Date', '{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{issue_date}}{{/unless}}', 'Total Experience Duration', '{{#if experience_duration}}{{experience_duration}}{{/if}}{{#unless experience_duration}}Per Tenure Above{{/unless}}'],
                ])
                .<<<'HTML'
<p>During their tenure with us, <strong>{{employee_name}}</strong> demonstrated strong technical competence, sincerity, and teamwork, fulfilling responsibilities including:</p>
{{role_responsibilities}}
<p>Their character, professional conduct, and deliverables throughout service were found to be commendable. We wish them every success ahead.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            'EMP_SALARY_CERT' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Official Salary Certificate — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} is a bonafide employee of <strong>{{company_name}}</strong> serving as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> department{{/if}}{{#if joining_date}} since <strong>{{joining_date}}</strong>{{/if}}.</p>

<h3>Certified Monthly &amp; Annual Compensation Summary</h3>
{{#if annual_ctc}}<p>Their current approved Annual Cost to Company (CTC) is <strong>{{annual_ctc}}</strong> with a Gross Monthly Salary of <strong>{{monthly_salary}}</strong>{{#if net_take_home}} and estimated Monthly Net Take-Home Pay of <strong>{{net_take_home}}</strong>{{/if}}.</p>{{/if}}
{{#unless annual_ctc}}{{#if monthly_salary}}<p>Their current Gross Monthly Remuneration is <strong>{{monthly_salary}}</strong>.</p>{{/if}}{{/unless}}
{{#if salary_structure}}{{salary_structure}}{{/if}}
{{#if special_conditions}}<p><strong>Purpose / Certification Notes:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>This Salary Certificate is issued strictly at the request of the employee for official banking, visa, or verification purposes without creating financial guarantee on the Company. HR verification: <strong>hr@rsorangetech.com</strong>.</p>
HTML,

            'EMP_VERIFICATION' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Official Employment Verification Letter — {{employee_name}}</strong></p>
<p>This confirms from official HR records of <strong>{{company_name}}</strong> (CIN: U62012UP2025PTC222598) that <strong>{{employee_name}}</strong> is employed with our organization as follows:</p>

<h3>Bonafide Employment Verification Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Employment Status', 'Active / Confirmed Employee'],
                    ['Reporting Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Lead{{/unless}}', 'Work Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Verification Remarks / Reference:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Issued solely for legitimate background/institutional verification. Third-party agencies may verify this record at <strong>hr@rsorangetech.com</strong> or <strong>{{company_phone}}</strong>.</p>
HTML,

            'EMP_NOC' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: No Objection Certificate (NOC) — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} is employed with <strong>{{company_name}}</strong> as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}{{#if joining_date}} since <strong>{{joining_date}}</strong>{{/if}}.</p>
<p><strong>{{company_name}}</strong> has <strong>No Objection</strong> to {{employee_name}} {{#if special_conditions}}{{special_conditions}}{{/if}}{{#unless special_conditions}}applying for passport/visa renewal, domestic or international travel, or pursuing authorized part-time/academic examinations{{/unless}}, provided official work schedules (<strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong>), planned leave approvals, and confidentiality covenants remain unaffected.</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Issued strictly upon employee request without financial liability on <strong>{{company_name}}</strong>.</p>
HTML,

            'EMP_TERMINATION' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Formal Notice of Termination of Employment — {{document_number}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>This letter formally notifies you that your employment as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}} with <strong>{{company_name}}</strong> stands terminated effective close of business on <strong>{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}{{/unless}}</strong>.</p>
{{#if special_conditions}}<p><strong>Grounds / Separation Basis:</strong><br>{{special_conditions}}</p>{{/if}}

<h3>Mandatory Access Revocation, Asset Return &amp; Statutory Settlement</h3>
<ul>
<li>All Company IT systems, Git repositories, official email, VPN, and workspace credentials stand revoked effective immediately.</li>
<li>You are required to return all Company hardware, chargers, ID cards, and proprietary materials prior to final exit clearance.</li>
<li>Undisputed earned wages and statutory dues shall be processed and paid strictly within statutory Indian timelines and will not be withheld solely due to pending administrative handover formalities. Post-employment NDA/IP obligations remain binding.</li>
</ul>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'TERMINATION NOTICE ACKNOWLEDGEMENT',
                    'I acknowledge receipt of Termination Notice Reference <strong>{{document_number}}</strong> dated <strong>{{issue_date}}</strong>.'
                ),

            'EMP_FNF' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Full &amp; Final Settlement Statement — {{employee_name}} ({{employee_id}})</strong></p>
<p>This statement records the Full &amp; Final (F&amp;F) Separation Settlement computed by Finance &amp; HR at <strong>{{company_name}}</strong> for <strong>{{employee_name}}</strong>.</p>

<h3>1. Employee Separation Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Last Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Last Working Date', '{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{issue_date}}{{/unless}}'],
                    ['Total Tenure', '{{#if experience_duration}}{{experience_duration}}{{/if}}{{#unless experience_duration}}Per Service Record{{/unless}}', 'Reference Salary', '{{#if monthly_salary}}{{monthly_salary}}{{/if}}{{#unless monthly_salary}}Per Final Payroll{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Settlement Components &amp; Statutory Adjustments</h3>
<table>
<thead>
<tr><th style="width:43%;">Settlement Head</th><th style="width:57%;">Computation &amp; Payroll Basis</th></tr>
</thead>
<tbody>
<tr><td><strong>Earned Unpaid Salary (Up to LWD)</strong></td><td>Pro-rata gross wages for verified payable days up to LWD</td></tr>
<tr><td><strong>Leave Encashment / Gratuity</strong></td><td>Payable earned leave / statutory gratuity per Indian law (if eligible)</td></tr>
<tr><td><strong>Statutory Deductions (EPF/ESI/PT/TDS)</strong></td><td>Applicable statutory withholdings reconciled per Form 16 rules</td></tr>
<tr><td><strong>Approved Adjustments / Notice</strong></td><td>Verified salary advances or documented notice reconciliation</td></tr>
</tbody>
</table>
{{#if special_conditions}}<p><strong>Net Settlement Amount &amp; Payment Ref:</strong> {{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Clearance Note:</strong> {{additional_remarks}}</p>{{/if}}
<p>Undisputed statutory dues are disbursed within statutory Indian timelines via NEFT/IMPS to your verified bank account.</p>
HTML
                .static::acknowledgementBox(
                    'FULL &amp; FINAL SETTLEMENT RECEIPT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, confirm receipt and settlement of Full &amp; Final Statement Reference <strong>{{document_number}}</strong> in compliance with statutory terms.'
                ),

            'EMP_APPRECIATION' => static::addresseeBlock('Employee ID')
                .<<<'HTML'
<p><strong>Subject: Official Letter of Appreciation — Commendation for Outstanding Performance</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>On behalf of the Management and Engineering Leadership at <strong>{{company_name}}</strong>, it gives us immense pleasure to formally appreciate your exceptional dedication, ownership, and high-caliber contributions as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}.</p>
{{#if special_conditions}}<p><strong>Highlighted Milestones &amp; Impact:</strong><br>{{special_conditions}}</p>{{/if}}
{{#unless special_conditions}}<p>Your consistent commitment to code/delivery excellence, proactive problem solving, and collaborative attitude have significantly elevated project outcomes and inspired teammates across sprint cycles.</p>{{/unless}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>A copy of this Letter of Appreciation is archived permanently in your official HR commendation record. Keep shining and setting benchmarks at <strong>{{company_name}}</strong>!</p>
HTML,

            'EMP_SERVICE_CERT' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Official Certificate of Service — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} has rendered continuous service with <strong>{{company_name}}</strong> as per the official employment record summarized below:</p>

<h3>Certified Corporate Service Record</h3>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Service End / As On Date', '{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}Till Date ({{issue_date}}){{/unless}}'],
                    ['Service Duration', '{{#if experience_duration}}{{experience_duration}}{{/if}}{{#unless experience_duration}}Continuous Active Service{{/unless}}', 'Conduct &amp; Standing', 'Satisfactory &amp; Good Standing'],
                ])
                .<<<'HTML'
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>Issued on <strong>{{issue_date}}</strong> for official verification purposes. Enquiries may be directed to <strong>hr@rsorangetech.com</strong>.</p>
HTML,

            'TRN_APPOINTMENT' => static::addresseeBlock('Trainee ID')
                .<<<'HTML'
<p><strong>Subject: Trainee Appointment Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>With reference to your application and technical assessment, <strong>{{company_name}}</strong> is pleased to appoint you as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> team{{/if}}{{#if training_domain}} under the <strong>{{training_domain}}</strong> training track{{/if}}{{#if college_institution}} (Institution: <strong>{{college_institution}}</strong>){{/if}}.</p>
<p>This Trainee Appointment Letter outlines your structured training duration, stipend/allowance terms, mentorship, evaluation criteria, and confidentiality covenants:</p>

<h3>1. Trainee Program &amp; Appointment Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Trainee Name', '{{employee_name}}', 'Trainee / Emp ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}To be assigned on joining{{/unless}}'],
                    ['Appointed Role', '{{designation}}', 'Department / Track', '{{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{#if department}}{{department}}{{/if}}{{#unless department}}Trainee Program{{/unless}}{{/unless}}'],
                    ['Engagement Type', '{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Trainee{{/unless}}', 'Program Start Date', '{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}{{/unless}}'],
                    ['Expected End Date', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}Upon Final Assessment{{/unless}}', 'Training Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As per Training Plan{{/unless}}'],
                    ['Mentor / Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Technical Lead{{/unless}}', 'Monthly Stipend', '{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}{{#if monthly_salary}}{{monthly_salary}}{{/if}}{{#unless monthly_salary}}As per Program Terms{{/unless}}{{/unless}}'],
                    ['Working Days', '{{working_days}}', 'Weekly Off', '{{weekly_off}}'],
                    ['Training Hours', '{{working_hours}}', 'Training Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Training Scope, Deliverables &amp; Mentorship</h3>
<p>During your trainee engagement as <strong>{{designation}}</strong>, you will gain hands-on project exposure alongside our engineering and delivery teams. Your key deliverables include:</p>
{{role_responsibilities}}
<p>You shall actively participate in daily stand-ups, sprint reviews, code reviews, documentation, and mentor evaluations.</p>

<h3>3. Training Stipend / Compensation Terms</h3>
{{#if stipend}}<p>You will receive a monthly training stipend of <strong>{{stipend}}</strong> via bank transfer, subject to attendance compliance and monthly mentor sign-off.</p>{{/if}}
{{#if annual_ctc}}<p>Training compensation is structured at <strong>{{annual_ctc}}</strong> (Gross Monthly: <strong>{{monthly_salary}}</strong>{{#if net_take_home}}, Estimated Net: <strong>{{net_take_home}}</strong>{{/if}}), subject to applicable statutory rules.</p>{{/if}}
{{#if salary_structure}}{{salary_structure}}{{/if}}
{{#unless stipend}}{{#unless annual_ctc}}<p>Training stipend or allowances (if applicable) are governed by approved RS ORANGETECH HR training terms.</p>{{/unless}}{{/unless}}

<h3>4. Attendance, Conduct &amp; Leave Discipline</h3>
<p>Training runs <strong>{{working_days}}</strong> from <strong>{{working_hours}}</strong> ({{lunch_break_timings}}), with weekly off on <strong>{{weekly_off}}</strong>. Daily check-ins, task logs, prior Mentor/HR leave approval, and adherence to Company Code of Conduct and InfoSec Guidelines are mandatory. {{remote_work_policy}}</p>

<h3>5. Confidentiality, Data Security &amp; Intellectual Property</h3>
<p>You shall keep strictly confidential all proprietary code, APIs, client data, credentials, and documents accessed during and after training. Work product created during training or with company resources belongs exclusively to <strong>{{company_name}}</strong>; unrelated pre-existing personal/academic work created outside company resources is excluded.</p>

<h3>6. Evaluation, Certification &amp; Conversion Policy</h3>
<p>Progress is evaluated on technical skill, code quality, and teamwork. Upon successful completion and handover clearance, <strong>{{company_name}}</strong> will issue a <strong>Trainee Completion Certificate / Training Certificate</strong>. This engagement does <strong>not</strong> automatically guarantee permanent employment; any full-time conversion is strictly merit-based via a separate Offer and Appointment Letter.</p>

<h3>7. Notice Period, Separation &amp; Onboarding Documents</h3>
<p>Either party may conclude training with <strong>{{probation_notice_period}}</strong> written notice (or immediate termination for misconduct/breach). Earned undisputed stipend/dues shall be settled within statutory timelines and not withheld solely due to pending administrative handover formalities; asset return, access revocation, and repository handover remain mandatory before certificate issuance. Please submit self-attested Aadhaar, PAN, college/academic records, bank proof, and signed NDA before joining.</p>
{{#if special_conditions}}<p><strong>Special Training Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'TRAINEE APPOINTMENT ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, accept Trainee Appointment Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) as <strong>{{designation}}</strong> with <strong>{{company_name}}</strong> and agree to comply with all training, attendance, confidentiality, and conduct terms above.',
                    'Trainee Signature'
                ),

            default => null,
        };
    }
}
