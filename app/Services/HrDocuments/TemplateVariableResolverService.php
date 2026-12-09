<?php

namespace App\Services\HrDocuments;

use App\Models\Hr\Employee;
use App\Models\Hr\HrConfiguration;
use App\Models\Hr\LeaveType;
use App\Models\HrDocuments\HrDocumentSignatory;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Schema;

class TemplateVariableResolverService
{
    /**
     * Catalog of all documented reusable template variables for editor chips & help panels.
     *
     * @return array<string, array{key: string, label: string, group: string, sample: string}>
     */
    public function catalog(): array
    {
        return [
            'company_name' => ['key' => 'company_name', 'label' => 'Company Name', 'group' => 'Company', 'sample' => 'RS ORANGE TECH PRIVATE LIMITED'],
            'company_address' => ['key' => 'company_address', 'label' => 'Company Address', 'group' => 'Company', 'sample' => 'B-120, Harsh Vihar, Sector 16B, Greater Noida, UP - 201009'],
            'company_email' => ['key' => 'company_email', 'label' => 'Company Email', 'group' => 'Company', 'sample' => 'info@rsorangetech.com'],
            'company_phone' => ['key' => 'company_phone', 'label' => 'Company Phone', 'group' => 'Company', 'sample' => '+91 73035 36474'],
            'company_website' => ['key' => 'company_website', 'label' => 'Company Website', 'group' => 'Company', 'sample' => 'https://rsorangetech.com/'],
            'company_logo' => ['key' => 'company_logo', 'label' => 'Company Logo', 'group' => 'Company', 'sample' => 'RS ORANGETECH Logo'],
            'employee_name' => ['key' => 'employee_name', 'label' => 'Recipient Full Name', 'group' => 'Recipient', 'sample' => 'Aarav Sharma'],
            'employee_id' => ['key' => 'employee_id', 'label' => 'Employee / Intern ID', 'group' => 'Recipient', 'sample' => 'EMP-0021'],
            'employee_designation' => ['key' => 'employee_designation', 'label' => 'Designation / Role', 'group' => 'Recipient', 'sample' => 'Senior Software Engineer'],
            'designation' => ['key' => 'designation', 'label' => 'Designation (Alias)', 'group' => 'Recipient', 'sample' => 'Senior Software Engineer'],
            'employee_department' => ['key' => 'employee_department', 'label' => 'Department', 'group' => 'Recipient', 'sample' => 'Engineering'],
            'department' => ['key' => 'department', 'label' => 'Department (Alias)', 'group' => 'Recipient', 'sample' => 'Engineering'],
            'employee_email' => ['key' => 'employee_email', 'label' => 'Recipient Email', 'group' => 'Recipient', 'sample' => 'aarav@rsorangetech.com'],
            'employee_phone' => ['key' => 'employee_phone', 'label' => 'Recipient Phone', 'group' => 'Recipient', 'sample' => '+91 98765 43210'],
            'employee_address' => ['key' => 'employee_address', 'label' => 'Recipient Address', 'group' => 'Recipient', 'sample' => 'Sector 62, Noida, UP'],
            'employment_type' => ['key' => 'employment_type', 'label' => 'Employment Type', 'group' => 'Employment & Dates', 'sample' => 'Full Time'],
            'reporting_department' => ['key' => 'reporting_department', 'label' => 'Reporting Department', 'group' => 'Employment & Dates', 'sample' => 'Engineering'],
            'work_location' => ['key' => 'work_location', 'label' => 'Work Location', 'group' => 'Employment & Dates', 'sample' => 'Noida / Hybrid'],
            'joining_date' => ['key' => 'joining_date', 'label' => 'Joining Date', 'group' => 'Employment & Dates', 'sample' => '01 Dec 2026'],
            'probation_period' => ['key' => 'probation_period', 'label' => 'Probation Period', 'group' => 'Employment & Dates', 'sample' => '3 Months'],
            'probation_notice_period' => ['key' => 'probation_notice_period', 'label' => 'Probation Notice Period', 'group' => 'Employment & Dates', 'sample' => '15 Calendar Days'],
            'notice_period' => ['key' => 'notice_period', 'label' => 'Post-Confirmation Notice Period', 'group' => 'Employment & Dates', 'sample' => '60 Calendar Days'],
            'working_days' => ['key' => 'working_days', 'label' => 'Working Days', 'group' => 'Employment & Dates', 'sample' => 'Monday to Friday (5 Days / Week)'],
            'working_hours' => ['key' => 'working_hours', 'label' => 'Working Hours', 'group' => 'Employment & Dates', 'sample' => '09:30 AM to 06:30 PM IST'],
            'lunch_break_timings' => ['key' => 'lunch_break_timings', 'label' => 'Lunch & Break Timings', 'group' => 'Employment & Dates', 'sample' => '01:00 PM to 01:45 PM IST'],
            'weekly_off' => ['key' => 'weekly_off', 'label' => 'Weekly Off', 'group' => 'Employment & Dates', 'sample' => 'Saturday & Sunday'],
            'leave_policy_summary' => ['key' => 'leave_policy_summary', 'label' => 'Configured Leave Entitlement Summary', 'group' => 'Employment & Dates', 'sample' => 'Casual Leave: 12 days/year; Sick Leave: 10 days/year; Privilege / Earned Leave: 15 days/year'],
            'remote_work_policy' => ['key' => 'remote_work_policy', 'label' => 'Remote Work / WFH Policy', 'group' => 'Employment & Dates', 'sample' => 'WFH allowed subject to prior Manager and HR approval'],
            'internship_start_date' => ['key' => 'internship_start_date', 'label' => 'Internship Start Date', 'group' => 'Employment & Dates', 'sample' => '01 Dec 2026'],
            'internship_end_date' => ['key' => 'internship_end_date', 'label' => 'Internship End Date', 'group' => 'Employment & Dates', 'sample' => '31 May 2027'],
            'internship_duration' => ['key' => 'internship_duration', 'label' => 'Internship Duration', 'group' => 'Employment & Dates', 'sample' => '6 Months'],
            'effective_date' => ['key' => 'effective_date', 'label' => 'Effective Date', 'group' => 'Employment & Dates', 'sample' => '01 Jan 2027'],
            'last_working_date' => ['key' => 'last_working_date', 'label' => 'Last Working Date', 'group' => 'Employment & Dates', 'sample' => '31 Dec 2026'],
            'experience_duration' => ['key' => 'experience_duration', 'label' => 'Experience Duration', 'group' => 'Employment & Dates', 'sample' => '2 Years 4 Months'],
            'salary' => ['key' => 'salary', 'label' => 'Gross Monthly Salary', 'group' => 'Compensation & Work', 'sample' => 'Rs. 60,000.00 / month'],
            'monthly_salary' => ['key' => 'monthly_salary', 'label' => 'Gross Monthly Salary', 'group' => 'Compensation & Work', 'sample' => 'Rs. 60,000.00 / month'],
            'monthly_ctc' => ['key' => 'monthly_ctc', 'label' => 'Monthly CTC', 'group' => 'Compensation & Work', 'sample' => 'Rs. 61,800.00 / month'],
            'annual_ctc' => ['key' => 'annual_ctc', 'label' => 'Annual CTC', 'group' => 'Compensation & Work', 'sample' => 'Rs. 7,41,600.00 / annum'],
            'basic_salary' => ['key' => 'basic_salary', 'label' => 'Basic Salary (Monthly)', 'group' => 'Compensation & Work', 'sample' => 'Rs. 30,000.00'],
            'hra' => ['key' => 'hra', 'label' => 'House Rent Allowance (HRA)', 'group' => 'Compensation & Work', 'sample' => 'Rs. 15,000.00'],
            'special_allowance' => ['key' => 'special_allowance', 'label' => 'Special Allowance', 'group' => 'Compensation & Work', 'sample' => 'Rs. 15,000.00'],
            'other_allowances' => ['key' => 'other_allowances', 'label' => 'Other Applicable Allowances', 'group' => 'Compensation & Work', 'sample' => 'Rs. 0.00'],
            'allowances' => ['key' => 'allowances', 'label' => 'Total Allowances', 'group' => 'Compensation & Work', 'sample' => 'Rs. 15,000.00'],
            'employer_pf' => ['key' => 'employer_pf', 'label' => 'Employer PF Contribution', 'group' => 'Compensation & Work', 'sample' => 'Rs. 1,800.00'],
            'employer_esi' => ['key' => 'employer_esi', 'label' => 'Employer ESI Contribution', 'group' => 'Compensation & Work', 'sample' => 'Rs. 0.00'],
            'employee_pf' => ['key' => 'employee_pf', 'label' => 'Employee PF Deduction', 'group' => 'Compensation & Work', 'sample' => 'Rs. 1,800.00'],
            'employee_esi' => ['key' => 'employee_esi', 'label' => 'Employee ESI Deduction', 'group' => 'Compensation & Work', 'sample' => 'Rs. 0.00'],
            'professional_tax' => ['key' => 'professional_tax', 'label' => 'Professional Tax (PT)', 'group' => 'Compensation & Work', 'sample' => 'Rs. 200.00'],
            'deductions' => ['key' => 'deductions', 'label' => 'Total Applicable Deductions', 'group' => 'Compensation & Work', 'sample' => 'Rs. 2,000.00'],
            'net_take_home' => ['key' => 'net_take_home', 'label' => 'Estimated Monthly Take-Home Salary', 'group' => 'Compensation & Work', 'sample' => 'Rs. 58,000.00 / month'],
            'salary_structure' => ['key' => 'salary_structure', 'label' => 'Formatted Salary Breakup Table', 'group' => 'Compensation & Work', 'sample' => '<p>Detailed CTC Breakup Table</p>'],
            'role_responsibilities' => ['key' => 'role_responsibilities', 'label' => 'Designation-Specific Responsibilities', 'group' => 'Compensation & Work', 'sample' => '<ul><li>Software development and maintenance.</li></ul>'],
            'stipend' => ['key' => 'stipend', 'label' => 'Monthly Stipend', 'group' => 'Compensation & Work', 'sample' => 'Rs. 15,000.00 / month'],
            'reporting_manager' => ['key' => 'reporting_manager', 'label' => 'Reporting Manager', 'group' => 'Compensation & Work', 'sample' => 'Rajesh Kumar'],
            'training_domain' => ['key' => 'training_domain', 'label' => 'Training / Project Domain', 'group' => 'Compensation & Work', 'sample' => 'Full Stack Laravel Development'],
            'college_institution' => ['key' => 'college_institution', 'label' => 'College / Institution', 'group' => 'Compensation & Work', 'sample' => 'AKTU University'],
            'special_conditions' => ['key' => 'special_conditions', 'label' => 'Special Conditions', 'group' => 'Optional Fields', 'sample' => 'Standard onboarding and verification apply.'],
            'additional_remarks' => ['key' => 'additional_remarks', 'label' => 'Additional Remarks', 'group' => 'Optional Fields', 'sample' => 'We wish you great success.'],
            'issue_date' => ['key' => 'issue_date', 'label' => 'Issue Date', 'group' => 'Document & Signatory', 'sample' => '09 Dec 2026'],
            'document_number' => ['key' => 'document_number', 'label' => 'Document Reference Number', 'group' => 'Document & Signatory', 'sample' => 'RSOT/HR/OFFER/2026/0001'],
            'offer_letter_number' => ['key' => 'offer_letter_number', 'label' => 'Offer Letter Number (Alias)', 'group' => 'Document & Signatory', 'sample' => 'RSOT/HR/OFFER/2026/0001'],
            'document_version' => ['key' => 'document_version', 'label' => 'Document Version', 'group' => 'Document & Signatory', 'sample' => 'v2.0'],
            'acceptance_deadline' => ['key' => 'acceptance_deadline', 'label' => 'Offer Acceptance Deadline', 'group' => 'Document & Signatory', 'sample' => '16 Dec 2026'],
            'acceptance_status' => ['key' => 'acceptance_status', 'label' => 'Candidate Acceptance Status', 'group' => 'Document & Signatory', 'sample' => 'Pending Approval'],
            'signatory_name' => ['key' => 'signatory_name', 'label' => 'Signatory Name', 'group' => 'Document & Signatory', 'sample' => 'Authorized Signatory'],
            'signatory_designation' => ['key' => 'signatory_designation', 'label' => 'Signatory Designation', 'group' => 'Document & Signatory', 'sample' => 'HR Director'],
        ];
    }

    public function __construct(
        protected CompanyBrandingResolver $branding,
        protected OfferSalaryCalculatorService $salaryCalculator
    ) {}

    /**
     * Build the variable map for an employee/intern/general recipient + custom overrides.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, string>
     */
    public function buildContext(
        ?Employee $employee = null,
        ?HrDocumentSignatory $signatory = null,
        array $overrides = []
    ): array {
        $company = $this->branding->resolve();
        $hrConfig = Schema::hasTable('hr_configurations')
            ? HrConfiguration::current()
            : new HrConfiguration([
                'work_start_time' => '09:30',
                'work_end_time' => '18:30',
                'weekly_off_days' => ['saturday', 'sunday'],
                'allow_wfh' => true,
                'probation_period_months' => 3,
                'probation_notice_days' => 15,
                'notice_period_days' => 60,
                'lunch_break_timings' => '01:00 PM to 01:45 PM IST',
                'offer_validity_days' => 7,
            ]);

        $empData = [];
        if ($employee) {
            $employee->loadMissing([
                'department',
                'designation',
                'reportingManager.department',
                'reportingManager.designation',
                'currentSalaryStructure',
            ]);
            $manager = $employee->reportingManager;
            $managerLabel = '';
            if ($manager) {
                $mgrDesig = trim((string) ($manager->designation?->name ?? ''));
                $managerLabel = $mgrDesig !== ''
                    ? "{$manager->fullName()} ({$mgrDesig})"
                    : $manager->fullName();
            }

            $empData = [
                'employee_name' => $employee->fullName(),
                'employee_id' => (string) $employee->employee_code,
                'employee_designation' => (string) ($employee->designation?->name ?? ''),
                'employee_department' => (string) ($employee->department?->name ?? ''),
                'reporting_department' => (string) ($manager?->department?->name ?? $employee->department?->name ?? ''),
                'employee_email' => (string) ($employee->email ?? ''),
                'employee_phone' => (string) ($employee->phone ?? ''),
                'employee_address' => (string) ($employee->address ?? ''),
                'employment_type' => $employee->employmentTypeLabel(),
                'joining_date' => $this->formatDateValue($employee->joining_date),
                'internship_start_date' => $this->formatDateValue($employee->internship_start_date ?? $employee->joining_date),
                'internship_end_date' => $this->formatDateValue($employee->internship_end_date),
                'stipend' => $employee->stipend_monthly !== null
                    ? 'Rs. '.number_format((float) $employee->stipend_monthly, 2).' / month'
                    : '',
                'reporting_manager' => $managerLabel,
                'training_domain' => (string) ($employee->training_domain ?? ''),
                'college_institution' => (string) ($employee->college_institution ?? ''),
            ];
        }

        $probMonths = (int) ($hrConfig->probation_period_months ?: 3);
        $probNoticeDays = (int) ($hrConfig->probation_notice_days ?? 15);
        $confNoticeDays = (int) ($hrConfig->notice_period_days ?: 60);

        $raw = [
            'company_name' => $company['name'],
            'company_address' => $company['address'],
            'company_email' => $company['email'],
            'company_phone' => $company['phone'],
            'company_website' => $company['website'],
            'company_gstin' => $company['gstin'],
            'company_pan' => $company['pan'],
            'company_logo' => $company['logo_html'],
            'employee_name' => $empData['employee_name'] ?? '',
            'employee_id' => $empData['employee_id'] ?? '',
            'employee_designation' => $empData['employee_designation'] ?? '',
            'designation' => $empData['employee_designation'] ?? '',
            'employee_department' => $empData['employee_department'] ?? '',
            'department' => $empData['employee_department'] ?? '',
            'reporting_department' => $empData['reporting_department'] ?? ($empData['employee_department'] ?? ''),
            'employee_email' => $empData['employee_email'] ?? '',
            'employee_phone' => $empData['employee_phone'] ?? '',
            'employee_address' => $empData['employee_address'] ?? '',
            'employment_type' => $empData['employment_type'] ?? '',
            'work_location' => $company['address'],
            'joining_date' => $empData['joining_date'] ?? '',
            'probation_period' => $probMonths > 0 ? $probMonths.' Month'.($probMonths === 1 ? '' : 's') : 'As per HR policy',
            'probation_notice_period' => $probNoticeDays.' Calendar Days',
            'notice_period' => $confNoticeDays.' Calendar Days',
            'working_days' => $hrConfig->workingDaysLabel(),
            'working_hours' => $hrConfig->workingHoursLabel(),
            'lunch_break_timings' => (string) ($hrConfig->lunch_break_timings ?: 'Standard lunch/break timings as per shift schedule'),
            'weekly_off' => $hrConfig->weeklyOffLabel(),
            'leave_policy_summary' => $this->resolveLeavePolicySummary(),
            'remote_work_policy' => $hrConfig->allow_wfh
                ? 'Remote work / Work From Home may be permitted strictly in accordance with company WFH policy subject to prior Manager and HR approval.'
                : 'This role follows on-site office attendance guidelines unless specifically approved in writing by Management / HR.',
            'role_responsibilities' => '',
            'internship_start_date' => $empData['internship_start_date'] ?? '',
            'internship_end_date' => $empData['internship_end_date'] ?? '',
            'internship_duration' => '',
            'effective_date' => '',
            'last_working_date' => '',
            'experience_duration' => '',
            'salary_presentation' => 'annual_ctc',
            'salary' => '',
            'monthly_salary' => '',
            'monthly_ctc' => '',
            'annual_ctc' => '',
            'basic_salary' => '',
            'hra' => '',
            'special_allowance' => '',
            'other_allowances' => '',
            'allowances' => '',
            'employer_pf' => '',
            'employer_esi' => '',
            'employee_pf' => '',
            'employee_esi' => '',
            'professional_tax' => '',
            'deductions' => '',
            'net_take_home' => '',
            'salary_structure' => '',
            'stipend' => $empData['stipend'] ?? '',
            'reporting_manager' => $empData['reporting_manager'] ?? '',
            'training_domain' => $empData['training_domain'] ?? '',
            'college_institution' => $empData['college_institution'] ?? '',
            'special_conditions' => '',
            'additional_remarks' => '',
            'issue_date' => now()->format('d M Y'),
            'document_number' => 'DRAFT-PENDING',
            'offer_letter_number' => '',
            'document_version' => 'v1',
            'acceptance_deadline' => '',
            'acceptance_status' => 'Draft',
            'signatory_name' => $signatory?->name ?? 'Authorized Signatory',
            'signatory_designation' => $signatory?->designation ?? 'Human Resources',
        ];

        $preserveDefaultIfEmpty = [
            'probation_period',
            'probation_notice_period',
            'notice_period',
            'working_days',
            'working_hours',
            'lunch_break_timings',
            'weekly_off',
            'leave_policy_summary',
            'remote_work_policy',
            'work_location',
            'reporting_manager',
            'reporting_department',
            'employee_address',
            'employee_phone',
            'employee_email',
            'employment_type',
            'joining_date',
        ];

        foreach ($overrides as $key => $val) {
            if (! is_string($key) || (! is_scalar($val) && $val !== null)) {
                continue;
            }
            $trimmed = trim((string) ($val ?? ''));
            if ($trimmed === '' && in_array($key, $preserveDefaultIfEmpty, true) && ($raw[$key] ?? '') !== '') {
                continue;
            }
            $raw[$key] = $trimmed;
        }

        $flags = [
            'annual' => array_key_exists('annual_ctc', $overrides) && trim((string) $overrides['annual_ctc']) !== '',
            'monthly' => (array_key_exists('salary', $overrides) && trim((string) $overrides['salary']) !== '')
                || (array_key_exists('monthly_salary', $overrides) && trim((string) $overrides['monthly_salary']) !== ''),
            'components' => (array_key_exists('basic_salary', $overrides) && trim((string) $overrides['basic_salary']) !== '')
                || (array_key_exists('hra', $overrides) && trim((string) $overrides['hra']) !== '')
                || (array_key_exists('special_allowance', $overrides) && trim((string) $overrides['special_allowance']) !== '')
                || (array_key_exists('other_allowances', $overrides) && trim((string) $overrides['other_allowances']) !== '')
                || (array_key_exists('allowances', $overrides) && trim((string) $overrides['allowances']) !== ''),
            'emp_desig' => array_key_exists('employee_designation', $overrides) && trim((string) $overrides['employee_designation']) !== '',
            'desig_alias' => array_key_exists('designation', $overrides) && trim((string) $overrides['designation']) !== '',
            'emp_dept' => array_key_exists('employee_department', $overrides) && trim((string) $overrides['employee_department']) !== '',
            'dept_alias' => array_key_exists('department', $overrides) && trim((string) $overrides['department']) !== '',
            'rep_dept' => array_key_exists('reporting_department', $overrides) && trim((string) $overrides['reporting_department']) !== '',
        ];

        return $this->finalizeDerivedOfferContext($raw, $flags, $employee, $overrides);
    }

    /**
     * Build sample context for template previewing without selecting a real recipient.
     *
     * @return array<string, string>
     */
    public function sampleContext(?HrDocumentSignatory $signatory = null): array
    {
        $company = $this->branding->resolve();
        $base = [];
        foreach ($this->catalog() as $key => $meta) {
            $base[$key] = $meta['sample'];
        }

        $base['company_name'] = $company['name'];
        $base['company_address'] = $company['address'];
        $base['company_email'] = $company['email'];
        $base['company_phone'] = $company['phone'];
        $base['company_website'] = $company['website'];
        $base['company_logo'] = $company['logo_html'];
        $sampleCalc = $this->salaryCalculator->calculate(null, [
            'basic_salary' => 30000,
            'hra' => 15000,
            'special_allowance' => 15000,
            'pf_applicable' => false,
            'esi_applicable' => false,
            'pt_applicable' => false,
        ]);
        $base['salary_structure'] = $this->salaryCalculator->buildSalaryStructureTable($sampleCalc);
        $base['net_take_home'] = 'Rs. '.number_format($sampleCalc['net_take_home_monthly'], 2).' / month';
        $base['monthly_ctc'] = 'Rs. '.number_format($sampleCalc['monthly_ctc'], 2).' / month';
        $base['annual_ctc'] = 'Rs. '.number_format($sampleCalc['annual_ctc'], 2).' / annum';
        $base['role_responsibilities'] = $this->salaryCalculator->defaultResponsibilitiesHtml($base['designation'] ?? 'Software Engineer');
        $base['issue_date'] = now()->format('d M Y');
        if ($signatory) {
            $base['signatory_name'] = $signatory->name;
            $base['signatory_designation'] = $signatory->designation;
        }

        return $base;
    }

    /**
     * Evaluate conditionals ({{#if var}}...{{/if}}), replace variables, sanitize HTML,
     * and guarantee zero unresolved {{...}} placeholders remain in output.
     *
     * @param  array<string, string>  $context
     */
    public function renderHtml(string $templateHtml, array $context, bool $allowHtmlVariables = true): string
    {
        $html = $this->evaluateConditionals($templateHtml, $context);

        $html = preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function (array $m) use ($context, $allowHtmlVariables): string {
            $key = $m[1];
            if (! array_key_exists($key, $context)) {
                return '';
            }

            $val = (string) $context[$key];
            if (in_array($key, ['company_logo', 'salary_structure', 'role_responsibilities'], true) && $allowHtmlVariables) {
                return $val;
            }

            return nl2br(e($val));
        }, $html) ?? $html;

        // Strip any malformed/remaining {{...}} syntax so nothing leaks into PDF
        $html = preg_replace('/\{\{[^}]*\}\}/', '', $html) ?? $html;

        return $this->sanitizeHtml($html);
    }

    /**
     * Render plain text subject lines safely without HTML tags.
     *
     * @param  array<string, string>  $context
     */
    public function renderText(string $templateText, array $context): string
    {
        $text = $this->evaluateConditionals($templateText, $context);
        $text = preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function (array $m) use ($context): string {
            $key = $m[1];
            if ($key === 'company_logo') {
                return '';
            }

            return trim((string) ($context[$key] ?? ''));
        }, $text) ?? $text;

        $text = preg_replace('/\{\{[^}]*\}\}/', '', $text) ?? $text;

        return trim(strip_tags($text));
    }

    /**
     * Detect placeholders in template HTML that are outside the documented catalog.
     *
     * @return array<int, string>
     */
    public function detectUnknownVariables(string $templateHtml): array
    {
        $known = array_keys($this->catalog());
        preg_match_all('/\{\{\s*(?:#(?:if|unless)\s+|\/(?:if|unless))?([a-zA-Z0-9_]+)?\s*\}\}/', $templateHtml, $matches);
        $found = array_filter(array_unique($matches[1] ?? []));

        return array_values(array_diff($found, $known));
    }

    /**
     * Remove dangerous HTML tags/attributes while keeping rich formatting intact.
     */
    public function sanitizeHtml(string $html): string
    {
        $clean = preg_replace('#<(script|iframe|object|embed|form|input|button)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $clean = preg_replace('#<(script|iframe|object|embed|input)\b[^>]*/?>#is', '', $clean) ?? $clean;
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(["\']).*?\1/is', '', $clean) ?? $clean;
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*[^\s>]+/is', '', $clean) ?? $clean;
        $clean = preg_replace('/javascript\s*:/i', '', $clean) ?? $clean;

        return $clean;
    }

    /**
     * @param  array<string, string>  $context
     */
    private function evaluateConditionals(string $content, array $context): string
    {
        $guard = 0;
        while ($guard < 10 && preg_match('/\{\{\s*#(if|unless)\s+([a-zA-Z0-9_]+)\s*\}\}(.*?)\{\{\s*\/\1\s*\}\}/s', $content)) {
            $guard++;
            $content = preg_replace_callback(
                '/\{\{\s*#(if|unless)\s+([a-zA-Z0-9_]+)\s*\}\}(.*?)\{\{\s*\/\1\s*\}\}/s',
                function (array $m) use ($context): string {
                    $directive = $m[1];
                    $key = $m[2];
                    $inner = $m[3];
                    $value = trim((string) ($context[$key] ?? ''));
                    $isTruthy = $value !== '' && $value !== '0' && strtolower($value) !== 'false';

                    if ($directive === 'if') {
                        return $isTruthy ? $inner : '';
                    }

                    return ! $isTruthy ? $inner : '';
                },
                $content
            ) ?? $content;
        }

        return $content;
    }

    private function formatDateValue(mixed $date): string
    {
        if ($date instanceof CarbonInterface) {
            return $date->format('d M Y');
        }

        if (is_string($date) && trim($date) !== '') {
            return date('d M Y', strtotime($date)) ?: $date;
        }

        return '';
    }

    /**
     * Synchronize alias keys, OfferSalaryCalculatorService breakup, HR defaults & role responsibilities.
     *
     * @param  array<string, string>  $raw
     * @param  array<string, bool>  $flags
     * @param  array<string, mixed>  $overrides
     * @return array<string, string>
     */
    private function finalizeDerivedOfferContext(array $raw, array $flags = [], ?Employee $employee = null, array $overrides = []): array
    {
        $annualWasExplicit = $flags['annual'] ?? false;
        $monthlyWasExplicit = $flags['monthly'] ?? false;
        $componentsWereExplicit = $flags['components'] ?? false;

        if (($flags['emp_desig'] ?? false) && ! ($flags['desig_alias'] ?? false)) {
            $raw['designation'] = $raw['employee_designation'] ?? '';
        } elseif (($flags['desig_alias'] ?? false) && ! ($flags['emp_desig'] ?? false)) {
            $raw['employee_designation'] = $raw['designation'] ?? '';
        } else {
            $raw['designation'] = ($raw['designation'] ?? '') !== '' ? $raw['designation'] : ($raw['employee_designation'] ?? '');
            $raw['employee_designation'] = ($raw['employee_designation'] ?? '') !== '' ? $raw['employee_designation'] : $raw['designation'];
        }

        if (($flags['emp_dept'] ?? false) && ! ($flags['dept_alias'] ?? false)) {
            $raw['department'] = $raw['employee_department'] ?? '';
        } elseif (($flags['dept_alias'] ?? false) && ! ($flags['emp_dept'] ?? false)) {
            $raw['employee_department'] = $raw['department'] ?? '';
        } else {
            $raw['department'] = ($raw['department'] ?? '') !== '' ? $raw['department'] : ($raw['employee_department'] ?? '');
            $raw['employee_department'] = ($raw['employee_department'] ?? '') !== '' ? $raw['employee_department'] : $raw['department'];
        }

        if ((($flags['emp_dept'] ?? false) || ($flags['dept_alias'] ?? false)) && ! ($flags['rep_dept'] ?? false) && ! $employee?->reportingManager?->department_id) {
            $raw['reporting_department'] = $raw['department'];
        } elseif (($raw['reporting_department'] ?? '') === '') {
            $raw['reporting_department'] = $raw['department'];
        }

        $raw['offer_letter_number'] = ($raw['offer_letter_number'] ?? '') !== '' ? $raw['offer_letter_number'] : ($raw['document_number'] ?? '');
        $raw['document_number'] = ($raw['document_number'] ?? '') !== '' && $raw['document_number'] !== 'DRAFT-PENDING'
            ? $raw['document_number']
            : $raw['offer_letter_number'];

        if (($raw['work_location'] ?? '') === '') {
            $raw['work_location'] = $raw['company_address'] ?? '';
        }

        // Format or default Designation-specific Responsibilities (editable by HR)
        if (($raw['role_responsibilities'] ?? '') !== '') {
            $raw['role_responsibilities'] = $this->normalizeResponsibilitiesHtml($raw['role_responsibilities']);
        } else {
            $raw['role_responsibilities'] = $this->salaryCalculator->defaultResponsibilitiesHtml($raw['designation']);
        }

        $calcOverrides = [
            'pf_applicable' => $overrides['pf_applicable'] ?? null,
            'esi_applicable' => $overrides['esi_applicable'] ?? null,
            'pt_applicable' => $overrides['pt_applicable'] ?? null,
            'tds_applicable' => $overrides['tds_applicable'] ?? null,
            'gratuity' => $overrides['gratuity'] ?? null,
            'other_employer_benefits' => $overrides['other_employer_benefits'] ?? null,
        ];
        if ($annualWasExplicit) {
            $calcOverrides['annual_ctc'] = $overrides['annual_ctc'];
        }
        if ($monthlyWasExplicit) {
            $calcOverrides['monthly_salary'] = $overrides['monthly_salary'] ?? ($overrides['salary'] ?? null);
        }
        if ($componentsWereExplicit) {
            foreach (['basic_salary', 'hra', 'special_allowance', 'other_allowances', 'allowances'] as $compKey) {
                if (array_key_exists($compKey, $overrides) && trim((string) $overrides[$compKey]) !== '') {
                    $calcOverrides[$compKey] = $overrides[$compKey];
                }
            }
        }
        if (array_key_exists('deductions', $overrides) && trim((string) $overrides['deductions']) !== '') {
            $calcOverrides['deductions'] = $overrides['deductions'];
        }

        $calc = $this->salaryCalculator->calculate($employee, $calcOverrides);

        $fmtMonth = fn (float $amt): string => $amt > 0 ? 'Rs. '.number_format($amt, 2).' / month' : '';
        $fmtFlat = fn (float $amt): string => $amt > 0 ? 'Rs. '.number_format($amt, 2) : '';

        $raw['basic_salary'] = $fmtFlat((float) $calc['basic_salary']);
        $raw['hra'] = $fmtFlat((float) $calc['hra']);
        $raw['special_allowance'] = $fmtFlat((float) $calc['special_allowance']);
        $raw['other_allowances'] = $fmtFlat((float) $calc['other_allowances']);
        $raw['allowances'] = $fmtFlat((float) $calc['total_allowances']);
        $raw['employer_pf'] = $fmtFlat((float) $calc['pf_employer']);
        $raw['employer_esi'] = $fmtFlat((float) $calc['esi_employer']);
        $raw['employee_pf'] = $fmtFlat((float) $calc['pf_employee']);
        $raw['employee_esi'] = $fmtFlat((float) $calc['esi_employee']);
        $raw['professional_tax'] = $fmtFlat((float) $calc['professional_tax']);
        $raw['deductions'] = $fmtFlat((float) $calc['total_deductions_monthly']);
        $raw['monthly_salary'] = $fmtMonth((float) $calc['gross_monthly']);
        $raw['salary'] = $raw['monthly_salary'];
        $raw['monthly_ctc'] = $fmtMonth((float) $calc['monthly_ctc']);
        $raw['annual_ctc'] = $calc['annual_ctc'] > 0 ? 'Rs. '.number_format((float) $calc['annual_ctc'], 2).' / annum' : '';
        $raw['net_take_home'] = $fmtMonth((float) $calc['net_take_home_monthly']);

        $mode = ($raw['salary_presentation'] ?? 'annual_ctc') === 'monthly' ? 'monthly' : 'annual_ctc';
        if (($raw['salary_structure'] ?? '') === '' && $mode === 'annual_ctc' && $calc['gross_monthly'] > 0) {
            $raw['salary_structure'] = $this->salaryCalculator->buildSalaryStructureTable($calc);
        }

        return $raw;
    }

    private function resolveLeavePolicySummary(): string
    {
        if (! Schema::hasTable('leave_types')) {
            return 'Paid casual, sick, and earned leave entitlements apply strictly as per RS ORANGETECH HR Policy.';
        }

        $types = LeaveType::where('is_active', true)->where('is_paid', true)->orderBy('id')->get();
        if ($types->isEmpty()) {
            return 'Leave entitlements and holidays apply strictly in accordance with RS ORANGETECH HR Policy.';
        }

        $parts = $types->map(function (LeaveType $lt): string {
            $quota = rtrim(rtrim(number_format((float) $lt->annual_quota, 1), '0'), '.');

            return "{$lt->name}: {$quota} days/year";
        })->all();

        return implode('; ', $parts);
    }

    private function normalizeResponsibilitiesHtml(string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/<(ul|ol|li|p)\b/i', $trimmed)) {
            return $this->sanitizeHtml($trimmed);
        }

        $lines = preg_split('/\r\n|\r|\n/', $trimmed) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $clean = trim(ltrim(trim($line), "-•*\t "));
            if ($clean !== '') {
                $items[] = '<li>'.e($clean).'</li>';
            }
        }

        return $items !== [] ? '<ul>'.implode('', $items).'</ul>' : '';
    }

    /**
     * Validate mandatory Offer Letter context values before PDF submission/issuance.
     *
     * @param  array<string, string>  $context
     * @return array<string, string> Map of field label => error message
     */
    public function missingOfferFields(array $context): array
    {
        $required = [
            'employee_name' => 'Employee name',
            'employee_address' => 'Employee address',
            'designation' => 'Designation',
            'joining_date' => 'Joining date',
            'probation_period' => 'Probation duration',
            'notice_period' => 'Notice period',
            'working_days' => 'Working days',
            'working_hours' => 'Working hours',
            'reporting_manager' => 'Reporting manager',
        ];

        $missing = [];
        foreach ($required as $key => $label) {
            if (trim((string) ($context[$key] ?? '')) === '') {
                $missing[$key] = "{$label} is required before generating the Offer Letter PDF.";
            }
        }

        if (trim((string) ($context['employee_email'] ?? '')) === '') {
            $missing['employee_email'] = 'Employee email address is required before generating the Offer Letter PDF.';
        }

        if (trim((string) ($context['employee_phone'] ?? '')) === '') {
            $missing['employee_phone'] = 'Employee contact phone number is required before generating the Offer Letter PDF.';
        }

        if (trim((string) ($context['annual_ctc'] ?? '')) === '' && trim((string) ($context['monthly_salary'] ?? '')) === '') {
            $missing['annual_ctc'] = 'Salary structure (Annual CTC or Monthly Gross Salary) is required before generating the Offer Letter PDF.';
        }

        return $missing;
    }
}
