<?php

namespace App\Services\HrDocuments;

trait CorporateInternAndGeneralTemplates
{
    private static function internshipBody(string $code): ?string
    {
        return match ($code) {
            'INT_OFFER' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Offer Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Following your application and technical evaluation, <strong>{{company_name}}</strong> is pleased to offer you an Internship position as <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> team{{/if}}{{#if training_domain}} under the <strong>{{training_domain}}</strong> track{{/if}}{{#if college_institution}} (Institution: <strong>{{college_institution}}</strong>){{/if}}.</p>

<h3>1. Internship Program Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}To be assigned on joining{{/unless}}'],
                    ['Internship Role', '{{designation}}', 'Training Track', '{{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{#if department}}{{department}}{{/if}}{{#unless department}}Internship &amp; Trainee Program{{/unless}}{{/unless}}'],
                    ['Start Date', '{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}As confirmed by HR{{/unless}}{{/unless}}', 'Expected End Date', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}Upon Completion{{/unless}}'],
                    ['Program Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As per Offer Schedule{{/unless}}', 'Monthly Stipend', '{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}Unpaid / Merit Basis (As Agreed){{/unless}}'],
                    ['Mentor / Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Technical Lead{{/unless}}', 'Weekly Off', '{{weekly_off}}'],
                    ['Working Days', '{{working_days}}', 'Working Hours', '{{working_hours}}'],
                    ['Institution', '{{#if college_institution}}{{college_institution}}{{/if}}{{#unless college_institution}}-{{/unless}}', 'Work Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Scope of Learning, Deliverables &amp; Mentorship</h3>
<p>During your internship as <strong>{{designation}}</strong>, you will gain practical project experience collaborating with our engineering teams. Your primary responsibilities include:</p>
{{role_responsibilities}}
<p>You will participate in daily stand-ups, peer code reviews, technical documentation, and milestone evaluations conducted by your assigned Mentor.</p>

<h3>3. Attendance, Work Schedule &amp; Stipend Policy</h3>
<p>Your schedule follows <strong>{{working_days}}</strong> from <strong>{{working_hours}}</strong> ({{lunch_break_timings}}), with weekly off on <strong>{{weekly_off}}</strong>. Daily attendance check-ins, accurate task logging, and prior Mentor/HR leave approval are mandatory. {{remote_work_policy}}</p>
{{#if stipend}}<p>You will receive a monthly stipend of <strong>{{stipend}}</strong> via bank transfer, subject to active attendance and monthly mentor sign-off.</p>{{/if}}

<h3>4. Confidentiality, Intellectual Property &amp; Conduct</h3>
<p>All source code, APIs, UI designs, databases, client information, and credentials accessed or developed during your internship or using company assets remain strictly confidential and the exclusive IP of <strong>{{company_name}}</strong>. Pre-existing personal or academic coursework created independently outside company resources is not transferred under this offer. You shall comply with Company Code of Conduct and InfoSec policies at all times.</p>

<h3>5. Completion Certificate, Separation &amp; Verification</h3>
<p>Upon completing the internship duration, evaluation, and repository/asset handover, <strong>{{company_name}}</strong> will issue an official <strong>Internship Completion Certificate</strong>. Either party may conclude the internship with <strong>{{probation_notice_period}}</strong> written notice (or immediate separation for misconduct/breach). Earned undisputed stipend shall be settled within statutory timelines and not withheld solely due to pending administrative formalities. Before joining, please submit Aadhaar, PAN, College ID/NOC, bank details (if stipend applies), and signed NDA.</p>
{{#if special_conditions}}<p><strong>Special Program Conditions:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
{{#if acceptance_deadline}}<p>This internship offer remains valid until <strong>{{acceptance_deadline}}</strong>. Please return a signed copy to <strong>{{company_email}}</strong>.</p>{{/if}}

<div style="margin-top:6px; padding:8px 10px; border:1px solid #CBD5E1; background:#F8FAFC; page-break-inside:avoid;">
<p style="margin:0 0 4px 0;"><strong>INTERNSHIP OFFER ACCEPTANCE DECLARATION</strong></p>
<p style="margin:0 0 5px 0;">I, <strong>{{employee_name}}</strong>, unconditionally accept Internship Offer Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) for the role of <strong>{{designation}}</strong> with <strong>{{company_name}}</strong> and agree to abide by all program, confidentiality, and conduct terms.</p>
<table style="width:100%; border-collapse:collapse; margin:0; font-size:8.6pt;">
<tr>
<td style="border:none; padding:2px 0; width:44%; white-space:nowrap;">Intern Signature: ____________________</td>
<td style="border:none; padding:2px 0; width:34%; white-space:nowrap;">Acceptance Date: ___________</td>
<td style="border:none; padding:2px 0; width:22%; text-align:right; white-space:nowrap;">Status: <strong>{{acceptance_status}}</strong></td>
</tr>
</table>
</div>
HTML,

            'INT_AGREEMENT' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Agreement — {{designation}}</strong></p>
<p>This Internship Agreement ("Agreement") is entered into on <strong>{{issue_date}}</strong> between <strong>{{company_name}}</strong> ("Company") and <strong>{{employee_name}}</strong>{{#if college_institution}} of <strong>{{college_institution}}</strong>{{/if}} ("Intern"), governing the structured internship program as <strong>{{designation}}</strong>.</p>

<h3>1. Internship Schedule &amp; Engagement Details</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned on Onboarding{{/unless}}'],
                    ['Role / Track', '{{designation}} ({{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{department}}{{/unless}})', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}Internship Program{{/unless}}'],
                    ['Effective Start Date', '{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{joining_date}}{{/unless}}', 'Completion Date', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}Upon Evaluation{{/unless}}'],
                    ['Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As Agreed{{/unless}}', 'Monthly Stipend', '{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}Per Approved Offer{{/unless}}'],
                    ['Mentor / Supervisor', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Lead{{/unless}}', 'Working Schedule', '{{working_days}} ({{working_hours}})'],
                ])
                .<<<'HTML'

<h3>2. Training Objectives, Mentorship &amp; Deliverables</h3>
<p>The Intern shall perform assigned technical tasks faithfully under mentor guidance, including:</p>
{{role_responsibilities}}

<h3>3. Confidentiality &amp; Intellectual Property Assignment</h3>
<p>All proprietary source code, APIs, UI components, databases, client datasets, and documentation created or accessed during the internship or with Company resources shall belong solely to <strong>{{company_name}}</strong>. Unrelated pre-existing academic or personal projects developed independently outside Company assets/confidential information remain excluded. NDA obligations survive completion or early termination of this Agreement.</p>

<h3>4. Attendance, Stipend, Termination &amp; Clearance</h3>
<p>Weekly holidays apply on <strong>{{weekly_off}}</strong>; planned absences require prior Mentor/HR approval. {{remote_work_policy}} {{#if stipend}}Monthly stipend of <strong>{{stipend}}</strong> is payable upon attendance compliance and mentor sign-off.{{/if}} Either party may terminate this Agreement with <strong>{{probation_notice_period}}</strong> written notice (immediate for breach/misconduct). Earned undisputed stipend shall be settled within statutory timelines; repository, hardware, and credential return are mandatory prior to issuing completion certificates. This Agreement does not constitute an obligation of permanent employment.</p>
{{#if special_conditions}}<p><strong>Special Agreement Covenants:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Notes:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'INTERNSHIP AGREEMENT EXECUTION',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, have read and execute Internship Agreement Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) with <strong>{{company_name}}</strong>.',
                    'Intern Signature'
                ),

            'INT_JOINING' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Joining Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>We are pleased to welcome you and formally confirm that you have joined <strong>{{company_name}}</strong> as an Intern in the capacity of <strong>{{designation}}</strong>{{#if department}} in the <strong>{{department}}</strong> team{{/if}}{{#if joining_date}}, effective from <strong>{{joining_date}}</strong>{{/if}}{{#if college_institution}} (Institution: <strong>{{college_institution}}</strong>){{/if}}.</p>

<h3>1. Internship Joining &amp; Onboarding Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned via HR Onboarding{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department / Track', '{{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{#if department}}{{department}}{{/if}}{{#unless department}}Internship Program{{/unless}}{{/unless}}'],
                    ['Reporting / Joining Date', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{issue_date}}{{/unless}}{{/unless}}', 'Expected End Date', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}Upon Program Completion{{/unless}}'],
                    ['Program Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As per Internship Schedule{{/unless}}', 'Monthly Stipend', '{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}As per Internship Offer{{/unless}}'],
                    ['Mentor / Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Technical Lead{{/unless}}', 'Weekly Off', '{{weekly_off}}'],
                    ['Working Days', '{{working_days}}', 'Working Hours', '{{working_hours}}'],
                    ['Institution', '{{#if college_institution}}{{college_institution}}{{/if}}{{#unless college_institution}}-{{/unless}}', 'Reporting Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Onboarding Confirmation &amp; System Access</h3>
<p>This letter confirms your reporting for duty and initiation of onboarding formalities with Human Resources, including identity/academic verification, Employee Portal activation, workspace/repository provisioning, and mentor alignment under <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your assigned Mentor{{/unless}}</strong>.</p>

<h3>3. Responsibilities, Mentorship &amp; Deliverables</h3>
<p>As <strong>{{designation}}</strong>, your core responsibilities during onboarding and project execution include:</p>
{{role_responsibilities}}
<p>You shall follow daily attendance check-ins, sprint task tracking, peer code reviews, and weekly progress check-ins with your Mentor.</p>

<h3>4. Work Schedule, Stipend &amp; Policies</h3>
<p>Official hours are <strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong> ({{lunch_break_timings}}), with weekly off on <strong>{{weekly_off}}</strong>. Planned leave requires prior Mentor/HR approval. {{remote_work_policy}} {{#if stipend}}Monthly stipend of <strong>{{stipend}}</strong> is processed subject to attendance and mentor sign-off.{{/if}}</p>

<h3>5. Confidentiality, Asset Custody &amp; Conduct</h3>
<p>From your joining date onwards, all company source code, client records, credentials, and documents must be kept strictly confidential, and company assets/repositories used exclusively for authorized work. Upon internship completion or early separation (with <strong>{{probation_notice_period}}</strong> notice), all hardware, IDs, and repository work must be handed over prior to issuing your completion certificate.</p>
{{#if special_conditions}}<p><strong>Special Joining Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'INTERN JOINING &amp; ONBOARDING ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, confirm joining <strong>{{company_name}}</strong> under Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) as <strong>{{designation}}</strong> and agree to comply with company onboarding, attendance, confidentiality, and conduct guidelines.',
                    'Intern Signature',
                    'Joining Date Confirmed'
                ),

            'INT_WELCOME' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Welcome to {{company_name}} — Internship Onboarding Note</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>A very warm welcome to <strong>{{company_name}}</strong>! We are delighted to have you join our <strong>{{#if department}}{{department}}{{/if}}{{#unless department}}Internship &amp; Trainee Program{{/unless}}</strong> team as <strong>{{designation}}</strong>{{#if training_domain}} on the <strong>{{training_domain}}</strong> track{{/if}}.</p>

<h3>1. Your First-Week Onboarding Snapshot</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned at Orientation{{/unless}}'],
                    ['Assigned Mentor', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Mentor{{/unless}}', 'Start Date', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{internship_start_date}}{{/unless}}'],
                    ['Working Schedule', '{{working_days}} ({{working_hours}})', 'Weekly Off', '{{weekly_off}}'],
                    ['HR Portal &amp; Helpdesk', '{{company_email}} / hr@rsorangetech.com', 'Office Address', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. What to Expect During Your Internship</h3>
<ul>
<li><strong>Orientation &amp; Environment Setup:</strong> Repository access, coding standards walkthrough, and ERP portal orientation (attendance check-in, timesheets, leave requests, and documents).</li>
<li><strong>Live Engineering Mentorship:</strong> Regular stand-ups, constructive code reviews, and hands-on module guidance from <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your Mentor{{/unless}}</strong>.</li>
<li><strong>Growth Mindset:</strong> Ask questions early, document learnings clearly, and treat every sprint deliverable with ownership and curiosity.</li>
</ul>
{{#if special_conditions}}<p><strong>Program Focus:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>We look forward to an inspiring and rewarding learning journey together at <strong>{{company_name}}</strong>!</p>
HTML,

            'INT_EXTENSION' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Extension Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>In appreciation of your learning progress and active project contributions at <strong>{{company_name}}</strong>, Human Resources and your supervising mentor are pleased to confirm the extension of your Internship as <strong>{{designation}}</strong>.</p>

<h3>1. Revised Internship Extension Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Role / Track', '{{designation}}{{#if training_domain}} ({{training_domain}}){{/if}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}Internship Program{{/unless}}'],
                    ['Original Start Date', '{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{joining_date}}{{/unless}}', 'Extension Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}'],
                    ['Revised End Date', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}As Notified by Mentor{{/unless}}', 'Extended / Total Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As Revised{{/unless}}'],
                    ['Monthly Stipend', '{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}Continues as Per Existing Terms{{/unless}}', 'Reporting Mentor', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Existing Mentor{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Continuation of Terms &amp; Evaluation</h3>
<p>All existing terms of your Internship Offer/Agreement—including working schedule (<strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong>), confidentiality, NDA, IP assignment, and InfoSec guidelines—shall remain in full force throughout the extended duration. Your final <strong>Internship Completion Certificate</strong> will reflect the full continuous internship period upon satisfactory project handover.</p>
{{#if special_conditions}}<p><strong>Extension Objectives / Milestones:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'INTERNSHIP EXTENSION ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, accept Internship Extension Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) up to <strong>{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}revised completion{{/unless}}</strong> on the stated terms.',
                    'Intern Signature'
                ),

            'INT_STIPEND' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Stipend Sanction &amp; Disbursement Letter</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>This letter formally confirms the monthly training stipend approved by <strong>{{company_name}}</strong> for your Internship engagement as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}}.</p>

<h3>1. Stipend &amp; Program Particulars</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Internship Role', '{{designation}}', 'Program Track', '{{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{department}}{{/unless}}'],
                    ['Program Period', '{{#if internship_start_date}}{{internship_start_date}}{{/if}} to {{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}Completion{{/unless}}', 'Effective From', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{issue_date}}{{/unless}}{{/unless}}'],
                    ['Approved Monthly Stipend', '{{#if stipend}}<strong>{{stipend}}</strong>{{/if}}{{#unless stipend}}{{#if monthly_salary}}<strong>{{monthly_salary}}</strong>{{/if}}{{#unless monthly_salary}}As per HR Sanction{{/unless}}{{/unless}}', 'Reporting Mentor', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Mentor{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Disbursement Terms &amp; Statutory Note</h3>
<ul>
<li>Stipend is credited monthly via bank transfer to your verified bank account recorded on the Employee Portal, subject to attendance verification and monthly mentor sign-off.</li>
<li>As an internship training stipend, standard employee payroll benefits/statutory provident fund are not automatically applicable unless required by statute or separate written engagement terms.</li>
<li>Please ensure your verified PAN, Aadhaar, and bank passbook/cancelled cheque are updated with HR for uninterrupted processing.</li>
</ul>
{{#if special_conditions}}<p><strong>Special Stipend Conditions:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML,

            'INT_PROJECT_ASSIGN' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Internship Project Assignment Letter — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>In continuation of your ongoing internship at <strong>{{company_name}}</strong>{{#if department}} in the <strong>{{department}}</strong> team{{/if}}, we are pleased to formally assign you to your live engineering/project track as <strong>{{designation}}</strong>{{#if training_domain}} focusing on <strong>{{training_domain}}</strong>{{/if}}.</p>

<h3>1. Project Allocation &amp; Supervision Summary</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}Assigned Intern{{/unless}}'],
                    ['Assigned Role', '{{designation}}', 'Domain / Tech Track', '{{#if training_domain}}{{training_domain}}{{/if}}{{#unless training_domain}}{{#if department}}{{department}}{{/if}}{{#unless department}}Software &amp; Delivery{{/unless}}{{/unless}}'],
                    ['Assignment Start Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{#if internship_start_date}}{{internship_start_date}}{{/if}}{{#unless internship_start_date}}{{issue_date}}{{/unless}}{{/unless}}', 'Target Completion', '{{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}End of Internship Cycle{{/unless}}'],
                    ['Allocation Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}As per Project Roadmap{{/unless}}', 'Reporting Department', '{{#if reporting_department}}{{reporting_department}}{{/if}}{{#unless reporting_department}}{{department}}{{/unless}}'],
                    ['Project Mentor / Lead', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Assigned Technical Lead{{/unless}}', 'Working Schedule', '{{working_days}} ({{working_hours}})'],
                    ['Institution', '{{#if college_institution}}{{college_institution}}{{/if}}{{#unless college_institution}}-{{/unless}}', 'Project Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'

<h3>2. Assigned Project Scope &amp; Key Deliverables</h3>
<p>Under the supervision of <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your assigned Project Mentor{{/unless}}</strong>, you will contribute to module design, implementation, testing, and documentation with these primary deliverables:</p>
{{role_responsibilities}}
{{#if special_conditions}}<p><strong>Assigned Project Details, Modules &amp; Milestones:</strong><br>{{special_conditions}}</p>{{/if}}

<h3>3. Sprint Cadence, Code Quality &amp; Reporting Protocol</h3>
<p>You are required to push clean commits to authorized company repositories only, follow coding standards and peer-review checklists, write verifiable tests where applicable, update daily task status on the ERP tracker, and participate in sprint demos and mentor reviews scheduled during <strong>{{working_days}}</strong> (<strong>{{working_hours}}</strong>).</p>

<h3>4. Client Data Privacy, Intellectual Property &amp; Repository Security</h3>
<p>All project source code, architecture diagrams, API keys, staging credentials, test datasets, and client specifications belong solely to <strong>{{company_name}}</strong>. Uploading company/client repositories or screenshots to personal GitHub accounts, public AI tools, external drives, or third-party platforms is strictly prohibited and constitutes a serious breach of your NDA.</p>

<h3>5. Evaluation &amp; Project Completion Sign-Off</h3>
<p>Your delivery quality, timely milestone closure, communication, and adherence to repository handover procedures will form the core basis of your <strong>Internship Evaluation Report</strong> and issuance of your <strong>Internship Completion Certificate</strong>. Any academic project report for <strong>{{#if college_institution}}{{college_institution}}{{/if}}{{#unless college_institution}}your institution{{/unless}}</strong> containing company references must receive prior Mentor/HR review.</p>
{{#if additional_remarks}}<p><strong>Mentor Instructions &amp; Notes:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'PROJECT ASSIGNMENT ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge Project Assignment Reference <strong>{{document_number}}</strong> (<strong>{{document_version}}</strong>) as <strong>{{designation}}</strong> with <strong>{{company_name}}</strong> and agree to uphold all delivery milestones, code quality, and information security rules.',
                    'Intern Signature'
                ),

            'INT_RECOMMENDATION' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Letter of Recommendation — {{employee_name}}</strong></p>
<p>I am delighted to write this Letter of Recommendation on behalf of <strong>{{company_name}}</strong> for <strong>{{employee_name}}</strong>{{#if employee_id}} (Intern ID: <strong>{{employee_id}}</strong>){{/if}}{{#if college_institution}} of <strong>{{college_institution}}</strong>{{/if}}, who completed an internship with our organization as <strong>{{designation}}</strong>{{#if training_domain}} specializing in <strong>{{training_domain}}</strong>{{/if}}{{#if internship_start_date}} from <strong>{{internship_start_date}}</strong>{{#if internship_end_date}} to <strong>{{internship_end_date}}</strong>{{/if}}{{/if}}{{#if internship_duration}} ({{internship_duration}}){{/if}}.</p>
<p>Working closely under the mentorship of <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}our Engineering Leadership Team{{/unless}}</strong>, {{employee_name}} demonstrated commendable technical aptitude, eagerness to learn, clean problem-solving skills, and consistent ownership of assigned production/staging modules. Key technical contributions included:</p>
{{role_responsibilities}}
<p>Throughout their tenure, {{employee_name}} exhibited strong communication, discipline, openness to feedback during code reviews, and collaborative spirit within cross-functional sprints.</p>
{{#if special_conditions}}<p><strong>Highlighted Achievements:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>We strongly endorse <strong>{{employee_name}}</strong> for future academic programs, research initiatives, or full-time engineering roles and wish them tremendous success ahead. For any verification, please reach out to <strong>{{company_email}}</strong>.</p>
HTML,

            'INT_EVALUATION' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Official Internship Performance Evaluation Report — {{employee_name}}</strong></p>

<h3>1. Intern Assessment Profile</h3>
HTML
                .static::twoColSummaryTable([
                    ['Intern Name', '{{employee_name}}', 'Intern ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Role / Track', '{{designation}}{{#if training_domain}} — {{training_domain}}{{/if}}', 'Institution', '{{#if college_institution}}{{college_institution}}{{/if}}{{#unless college_institution}}-{{/unless}}'],
                    ['Assessment Period', '{{#if internship_start_date}}{{internship_start_date}}{{/if}} to {{#if internship_end_date}}{{internship_end_date}}{{/if}}{{#unless internship_end_date}}{{issue_date}}{{/unless}}', 'Duration', '{{#if internship_duration}}{{internship_duration}}{{/if}}{{#unless internship_duration}}Full Term{{/unless}}'],
                    ['Evaluating Mentor', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Technical Mentor{{/unless}}', 'Evaluation Date', '{{issue_date}}'],
                ])
                .<<<'HTML'

<h3>2. Structured Competency Assessment Matrix</h3>
<table>
<thead>
<tr>
<th style="width:34%;">Evaluation Dimension</th>
<th style="width:44%;">Performance Criteria</th>
<th style="width:22%;">Mentor Grade</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Technical &amp; Code Quality</strong></td><td>Architecture, clean coding, testing &amp; Git workflow</td><td>Meets / Exceeds</td></tr>
<tr><td><strong>Delivery &amp; Ownership</strong></td><td>Sprint commitment, docs &amp; autonomous execution</td><td>Consistently Reliable</td></tr>
<tr><td><strong>Problem Solving</strong></td><td>Adaptability to frameworks &amp; debugging rigor</td><td>Strong Growth</td></tr>
<tr><td><strong>Collaboration &amp; Comms</strong></td><td>Stand-up participation &amp; PR feedback receptiveness</td><td>Commendable</td></tr>
<tr><td><strong>Attendance &amp; Conduct</strong></td><td>Punctuality, NDA/InfoSec compliance &amp; discipline</td><td>Exemplary</td></tr>
</tbody>
</table>

<h3>3. Mentor Remarks &amp; Final Recommendation</h3>
{{#if special_conditions}}<p><strong>Project Summary &amp; Outcomes:</strong> {{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Mentor Feedback:</strong> {{additional_remarks}}</p>{{/if}}
{{#unless additional_remarks}}<p>Based on sustained delivery and conduct, the Intern has cleared evaluation for an Internship Completion Certificate.</p>{{/unless}}
HTML
                .static::acknowledgementBox(
                    'MENTOR &amp; INTERN REVIEW SIGN-OFF',
                    'Evaluation Reference <strong>{{document_number}}</strong> reviewed and recorded on <strong>{{issue_date}}</strong> for <strong>{{employee_name}}</strong>.',
                    'Mentor Signature',
                    'Intern Counter-Signature'
                ),

            'INT_NOC' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: No Objection Certificate (NOC) — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (Intern ID: <strong>{{employee_id}}</strong>){{/if}}{{#if college_institution}}, a student of <strong>{{college_institution}}</strong>{{/if}}, is currently undergoing an authorized Internship at <strong>{{company_name}}</strong> as <strong>{{designation}}</strong>{{#if training_domain}} ({{training_domain}}){{/if}}{{#if internship_start_date}} from <strong>{{internship_start_date}}</strong>{{#if internship_end_date}} to <strong>{{internship_end_date}}</strong>{{/if}}{{/if}}.</p>
<p><strong>{{company_name}}</strong> has <strong>No Objection</strong> to {{employee_name}} {{#if special_conditions}}{{special_conditions}}{{/if}}{{#unless special_conditions}}appearing for university semester examinations, practical viva-voce, academic project reviews, or official institution formalities{{/unless}}, provided internship milestones, repository security, and scheduled deliverables are coordinated with their Mentor (<strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Lead{{/unless}}</strong>).</p>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>This certificate is issued strictly upon the Intern’s request for official academic/administrative submission without creating financial or legal liability on the Company.</p>
HTML,

            'INT_TERMINATION' => static::addresseeBlock('Intern ID')
                .<<<'HTML'
<p><strong>Subject: Notice of Internship Termination / Early Conclusion — {{designation}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>This notice formally communicates the termination and conclusion of your Internship engagement as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}} with <strong>{{company_name}}</strong>, effective from close of business on <strong>{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}{{/unless}}</strong>.</p>
{{#if special_conditions}}<p><strong>Reason / Basis for Separation:</strong><br>{{special_conditions}}</p>{{/if}}
<h3>Mandatory Separation, Handover &amp; Settlement Terms</h3>
<ul>
<li>All Company access credentials, Git repositories, staging/production environments, email, and VPN privileges stand revoked effective immediately on your separation date.</li>
<li>You are required to return any Company laptop, ID card, keys, and confidential documents prior to clearance.</li>
<li>NDA and Intellectual Property obligations executed at onboarding remain legally binding post-separation.</li>
<li>Any undisputed earned stipend up to your final working date will be processed within applicable statutory timelines and will not be withheld solely due to pending administrative formalities.</li>
</ul>
{{#if additional_remarks}}<p><strong>Additional HR Instructions:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'TERMINATION NOTICE RECEIPT',
                    'I acknowledge receipt of Internship Termination Notice Reference <strong>{{document_number}}</strong> effective <strong>{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{issue_date}}{{/unless}}</strong>.',
                    'Intern Signature'
                ),

            default => null,
        };
    }

    private static function generalBody(string $code): ?string
    {
        return match ($code) {
            'GEN_EMP_VERIFICATION' => <<<'HTML'
<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
<p><strong>Subject: Employee Verification Letter — {{employee_name}}</strong></p>
<p>This is to certify that <strong>{{employee_name}}</strong>{{#if employee_id}} (ID: <strong>{{employee_id}}</strong>){{/if}} is a bonafide member of <strong>{{company_name}}</strong> as per official Human Resources records detailed below:</p>
HTML
                .static::twoColSummaryTable([
                    ['Full Name', '{{employee_name}}', 'Employee / Record ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation / Role', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Engagement Type', '{{#if employment_type}}{{employment_type}}{{/if}}{{#unless employment_type}}Full Time{{/unless}}', 'Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}'],
                    ['Residential Address', '{{#if employee_address}}{{employee_address}}{{/if}}{{#unless employee_address}}As per HR KYC Records{{/unless}}', 'Work Location', '{{#if work_location}}{{work_location}}{{/if}}{{#unless work_location}}{{company_address}}{{/unless}}'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Purpose / Verification Scope:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>This letter is issued on <strong>{{issue_date}}</strong> for official background/address/employment verification purposes without financial guarantee or liability on <strong>{{company_name}}</strong>. Employers or agencies may verify authenticity via <strong>hr@rsorangetech.com</strong>.</p>
HTML,

            'GEN_BANK_VERIFICATION' => <<<'HTML'
<p><strong>To,</strong><br><strong>The Branch Manager,</strong><br>Concerned Banking / Financial Institution</p>
<p><strong>Subject: Employee Verification Request for Salary Bank Account / Banking KYC — {{employee_name}}</strong></p>
<p>Dear Sir / Madam,</p>
<p>This is to confirm that <strong>{{employee_name}}</strong>{{#if employee_id}} (Employee ID: <strong>{{employee_id}}</strong>){{/if}} is employed/engaged with <strong>{{company_name}}</strong> (CIN: U62012UP2025PTC222598) and requires banking onboarding/verification for salary/stipend disbursement or personal KYC:</p>
HTML
                .static::twoColSummaryTable([
                    ['Account Applicant', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Date of Joining', '{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}-{{/unless}}', 'Monthly Emoluments', '{{#if monthly_salary}}{{monthly_salary}}{{/if}}{{#unless monthly_salary}}{{#if stipend}}{{stipend}}{{/if}}{{#unless stipend}}As per Payroll Records{{/unless}}{{/unless}}'],
                    ['Recorded Address', '{{#if employee_address}}{{employee_address}}{{/if}}{{#unless employee_address}}Per Aadhaar/KYC Submitted{{/unless}}', 'Contact Number', '{{#if employee_phone}}{{employee_phone}}{{/if}}{{#unless employee_phone}}-{{/unless}}'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Banking Request Specifics:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p>We request your good office to facilitate account opening / KYC verification per RBI guidelines. This confirmation carries no company credit guarantee or financial liability. HR Desk verification: <strong>hr@rsorangetech.com</strong> | <strong>{{company_phone}}</strong>.</p>
HTML,

            'GEN_DOC_SUBMISSION' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Mandatory HR &amp; KYC Document Submission Notice — Ref {{document_number}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>As part of statutory compliance and Employee Profile verification at <strong>{{company_name}}</strong>, our records indicate pending onboarding/KYC documents for your profile (<strong>{{designation}}</strong>{{#if department}}, {{department}}{{/if}}). Kindly upload clear copies on your <strong>Employee Portal (/portal/profile)</strong> or submit self-attested copies to HR on or before <strong>{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}within 7 calendar days{{/unless}}{{/unless}}</strong>:</p>
<table>
<thead>
<tr><th style="width:8%;">#</th><th style="width:42%;">Document Category</th><th style="width:50%;">Accepted Proof / Requirement</th></tr>
</thead>
<tbody>
<tr><td>1</td><td><strong>Identity &amp; Address Proof</strong></td><td>Aadhaar Card (12-digit masked/front-back) &amp; Current Address Proof</td></tr>
<tr><td>2</td><td><strong>Tax Identifier</strong></td><td>PAN Card copy (matching bank &amp; EPFO records)</td></tr>
<tr><td>3</td><td><strong>Bank Account Verification</strong></td><td>Cancelled Cheque or Bank Passbook Front Page showing IFSC &amp; Account No.</td></tr>
<tr><td>4</td><td><strong>Education &amp; Prior Experience</strong></td><td>Degree/Mark Sheets; Previous Relieving Letter &amp; Last 3 Payslips (if experienced)</td></tr>
</tbody>
</table>
{{#if special_conditions}}<p><strong>Specific Pending Items Flagged by HR:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
<p>Timely submission prevents delays in monthly payroll/stipend processing and statutory EPF/TDS filings. Contact <strong>hr@rsorangetech.com</strong> for any assistance.</p>
HTML,

            'GEN_LEAVE_APPROVAL' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Official Leave Approval Notification — {{employee_name}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>With reference to your leave application reviewed by <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your Reporting Manager{{/unless}}</strong> and Human Resources, we hereby confirm formal approval of your leave request as detailed below:</p>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Approved Effective From', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'Approval Authority', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}HR &amp; Reporting Manager{{/unless}}'],
                    ['Configured Leave Policy', '{{leave_policy_summary}}', 'Work Schedule', '{{working_days}} ({{working_hours}})'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Approved Leave Dates, Type &amp; Handover Coverage:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>Additional Conditions / Notes:</strong><br>{{additional_remarks}}</p>{{/if}}
<p>Please ensure task handover to your backup teammate prior to departure, update your ERP portal status, and report promptly upon resumption. Any extension requires prior written approval before expiry of the sanctioned period.</p>
HTML,

            'GEN_WFH_APPROVAL' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Conditional Work From Home (WFH) Authorization — {{employee_name}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Based on your request and endorsement from <strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}your Reporting Manager{{/unless}}</strong>, <strong>{{company_name}}</strong> grants conditional authorization to work remotely / Work From Home as per the terms below:</p>
HTML
                .static::twoColSummaryTable([
                    ['Employee Name', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['WFH Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'Authorized Window / Until', '{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}As Specified Below{{/unless}}'],
                    ['Core Availability Hours', '{{working_days}} ({{working_hours}})', 'Approving Authority', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Management / HR{{/unless}}'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Approved Scope &amp; Duration Details:</strong><br>{{special_conditions}}</p>{{/if}}
<h3>Mandatory Remote Work Compliance</h3>
<ul>
<li>Maintain strict check-in/check-out on the Employee Portal, active collaboration on official channels, and punctual attendance in daily stand-ups during <strong>{{working_hours}}</strong>.</li>
<li>Use only secure networks and authorized company devices; client data, source code, and credentials must never be accessed over untrusted public Wi-Fi or shared devices.</li>
<li>This WFH approval is purely operational and may be modified or recalled to on-site reporting with reasonable notice based on project requirements.</li>
</ul>
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML,

            'GEN_TRAVEL_AUTH' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Official Business Travel Authorization — {{employee_name}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>You are hereby authorized by <strong>{{company_name}}</strong> to undertake official domestic/business travel in connection with company operations, client meetings, or project delivery as summarized below:</p>
HTML
                .static::twoColSummaryTable([
                    ['Authorized Traveller', '{{employee_name}}', 'Employee ID', '{{#if employee_id}}{{employee_id}}{{/if}}{{#unless employee_id}}-{{/unless}}'],
                    ['Designation', '{{designation}}', 'Department', '{{#if department}}{{department}}{{/if}}{{#unless department}}-{{/unless}}'],
                    ['Travel Start / Effective Date', '{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}', 'Return / Validity Date', '{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}Upon Assignment Closure{{/unless}}'],
                    ['Authorizing Manager', '{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Management / HR{{/unless}}', 'Emergency HR Contact', '{{company_phone}} / {{company_email}}'],
                ])
                .<<<'HTML'
{{#if special_conditions}}<p><strong>Destination, Client / Purpose &amp; Approved Travel Limits:</strong><br>{{special_conditions}}</p>{{/if}}
<h3>Travel Compliance, Expense Reimbursement &amp; Security</h3>
<ul>
<li>Eligible travel, lodging, and per-diem expenses will be reimbursed strictly against valid GST tax invoices and receipts submitted to Finance/HR within 7 working days of return.</li>
<li>Company laptops, storage media, and client documents carried during travel must remain under constant physical custody and encrypted lock at all times.</li>
</ul>
{{#if additional_remarks}}<p><strong>Additional Instructions:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML,

            'GEN_ASSET_HANDOVER' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Official Company IT &amp; Office Asset Handover Form — {{document_number}}</strong></p>
<p>This Asset Handover Form records the allocation of company hardware, accessories, and access credentials by <strong>{{company_name}}</strong> to <strong>{{employee_name}}</strong>{{#if employee_id}} (ID: <strong>{{employee_id}}</strong>){{/if}} effective <strong>{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}</strong>.</p>
<table>
<thead>
<tr><th style="width:7%;">#</th><th style="width:28%;">Asset Category</th><th style="width:45%;">Asset Description / Serial / Tag Details</th><th style="width:20%;">Condition</th></tr>
</thead>
<tbody>
<tr><td>1</td><td><strong>Laptop / Workstation</strong></td><td>Issued per IT Asset Register / Hardware Specification</td><td>Issued &amp; Verified</td></tr>
<tr><td>2</td><td><strong>Power Adapter &amp; Peripherals</strong></td><td>Original Charger, Mouse / Bag / Accessory Kit (if applicable)</td><td>Issued &amp; Verified</td></tr>
<tr><td>3</td><td><strong>ID Card &amp; Access Keys</strong></td><td>Company ID Badge / Office Key / Biometric Access</td><td>Issued</td></tr>
<tr><td>4</td><td><strong>Digital &amp; Cloud Access</strong></td><td>Official Email, Git Repositories, ERP Portal &amp; VPN</td><td>Provisioned</td></tr>
</tbody>
</table>
{{#if special_conditions}}<p><strong>Itemized Serial Numbers, Models &amp; Asset Notes:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
<p><strong>Custody Terms:</strong> Allocated assets remain sole property of <strong>{{company_name}}</strong>, are for official business use only, must not have unauthorized software installed or company security disabled, and must be returned immediately upon separation, transfer, or management request. Wilful damage or non-return is subject to documented policy recovery within statutory limits.</p>
HTML
                .static::acknowledgementBox(
                    'ASSET RECEIPT &amp; CUSTODY ACKNOWLEDGEMENT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, confirm receiving the above company assets in good working order and accept custody terms under Ref <strong>{{document_number}}</strong>.',
                    'Employee / Recipient Signature',
                    'IT / HR Issuer Sign &amp; Date'
                ),

            'GEN_PROPERTY_RETURN' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Company Property Return &amp; IT Clearance Form — {{document_number}}</strong></p>
<p>This Company Property Return Form documents the physical return of corporate hardware, access devices, and credential revocation by <strong>{{employee_name}}</strong>{{#if employee_id}} (ID: <strong>{{employee_id}}</strong>){{/if}} on separation/transfer dated <strong>{{#if last_working_date}}{{last_working_date}}{{/if}}{{#unless last_working_date}}{{#if effective_date}}{{effective_date}}{{/if}}{{#unless effective_date}}{{issue_date}}{{/unless}}{{/unless}}</strong>.</p>
<table>
<thead>
<tr><th style="width:7%;">#</th><th style="width:30%;">Returned Item / Access</th><th style="width:43%;">Inspection / Clearance Status</th><th style="width:20%;">Verified By</th></tr>
</thead>
<tbody>
<tr><td>1</td><td><strong>Company Laptop &amp; Charger</strong></td><td>Returned physically, screen/ports/battery inspected</td><td>IT / Admin</td></tr>
<tr><td>2</td><td><strong>Test Devices / Peripherals</strong></td><td>All company accessories, cables &amp; hardware returned</td><td>IT / Admin</td></tr>
<tr><td>3</td><td><strong>ID Card, Keys &amp; Documents</strong></td><td>Office badge, cabinet keys &amp; physical files surrendered</td><td>HR / Admin</td></tr>
<tr><td>4</td><td><strong>Digital &amp; Repository Access</strong></td><td>Official email, Git, cloud servers, VPN &amp; ERP revoked</td><td>Tech Lead / IT</td></tr>
</tbody>
</table>
{{#if special_conditions}}<p><strong>Asset Serials Returned / Exceptions Noted:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p><strong>No-Dues / Clearance Remarks:</strong><br>{{additional_remarks}}</p>{{/if}}
<p><em>Note:</em> Earned wages and statutory dues remain governed by statutory settlement timelines and are not withheld solely due to pending administrative formalities; physical asset reconciliation governs no-dues clearance for Relieving and Experience documentation.</p>
HTML
                .static::acknowledgementBox(
                    'PROPERTY RETURN &amp; CLEARANCE CONFIRMATION',
                    'Confirmed return and inspection of company property and access revocation for <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}} under Clearance Ref <strong>{{document_number}}</strong>.',
                    'Employee Signature',
                    'IT / HR Clearance Sign'
                ),

            'GEN_CONFIDENTIALITY' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Corporate Confidentiality &amp; Data Protection Declaration</strong></p>
<p>I, <strong>{{employee_name}}</strong>{{#if employee_id}} (ID: <strong>{{employee_id}}</strong>){{/if}}, engaged with <strong>{{company_name}}</strong> as <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}}, execute this Confidentiality Declaration as a condition of accessing Company and client systems:</p>
<ol>
<li><strong>Protected Information:</strong> All proprietary software source code, architectures, database schemas, client identities, credentials, API keys, pricing sheets, financial data, HR records, and internal strategy belong strictly to <strong>{{company_name}}</strong> or its clients.</li>
<li><strong>Non-Disclosure &amp; Safe Handling:</strong> I shall not copy, publish, download to personal devices/drives/AI tools, or disclose Confidential Information to any unauthorized party during or after my engagement.</li>
<li><strong>Post-Separation Obligation:</strong> Upon separation or earlier management request, I shall return all tangible media and permanently delete any company files/credentials outside Company repositories.</li>
</ol>
{{#if special_conditions}}<p><strong>Project / Client Specific Restrictions:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'CONFIDENTIALITY UNDERTAKING',
                    'I, <strong>{{employee_name}}</strong>, unconditionally affirm this Confidentiality Declaration (Ref <strong>{{document_number}}</strong>) and understand that breach may attract disciplinary termination and legal remedies under Indian law.',
                    'Declarant Signature'
                ),

            'GEN_POLICY_ACCEPTANCE' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: HR Policies, Code of Conduct &amp; InfoSec Acceptance Form</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>As a member of <strong>{{company_name}}</strong> in the role of <strong>{{designation}}</strong>{{#if department}} ({{department}}){{/if}}, please confirm receipt, review, and acceptance of our core corporate governance policies summarized below:</p>
<ul>
<li><strong>Attendance &amp; Work Hours:</strong> Official workdays <strong>{{working_days}}</strong> (<strong>{{working_hours}}</strong>), weekly off <strong>{{weekly_off}}</strong>, daily check-ins, and timely task logging.</li>
<li><strong>Leave &amp; WFH Governance:</strong> Leave policy ({{leave_policy_summary}}) requiring prior manager/HR approval. {{remote_work_policy}}</li>
<li><strong>Code of Conduct, POSH &amp; Anti-Harassment:</strong> Respectful workplace behavior, zero tolerance for harassment or discrimination, and prompt conflict-of-interest disclosure.</li>
<li><strong>Information Security &amp; Acceptable Use:</strong> Protection of company devices, credentials, Git repositories, and client data privacy.</li>
</ul>
{{#if special_conditions}}<p><strong>Updated / Additional Policy Bulletins:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'POLICY ACCEPTANCE DECLARATION',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge that I have received, read, and agree to comply with all RS ORANGETECH HR, Conduct, and Information Security policies (Ref <strong>{{document_number}}</strong>).',
                    'Employee / Recipient Signature'
                ),

            'GEN_UNDERTAKING' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Employee Compliance &amp; Verification Undertaking — {{document_number}}</strong></p>
<p>I, <strong>{{employee_name}}</strong>{{#if employee_id}} (ID: <strong>{{employee_id}}</strong>){{/if}}, appointed/engaged as <strong>{{designation}}</strong>{{#if department}} in <strong>{{department}}</strong>{{/if}} with <strong>{{company_name}}</strong> effective <strong>{{#if joining_date}}{{joining_date}}{{/if}}{{#unless joining_date}}{{issue_date}}{{/unless}}</strong>, solemnly undertake and declare as follows:</p>
<ol>
<li><strong>Authenticity of Credentials:</strong> All academic certificates, identity proofs (Aadhaar/PAN), bank details, and previous employment/relieving records submitted by me are genuine, accurate, and verifiable.</li>
<li><strong>Absence of Conflicting Obligations:</strong> I am not bound by any subsisting non-compete or service obligation preventing lawful engagement with <strong>{{company_name}}</strong>, and I shall not bring third-party proprietary code onto Company systems.</li>
<li><strong>Statutory &amp; Policy Adherence:</strong> I shall promptly notify HR of any changes in address, emergency contact, or KYC particulars and uphold all workplace compliance rules.</li>
</ol>
{{#if special_conditions}}<p><strong>Specific Undertaking Terms:</strong><br>{{special_conditions}}</p>{{/if}}
{{#if additional_remarks}}<p>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'EMPLOYEE UNDERTAKING SIGNATURE',
                    'Declared and affirmed on <strong>{{issue_date}}</strong> by <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}} under Undertaking Reference <strong>{{document_number}}</strong>.',
                    'Employee Signature'
                ),

            'GEN_ATTENDANCE_NOTICE' => static::addresseeBlock('ID')
                .<<<'HTML'
<p><strong>Subject: Official Attendance &amp; Punctuality Clarification Notice — {{document_number}}</strong></p>
<p>Dear <strong>{{employee_name}}</strong>,</p>
<p>Human Resources and your Reporting Manager (<strong>{{#if reporting_manager}}{{reporting_manager}}{{/if}}{{#unless reporting_manager}}Department Lead{{/unless}}</strong>) have observed attendance irregularities, missed portal check-ins, or unapproved absences on your record against our standard work schedule (<strong>{{working_days}}</strong>, <strong>{{working_hours}}</strong>).</p>
{{#if special_conditions}}<p><strong>Specific Dates / Attendance Instances Observed:</strong><br>{{special_conditions}}</p>{{/if}}
<h3>Action Required</h3>
<p>You are requested to submit a written clarification—along with supporting leave approvals, attendance correction requests on the Employee Portal, or medical records (if applicable)—to Human Resources (<strong>hr@rsorangetech.com</strong>) on or before <strong>{{#if acceptance_deadline}}{{acceptance_deadline}}{{/if}}{{#unless acceptance_deadline}}within 48 hours of receipt{{/unless}}</strong>.</p>
<p>Please note that consistent attendance and prior approval for planned absences are essential for payroll accuracy and team deliverables; unexplained absences may result in Loss of Pay (LOP) adjustments and further disciplinary review per company policy.</p>
{{#if additional_remarks}}<p><strong>Manager / HR Notes:</strong><br>{{additional_remarks}}</p>{{/if}}
HTML
                .static::acknowledgementBox(
                    'CLARIFICATION NOTICE RECEIPT',
                    'I, <strong>{{employee_name}}</strong>{{#if employee_id}} ({{employee_id}}){{/if}}, acknowledge receipt of Attendance Clarification Notice Reference <strong>{{document_number}}</strong> dated <strong>{{issue_date}}</strong>.',
                    'Employee Signature'
                ),

            default => null,
        };
    }
}
