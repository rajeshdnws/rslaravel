<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHrDocumentWizardRequest;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\HrConfiguration;
use App\Models\HrDocuments\HrDocumentApproval;
use App\Models\HrDocuments\HrDocumentCategory;
use App\Models\HrDocuments\HrDocumentSignatory;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use App\Models\Payroll\PayrollConfiguration;
use App\Services\HrDocuments\DocumentNumberGeneratorService;
use App\Services\HrDocuments\HrDocumentPdfService;
use App\Services\HrDocuments\OfferSalaryCalculatorService;
use App\Services\HrDocuments\TemplateVariableResolverService;
use App\Services\Security\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HrDocumentWizardController extends Controller
{
    public function __construct(
        protected TemplateVariableResolverService $resolver,
        protected HrDocumentPdfService $pdfService,
        protected DocumentNumberGeneratorService $numbers,
        protected OfferSalaryCalculatorService $salaryCalculator
    ) {}

    public function create(Request $request): View
    {
        return $this->wizardView(new HrGeneratedDocument([
            'recipient_type' => $request->string('recipient_type', 'employee')->toString(),
            'employee_id' => $request->integer('employee_id') ?: null,
            'category_id' => $request->integer('category_id') ?: null,
            'document_type_id' => $request->integer('document_type_id') ?: null,
            'issue_date' => now()->toDateString(),
        ]));
    }

    public function edit(HrGeneratedDocument $document): View|RedirectResponse
    {
        Gate::authorize('update', $document);
        $document->load(['employee', 'template', 'templateVersion', 'documentType']);

        return $this->wizardView($document);
    }

    public function recipientData(Employee $employee): JsonResponse
    {
        $employee->load(['department', 'designation', 'reportingManager.department', 'reportingManager.designation', 'currentSalaryStructure']);

        $start = $employee->internship_start_date ?? $employee->joining_date;
        $end = $employee->internship_end_date;
        $calc = $this->salaryCalculator->calculate($employee);
        $hrConfig = HrConfiguration::current();

        $fmtMonth = fn (float $amt): string => $amt > 0 ? 'Rs. '.number_format($amt, 2).' / month' : '';
        $fmtFlat = fn (float $amt): string => $amt > 0 ? 'Rs. '.number_format($amt, 2) : '';
        $desigName = (string) ($employee->designation?->name ?? '');
        $respHtml = $this->salaryCalculator->defaultResponsibilitiesHtml($desigName);
        $respText = trim(strip_tags(str_replace(['</li>', '<li>'], ["\n", ''], $respHtml)));
        $manager = $employee->reportingManager;
        $managerLabel = '';
        if ($manager) {
            $mgrDesig = trim((string) ($manager->designation?->name ?? ''));
            $managerLabel = $mgrDesig !== '' ? "{$manager->fullName()} ({$mgrDesig})" : $manager->fullName();
        }
        $probMonths = (int) ($hrConfig->probation_period_months ?: 3);
        $probNoticeDays = (int) ($hrConfig->probation_notice_days ?? 15);
        $confNoticeDays = (int) ($hrConfig->notice_period_days ?: 60);

        return response()->json([
            'id' => $employee->id,
            'recipient_type' => in_array($employee->employment_type, ['intern', 'trainee'], true) ? $employee->employment_type : 'employee',
            'employee_id' => $employee->employee_code,
            'employee_name' => $employee->fullName(),
            'employee_email' => $employee->email,
            'employee_phone' => $employee->phone ?? '',
            'employee_address' => $employee->address ?? '',
            'employee_designation' => $desigName,
            'employee_department' => $employee->department?->name ?? '',
            'reporting_department' => $manager?->department?->name ?? ($employee->department?->name ?? ''),
            'employment_type' => $employee->employmentTypeLabel(),
            'joining_date' => $employee->joining_date?->format('Y-m-d') ?? '',
            'internship_start_date' => $start?->format('Y-m-d') ?? '',
            'internship_end_date' => $end?->format('Y-m-d') ?? '',
            'internship_duration' => $this->calculateDurationText($start, $end),
            'salary' => $fmtMonth((float) $calc['gross_monthly']),
            'monthly_salary' => $fmtMonth((float) $calc['gross_monthly']),
            'monthly_ctc' => $fmtMonth((float) $calc['monthly_ctc']),
            'annual_ctc' => $calc['annual_ctc'] > 0 ? 'Rs. '.number_format((float) $calc['annual_ctc'], 2).' / annum' : '',
            'basic_salary' => $fmtFlat((float) $calc['basic_salary']),
            'hra' => $fmtFlat((float) $calc['hra']),
            'special_allowance' => $fmtFlat((float) $calc['special_allowance']),
            'other_allowances' => $fmtFlat((float) $calc['other_allowances']),
            'allowances' => $fmtFlat((float) $calc['total_allowances']),
            'gratuity' => $fmtFlat((float) ($calc['gratuity'] ?? 0)),
            'other_employer_benefits' => $fmtFlat((float) ($calc['other_employer_benefits'] ?? 0)),
            'deductions' => $fmtFlat((float) $calc['total_deductions_monthly']),
            'net_take_home' => $fmtMonth((float) $calc['net_take_home_monthly']),
            'pf_applicable' => $calc['pf_applicable'] ? '1' : '0',
            'esi_applicable' => $calc['esi_applicable'] ? '1' : '0',
            'pt_applicable' => $calc['pt_applicable'] ? '1' : '0',
            'salary_presentation' => 'annual_ctc',
            'probation_period' => $probMonths.' Month'.($probMonths === 1 ? '' : 's'),
            'probation_notice_period' => $probNoticeDays.' Calendar Days',
            'notice_period' => $confNoticeDays.' Calendar Days',
            'working_days' => $hrConfig->workingDaysLabel(),
            'working_hours' => $hrConfig->workingHoursLabel(),
            'weekly_off' => $hrConfig->weeklyOffLabel(),
            'role_responsibilities' => $respText,
            'stipend' => $employee->stipend_monthly !== null ? 'Rs. '.number_format((float) $employee->stipend_monthly, 2).' / month' : '',
            'reporting_manager' => $managerLabel,
            'training_domain' => $employee->training_domain ?? '',
            'college_institution' => $employee->college_institution ?? '',
        ]);
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template_id' => ['required', 'integer', 'exists:hr_document_templates,id'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'signatory_id' => ['nullable', 'integer', 'exists:hr_document_signatories,id'],
            'document_title' => ['nullable', 'string', 'max:200'],
            'issue_date' => ['nullable', 'date'],
            'custom_body_html' => ['nullable', 'string', 'max:100000'],
            'overrides' => ['nullable', 'array'],
        ]);

        $template = HrDocumentTemplate::with(['activeVersion', 'documentType', 'signatory'])->findOrFail($validated['template_id']);
        $version = $template->activeVersion ?? $template->versions()->firstOrFail();
        $employee = ! empty($validated['employee_id']) ? Employee::find($validated['employee_id']) : null;
        $signatory = ! empty($validated['signatory_id'])
            ? HrDocumentSignatory::find($validated['signatory_id'])
            : ($template->signatory ?? HrDocumentSignatory::where('is_default', true)->first());

        $issueDate = ! empty($validated['issue_date']) ? Carbon::parse($validated['issue_date']) : now();
        $previewNumber = $template->documentType
            ? $this->numbers->previewFormat($template->documentType, $issueDate)
            : 'PREVIEW-0001';

        $overrides = $this->normalizeOverrides($validated['overrides'] ?? [], $issueDate, $previewNumber);
        $overrides['document_version'] = 'v'.($version->version_number ?? 1).'.0';
        $context = $this->resolver->buildContext($employee, $signatory, $overrides);

        $subjectSource = ! empty($validated['document_title']) ? $validated['document_title'] : $version->subject_line;
        $bodySource = ! empty($validated['custom_body_html']) ? $validated['custom_body_html'] : $version->body_html;

        $renderedSubject = $this->resolver->renderText($subjectSource, $context);
        $renderedBody = $this->resolver->renderHtml($bodySource, $context);
        $renderedHeader = $version->header_html ? $this->resolver->renderHtml($version->header_html, $context) : '';
        $renderedFooter = $version->footer_html ? $this->resolver->renderHtml($version->footer_html, $context) : '';

        $html = $this->pdfService->renderViewHtml(
            template: $template,
            signatory: $signatory,
            context: $context,
            renderedSubject: $renderedSubject,
            renderedBody: $renderedBody,
            renderedHeader: $renderedHeader,
            renderedFooter: $renderedFooter,
            customCss: (string) ($version->custom_css ?? ''),
            documentNumber: $previewNumber,
            issueDateDisplay: $issueDate->format('d-m-Y'),
            recipientName: $context['employee_name'] ?? '',
            recipientCode: $context['employee_id'] ?? '',
            recipientEmail: $context['employee_email'] ?? '',
        );

        return response()->json([
            'subject' => $renderedSubject,
            'preview_number' => $previewNumber,
            'html' => $html,
        ]);
    }

    public function store(StoreHrDocumentWizardRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $document = DB::transaction(function () use ($validated, $user): HrGeneratedDocument {
            return $this->persistDocument(new HrGeneratedDocument(), $validated, $user);
        });

        return redirect()
            ->route('admin.hr.documents.show', $document)
            ->with('status', $document->status === HrGeneratedDocument::STATUS_SUBMITTED
                ? "Document '{$document->document_title}' generated and submitted for approval."
                : "Draft document '{$document->document_title}' saved.");
    }

    public function update(StoreHrDocumentWizardRequest $request, HrGeneratedDocument $document): RedirectResponse
    {
        Gate::authorize('update', $document);
        $validated = $request->validated();
        $user = $request->user();

        $document = DB::transaction(function () use ($document, $validated, $user): HrGeneratedDocument {
            return $this->persistDocument($document, $validated, $user);
        });

        return redirect()
            ->route('admin.hr.documents.show', $document)
            ->with('status', "Document '{$document->document_title}' updated ({$document->statusLabel()}).");
    }

    private function wizardView(HrGeneratedDocument $document): View
    {
        $categories = HrDocumentCategory::where('is_active', true)->orderBy('sort_order')->get();
        $documentTypes = HrDocumentType::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $templates = HrDocumentTemplate::with(['activeVersion', 'signatory'])
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $employees = Employee::with(['department:id,name', 'designation:id,name', 'reportingManager:id,first_name,last_name'])
            ->orderBy('first_name')
            ->get();

        $signatories = HrDocumentSignatory::where('is_active', true)->orderByDesc('is_default')->orderBy('name')->get();

        $departments = Department::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $designations = Designation::with('department:id,name')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'department_id', 'name', 'level']);

        $departmentOptions = $departments->pluck('name')->filter()->unique()->values()->all();
        if ($departmentOptions === []) {
            $departmentOptions = [
                'Executive Leadership',
                'Software Engineering',
                'Mobile App Development',
                'AI & Data Automation',
                'Quality Assurance & Testing',
                'DevOps & Cloud Infrastructure',
                'UI/UX & Product Design',
                'Project & Product Management',
                'Sales & Business Development',
                'HR, Admin & Finance',
                'Internship & Trainee Program',
            ];
        }

        $groupedDesignations = [];
        $seenDesig = [];
        foreach ($designations as $desig) {
            $group = $desig->department?->name ?: 'General Roles';
            $groupedDesignations[$group][] = $desig->name;
            $seenDesig[strtolower($desig->name)] = true;
        }

        $supplementalRoles = [
            'Chief Executive Officer',
            'Chief Technology Officer',
            'VP of Engineering',
            'Engineering Manager',
            'Tech Lead',
            'Solutions Architect',
            'Senior Software Engineer',
            'Full Stack Software Engineer',
            'Senior Laravel Developer',
            'Laravel Developer',
            'Backend Developer',
            'Frontend Developer',
            'React.js Developer',
            'Node.js Developer',
            'Mobile App Developer',
            'Senior Mobile App Developer',
            'AI / ML Engineer',
            'QA Test Engineer',
            'Senior Automation QA Engineer',
            'QA Lead',
            'DevOps & Cloud Engineer',
            'UI/UX Designer',
            'Senior UI/UX Designer',
            'Business Analyst',
            'Project Manager',
            'Product Manager',
            'Business Development Executive',
            'Business Development Manager',
            'Digital Marketing & SEO Specialist',
            'HR Executive',
            'HR Manager',
            'Accounts & Finance Executive',
            'Finance Manager',
            'Software Development Intern',
            'Full Stack Trainee Intern',
            'QA & Automation Intern',
            'UI/UX Product Design Intern',
        ];
        foreach ($supplementalRoles as $roleName) {
            if (! isset($seenDesig[strtolower($roleName)])) {
                $groupedDesignations['Standard IT & Corporate Roles'][] = $roleName;
                $seenDesig[strtolower($roleName)] = true;
            }
        }

        $employmentTypes = array_values(Employee::EMPLOYMENT_TYPES);

        $hrConfig = HrConfiguration::current();
        $payrollConfig = Schema::hasTable('payroll_configurations') ? PayrollConfiguration::current() : null;
        $defaultAcceptanceDeadline = $document->acceptance_deadline?->toDateString()
            ?? ($document->exists ? '' : now()->addDays(max(1, (int) ($hrConfig->offer_validity_days ?? 7)))->toDateString());

        return view('admin.hr.documents.wizard', [
            'document' => $document,
            'categories' => $categories,
            'documentTypes' => $documentTypes,
            'templates' => $templates,
            'employees' => $employees,
            'signatories' => $signatories,
            'departmentOptions' => $departmentOptions,
            'groupedDesignations' => $groupedDesignations,
            'employmentTypes' => $employmentTypes,
            'hrConfig' => $hrConfig,
            'payrollConfig' => $payrollConfig,
            'defaultAcceptanceDeadline' => $defaultAcceptanceDeadline,
            'payload' => $document->payload_json ?? [],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function persistDocument(HrGeneratedDocument $document, array $validated, \App\Models\User $actor): HrGeneratedDocument
    {
        $isNew = ! $document->exists;
        $docType = HrDocumentType::findOrFail($validated['document_type_id']);
        $template = HrDocumentTemplate::with(['activeVersion', 'signatory'])->findOrFail($validated['template_id']);
        $version = $template->activeVersion ?? $template->versions()->firstOrFail();

        $employee = ! empty($validated['employee_id']) ? Employee::find($validated['employee_id']) : null;
        $signatory = ! empty($validated['signatory_id'])
            ? HrDocumentSignatory::find($validated['signatory_id'])
            : ($template->signatory ?? HrDocumentSignatory::where('is_default', true)->first());

        $issueDate = Carbon::parse($validated['issue_date']);
        $submit = $validated['action'] === 'submit';

        $docNumber = $document->document_number;
        if ($submit && ! $docNumber) {
            $docNumber = $this->numbers->nextNumber($docType, $issueDate);
        }

        $numberForRender = $docNumber ?: $this->numbers->previewFormat($docType, $issueDate);
        $rawOverrides = $validated['overrides'] ?? [];
        if (! empty($validated['acceptance_deadline']) && empty($rawOverrides['acceptance_deadline'])) {
            $rawOverrides['acceptance_deadline'] = $validated['acceptance_deadline'];
        }
        $overrides = $this->normalizeOverrides($rawOverrides, $issueDate, $numberForRender);
        $overrides['document_version'] = 'v'.($version->version_number ?? 1).'.0';
        $isOfferType = in_array($docType->code, ['EMP_OFFER', 'INT_OFFER'], true) || ! empty($overrides['acceptance_deadline']);
        $acceptanceStatus = $isOfferType
            ? ($submit
                ? (in_array($document->acceptance_status, [null, HrGeneratedDocument::ACCEPTANCE_DRAFT], true)
                    ? HrGeneratedDocument::ACCEPTANCE_PENDING
                    : $document->acceptance_status)
                : ($document->acceptance_status ?: HrGeneratedDocument::ACCEPTANCE_DRAFT))
            : $document->acceptance_status;
        if ($acceptanceStatus !== null && empty($overrides['acceptance_status'])) {
            $overrides['acceptance_status'] = HrGeneratedDocument::ACCEPTANCE_STATUSES[$acceptanceStatus] ?? ucfirst($acceptanceStatus);
        }
        $context = $this->resolver->buildContext($employee, $signatory, $overrides);

        $subjectSource = ! empty($validated['document_title']) ? $validated['document_title'] : $version->subject_line;
        $bodySource = ! empty($validated['custom_body_html']) ? $validated['custom_body_html'] : $version->body_html;

        $renderedSubject = $this->resolver->renderText($subjectSource, $context) ?: $docType->name;
        $renderedBody = $this->resolver->renderHtml($bodySource, $context);

        $recipientName = $context['employee_name'] ?: ($employee?->fullName() ?? 'Recipient');
        $recipientEmail = $context['employee_email'] ?: ($employee?->email ?? null);
        $recipientCode = $context['employee_id'] ?: ($employee?->employee_code ?? null);

        $status = $submit ? HrGeneratedDocument::STATUS_SUBMITTED : HrGeneratedDocument::STATUS_DRAFT;

        $document->fill([
            'document_number' => $docNumber,
            'document_title' => $renderedSubject,
            'category_id' => $docType->category_id,
            'document_type_id' => $docType->id,
            'template_id' => $template->id,
            'template_version_id' => $version->id,
            'signatory_id' => $signatory?->id,
            'recipient_type' => $validated['recipient_type'],
            'employee_id' => $employee?->id,
            'recipient_name' => $recipientName,
            'recipient_email' => $recipientEmail ?: null,
            'recipient_code' => $recipientCode ?: null,
            'status' => $status,
            'is_confidential' => (bool) $docType->is_confidential,
            'portal_visible' => (bool) $docType->portal_visible,
            'acceptance_status' => $acceptanceStatus,
            'acceptance_deadline' => $validated['acceptance_deadline'] ?? $this->parseOptionalDate($rawOverrides['acceptance_deadline'] ?? null)?->toDateString(),
            'issue_date' => $issueDate->toDateString(),
            'effective_date' => $validated['effective_date'] ?? null,
            'payload_json' => $context,
            'rendered_subject' => $renderedSubject,
            'rendered_body_html' => $renderedBody,
            'prepared_by' => $isNew ? $actor->id : $document->prepared_by,
            'submitted_at' => $submit ? now() : $document->submitted_at,
        ]);

        $document->save();

        // Generate private PDF snapshot for preview & verification
        $this->pdfService->generateAndStore($document);

        if ($submit) {
            HrDocumentApproval::create([
                'document_id' => $document->id,
                'step_order' => ((int) $document->approvals()->max('step_order')) + 1,
                'action' => 'submitted',
                'actor_id' => $actor->id,
                'remarks' => 'Submitted from Document Generation Wizard',
                'acted_at' => now(),
            ]);
        }

        AuditLogger::log(
            action: $isNew ? 'hr_document_generated' : 'hr_document_updated',
            auditable: $document,
            summary: ($submit ? 'Submitted' : 'Saved draft')." HR document {$document->document_title} ({$recipientName})"
        );

        return $document->fresh();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function normalizeOverrides(array $overrides, Carbon $issueDate, string $docNumber): array
    {
        $clean = [];
        foreach ($overrides as $k => $v) {
            if (is_string($k)) {
                $clean[$k] = trim((string) ($v ?? ''));
            }
        }

        $intStart = $this->parseOptionalDate($clean['internship_start_date'] ?? null);
        $intEnd = $this->parseOptionalDate($clean['internship_end_date'] ?? null);
        if (($clean['internship_duration'] ?? '') === '' && $intStart && $intEnd) {
            $clean['internship_duration'] = $this->calculateDurationText($intStart, $intEnd);
        }

        $joinDate = $this->parseOptionalDate($clean['joining_date'] ?? null);
        $lastWorkDate = $this->parseOptionalDate($clean['last_working_date'] ?? null);
        if (($clean['experience_duration'] ?? '') === '' && $joinDate && $lastWorkDate) {
            $clean['experience_duration'] = $this->calculateDurationText($joinDate, $lastWorkDate);
        }

        foreach (['joining_date', 'internship_start_date', 'internship_end_date', 'last_working_date', 'acceptance_deadline'] as $dateKey) {
            if (! empty($clean[$dateKey]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean[$dateKey])) {
                $clean[$dateKey] = Carbon::parse($clean[$dateKey])->format('d M Y');
            }
        }

        if (($clean['employee_designation'] ?? '') !== '' && ($clean['designation'] ?? '') === '') {
            $clean['designation'] = $clean['employee_designation'];
        }
        if (($clean['employee_department'] ?? '') !== '' && ($clean['department'] ?? '') === '') {
            $clean['department'] = $clean['employee_department'];
        }
        if (($clean['salary'] ?? '') !== '' && ($clean['monthly_salary'] ?? '') === '') {
            $clean['monthly_salary'] = $clean['salary'];
        }
        if (($clean['monthly_salary'] ?? '') !== '' && ($clean['salary'] ?? '') === '') {
            $clean['salary'] = $clean['monthly_salary'];
        }

        $clean['issue_date'] = $issueDate->format('d-m-Y');
        $clean['document_number'] = $docNumber;

        return $clean;
    }

    private function parseOptionalDate(?string $value): ?Carbon
    {
        if (! $value || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function calculateDurationText(?Carbon $start, ?Carbon $end): string
    {
        if (! $start || ! $end || $end->lt($start)) {
            return '';
        }

        $calcEnd = ($start->day === 1 && $end->isLastOfMonth())
            ? $end->copy()->addDay()
            : $end->copy();

        $diff = $start->diff($calcEnd);
        $parts = [];
        if ($diff->y > 0) {
            $parts[] = $diff->y.' Year'.($diff->y > 1 ? 's' : '');
        }
        if ($diff->m > 0) {
            $parts[] = $diff->m.' Month'.($diff->m > 1 ? 's' : '');
        }
        if ($diff->d > 0 && $diff->y === 0) {
            $parts[] = $diff->d.' Day'.($diff->d > 1 ? 's' : '');
        }

        return $parts !== [] ? implode(' ', $parts) : '1 Day';
    }
}
