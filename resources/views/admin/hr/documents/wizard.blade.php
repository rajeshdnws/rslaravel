@extends('admin.layout', [
    'heading' => $document->exists ? 'Edit Draft Document' : 'Generate New Document',
    'title' => $document->exists ? 'Edit Draft Document' : 'Generate New Document',
])

@section('content')
@php
    $isEdit = $document->exists;
    $empJson = $employees->map(fn ($e) => [
        'id' => $e->id,
        'code' => $e->employee_code,
        'name' => $e->fullName(),
        'email' => $e->email,
        'type' => in_array($e->employment_type, ['intern', 'trainee'], true) ? $e->employment_type : 'employee',
        'label' => $e->employee_code.' — '.$e->fullName().' ('.$e->employmentTypeLabel().')',
    ])->values();

    $typesJson = $documentTypes->map(fn ($t) => [
        'id' => $t->id,
        'category_id' => $t->category_id,
        'name' => $t->name,
        'code' => $t->code,
        'scope' => $t->recipient_scope,
        'prefix' => $t->number_prefix,
        'default_template_id' => $t->default_template_id,
        'is_confidential' => $t->is_confidential,
        'requires_approval' => $t->requires_approval,
    ])->values();

    $templatesJson = $templates->map(fn ($tpl) => [
        'id' => $tpl->id,
        'document_type_id' => $tpl->document_type_id,
        'name' => $tpl->name,
        'orientation' => $tpl->orientation,
        'signatory_id' => $tpl->signatory_id,
        'is_default' => $tpl->is_default,
        'subject' => $tpl->activeVersion?->subject_line ?? '',
    ])->values();

    $toInputDate = static function (?string $raw): string {
        if (! $raw || trim($raw) === '') {
            return '';
        }
        try {
            return \Carbon\Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable) {
            return '';
        }
    };
@endphp

<x-admin.page-header
    eyebrow="AUTOMATED LETTER & CERTIFICATE WIZARD"
    :title="$isEdit ? 'Revise Draft: '.$document->document_title : 'Generate New HR Document'"
    subtitle="Step-by-step creation with auto-populated employee/intern records, live A4 preview, and approval submission."
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.index') }}">All Documents</a>
    </x-slot:actions>
</x-admin.page-header>

@if ($errors->any())
    <x-admin.alert type="error">
        @if ($errors->count() === 1)
            {{ $errors->first() }}
        @else
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        @endif
    </x-admin.alert>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.hr.documents.update', $document) : route('admin.hr.documents.store') }}" id="hr-doc-wizard-form">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div style="display:grid; gap:18px;">
        {{-- STEPS 1 & 2: RECIPIENT --}}
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Step 1 &amp; 2: Recipient Type &amp; Profile Auto-Fill</h2>
            </div>
            <div class="invoice-form-grid">
                <label>
                    1. Recipient Type *
                    <select name="recipient_type" id="wiz-recipient-type" required>
                        @foreach (\App\Models\HrDocuments\HrGeneratedDocument::RECIPIENT_TYPES as $rKey => $rLabel)
                            <option value="{{ $rKey }}" @selected(old('recipient_type', $document->recipient_type ?: 'employee') === $rKey)>{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    2. Search Recipient (Name / ID / Email)
                    <input type="search" id="wiz-recipient-search" placeholder="Filter by name, EMP-ID, email...">
                </label>

                <label id="wiz-employee-wrap">
                    <span id="wiz-employee-label">Select Employee / Intern *</span>
                    <select name="employee_id" id="wiz-employee-id">
                        <option value="">Choose recipient...</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}" @selected((int) old('employee_id', $document->employee_id) === $emp->id)>
                                {{ $emp->employee_code }} — {{ $emp->fullName() }} ({{ $emp->email }})
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        {{-- STEPS 3, 4, 5: CATEGORY, TYPE, TEMPLATE --}}
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Step 3, 4 &amp; 5: Category, Document Type &amp; Template</h2>
            </div>
            <div class="invoice-form-grid">
                <label>
                    3. Document Category *
                    <select id="wiz-category-id">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $document->category_id) === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    4. Document Type *
                    <select name="document_type_id" id="wiz-type-id" required>
                        <option value="">Select document type...</option>
                        @foreach ($documentTypes as $dt)
                            <option value="{{ $dt->id }}" @selected((int) old('document_type_id', $document->document_type_id) === $dt->id)>
                                {{ $dt->name }} ({{ $dt->number_prefix }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    5. Document Template *
                    <select name="template_id" id="wiz-template-id" required>
                        <option value="">Select template...</option>
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->id }}" @selected((int) old('template_id', $document->template_id) === $tpl->id)>
                                {{ $tpl->name }} ({{ ucfirst($tpl->orientation) }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Authorized Signatory
                    <select name="signatory_id" id="wiz-signatory-id">
                        <option value="">Template Default</option>
                        @foreach ($signatories as $sig)
                            <option value="{{ $sig->id }}" @selected((int) old('signatory_id', $document->signatory_id) === $sig->id)>
                                {{ $sig->name }} — {{ $sig->designation }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        {{-- STEP 6: ADDITIONAL FIELDS --}}
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Step 6: Recipient &amp; Document Specific Details</h2>
            </div>
            <div class="invoice-form-grid">
                <label>
                    Recipient Full Name *
                    <input type="text" name="overrides[employee_name]" id="f-employee_name" value="{{ old('overrides.employee_name', $payload['employee_name'] ?? $document->recipient_name) }}" required>
                </label>
                <label>
                    Employee / Intern Code
                    <input type="text" name="overrides[employee_id]" id="f-employee_id" value="{{ old('overrides.employee_id', $payload['employee_id'] ?? $document->recipient_code) }}" placeholder="Optional for pre-joining candidates">
                </label>
                <label>
                    Recipient Email
                    <input type="email" name="overrides[employee_email]" id="f-employee_email" value="{{ old('overrides.employee_email', $payload['employee_email'] ?? $document->recipient_email) }}" placeholder="Personal or company email">
                </label>
                <label>
                    Recipient Phone
                    <input type="text" name="overrides[employee_phone]" id="f-employee_phone" value="{{ old('overrides.employee_phone', $payload['employee_phone'] ?? '') }}">
                </label>
                <label>
                    Recipient Address
                    <input type="text" name="overrides[employee_address]" id="f-employee_address" value="{{ old('overrides.employee_address', $payload['employee_address'] ?? '') }}">
                </label>
                @php
                    $selectedDesignation = (string) old('overrides.employee_designation', $payload['employee_designation'] ?? '');
                    $allGroupedDesigNames = collect($groupedDesignations)->flatten()->all();
                    $selectedDepartment = (string) old('overrides.employee_department', $payload['employee_department'] ?? '');
                    $selectedEmpType = (string) old('overrides.employment_type', $payload['employment_type'] ?? '');
                @endphp
                <label>
                    Designation / Role
                    <select name="overrides[employee_designation]" id="f-employee_designation">
                        <option value="">Select designation / role...</option>
                        @if ($selectedDesignation !== '' && ! in_array($selectedDesignation, $allGroupedDesigNames, true))
                            <option value="{{ $selectedDesignation }}" data-dept="" selected>{{ $selectedDesignation }}</option>
                        @endif
                        @foreach ($groupedDesignations as $groupLabel => $roleNames)
                            <optgroup label="{{ $groupLabel }}">
                                @foreach ($roleNames as $roleName)
                                    <option value="{{ $roleName }}" data-dept="{{ $groupLabel !== 'Standard IT & Corporate Roles' ? $groupLabel : '' }}" @selected($selectedDesignation === $roleName)>{{ $roleName }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </label>
                <label>
                    Department
                    <select name="overrides[employee_department]" id="f-employee_department">
                        <option value="">Select department...</option>
                        @if ($selectedDepartment !== '' && ! in_array($selectedDepartment, $departmentOptions, true))
                            <option value="{{ $selectedDepartment }}" selected>{{ $selectedDepartment }}</option>
                        @endif
                        @foreach ($departmentOptions as $deptName)
                            <option value="{{ $deptName }}" @selected($selectedDepartment === $deptName)>{{ $deptName }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Employment Type
                    <select name="overrides[employment_type]" id="f-employment_type">
                        <option value="">Select employment type...</option>
                        @if ($selectedEmpType !== '' && ! in_array($selectedEmpType, $employmentTypes, true))
                            <option value="{{ $selectedEmpType }}" selected>{{ $selectedEmpType }}</option>
                        @endif
                        @foreach ($employmentTypes as $empTypeLabel)
                            <option value="{{ $empTypeLabel }}" @selected($selectedEmpType === $empTypeLabel)>{{ $empTypeLabel }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Work Location
                    <input type="text" name="overrides[work_location]" id="f-work_location" value="{{ old('overrides.work_location', $payload['work_location'] ?? '') }}" placeholder="Defaults to company office address">
                </label>
                <label>
                    Reporting Manager / Mentor
                    <input type="text" name="overrides[reporting_manager]" id="f-reporting_manager" value="{{ old('overrides.reporting_manager', $payload['reporting_manager'] ?? '') }}">
                </label>
                <label>
                    Reporting Department
                    <input type="text" name="overrides[reporting_department]" id="f-reporting_department" value="{{ old('overrides.reporting_department', $payload['reporting_department'] ?? '') }}" placeholder="Defaults to candidate department">
                </label>
                <label>
                    Issue Date *
                    <input type="date" name="issue_date" id="f-issue_date" value="{{ old('issue_date', $document->issue_date?->toDateString() ?? now()->toDateString()) }}" required>
                </label>
                <label>
                    Effective Date (Optional)
                    <input type="date" name="effective_date" id="f-effective_date" value="{{ old('effective_date', $document->effective_date?->toDateString()) }}">
                </label>
                <label>
                    Offer Acceptance Deadline
                    <input type="date" name="acceptance_deadline" id="f-acceptance_deadline" value="{{ old('acceptance_deadline', $defaultAcceptanceDeadline) }}">
                </label>
                <label>
                    Joining Date
                    <input type="date" name="overrides[joining_date]" id="f-joining_date" value="{{ old('overrides.joining_date', $toInputDate($payload['joining_date'] ?? null)) }}">
                </label>
                <label>
                    Probation Period
                    <input type="text" name="overrides[probation_period]" id="f-probation_period" value="{{ old('overrides.probation_period', $payload['probation_period'] ?? ($hrConfig->probation_period_months.' Month'.($hrConfig->probation_period_months === 1 ? '' : 's'))) }}" placeholder="e.g. 3 Months">
                </label>
                <label>
                    Notice Period (After Confirmation)
                    <input type="text" name="overrides[notice_period]" id="f-notice_period" value="{{ old('overrides.notice_period', $payload['notice_period'] ?? ($hrConfig->notice_period_days.' Calendar Days')) }}" placeholder="e.g. 60 Calendar Days">
                </label>
                <label>
                    Notice Period During Probation
                    <input type="text" name="overrides[probation_notice_period]" id="f-probation_notice_period" value="{{ old('overrides.probation_notice_period', $payload['probation_notice_period'] ?? ($hrConfig->probation_notice_days.' Calendar Days')) }}" placeholder="e.g. 15 Calendar Days">
                </label>
                <label>
                    Working Days
                    <input type="text" name="overrides[working_days]" id="f-working_days" value="{{ old('overrides.working_days', $payload['working_days'] ?? $hrConfig->workingDaysLabel()) }}" placeholder="e.g. Monday to Friday">
                </label>
                <label>
                    Working Hours
                    <input type="text" name="overrides[working_hours]" id="f-working_hours" value="{{ old('overrides.working_hours', $payload['working_hours'] ?? $hrConfig->workingHoursLabel()) }}" placeholder="e.g. 09:30 AM to 06:30 PM IST">
                </label>
                <label>
                    Weekly Off
                    <input type="text" name="overrides[weekly_off]" id="f-weekly_off" value="{{ old('overrides.weekly_off', $payload['weekly_off'] ?? $hrConfig->weeklyOffLabel()) }}" placeholder="e.g. Saturday &amp; Sunday">
                </label>
                <label>
                    Internship Start Date
                    <input type="date" name="overrides[internship_start_date]" id="f-internship_start_date" value="{{ old('overrides.internship_start_date', $toInputDate($payload['internship_start_date'] ?? null)) }}">
                </label>
                <label>
                    Internship End Date
                    <input type="date" name="overrides[internship_end_date]" id="f-internship_end_date" value="{{ old('overrides.internship_end_date', $toInputDate($payload['internship_end_date'] ?? null)) }}">
                </label>
                <label>
                    Internship / Experience Duration (Auto-Calculated)
                    <input type="text" name="overrides[internship_duration]" id="f-internship_duration" value="{{ old('overrides.internship_duration', $payload['internship_duration'] ?? '') }}" placeholder="Auto-calculated from dates (e.g. 6 Months)">
                </label>
                <input type="hidden" name="overrides[salary_presentation]" id="f-salary_presentation" value="annual_ctc">
                <label>
                    Annual CTC Package (₹ / Annum)
                    <input type="text" name="overrides[annual_ctc]" id="f-annual_ctc" value="{{ old('overrides.annual_ctc', $payload['annual_ctc'] ?? '') }}" placeholder="Enter Annual CTC e.g. 720000 (auto-calculates below)">
                </label>
                <label>
                    Gross Monthly Compensation (Auto-Calculated)
                    <input type="text" name="overrides[salary]" id="f-salary" value="{{ old('overrides.salary', $payload['salary'] ?? '') }}" placeholder="Auto-calculated from Annual CTC">
                </label>
                <label>
                    Basic Salary (Monthly — Auto 50%)
                    <input type="text" name="overrides[basic_salary]" id="f-basic_salary" value="{{ old('overrides.basic_salary', $payload['basic_salary'] ?? '') }}" placeholder="Auto-calculated from Annual CTC">
                </label>
                <label>
                    House Rent Allowance / HRA (Auto 25%)
                    <input type="text" name="overrides[hra]" id="f-hra" value="{{ old('overrides.hra', $payload['hra'] ?? '') }}" placeholder="Auto-calculated from Annual CTC">
                </label>
                <label>
                    Allowances &amp; Special Pay (Auto 25%)
                    <input type="text" name="overrides[allowances]" id="f-allowances" value="{{ old('overrides.allowances', $payload['allowances'] ?? '') }}" placeholder="Auto-calculated from Annual CTC">
                </label>
                <label>
                    Gratuity Provision (Monthly — Optional in CTC)
                    <input type="text" name="overrides[gratuity]" id="f-gratuity" value="{{ old('overrides.gratuity', $payload['gratuity'] ?? '') }}" placeholder="Only if included in CTC">
                </label>
                <label>
                    Other Employer Benefits (Monthly — Optional)
                    <input type="text" name="overrides[other_employer_benefits]" id="f-other_employer_benefits" value="{{ old('overrides.other_employer_benefits', $payload['other_employer_benefits'] ?? '') }}" placeholder="e.g. Health insurance contribution">
                </label>
                <label>
                    Other / Custom Deductions (Monthly)
                    <input type="text" name="overrides[deductions]" id="f-deductions" value="{{ old('overrides.deductions', $payload['deductions'] ?? '') }}" placeholder="Auto-calculated from statutory rules / custom">
                </label>
                <label>
                    Provident Fund (EPF) Applicable
                    @php($pfSel = old('overrides.pf_applicable', $payload['pf_applicable'] ?? '0'))
                    <select name="overrides[pf_applicable]" id="f-pf_applicable">
                        <option value="0" @selected($pfSel !== '1')>Not Applicable</option>
                        <option value="1" @selected($pfSel === '1')>Yes (Apply Payroll EPF Rules)</option>
                    </select>
                </label>
                <label>
                    ESI Applicable (Within Ceiling)
                    @php($esiSel = old('overrides.esi_applicable', $payload['esi_applicable'] ?? '0'))
                    <select name="overrides[esi_applicable]" id="f-esi_applicable">
                        <option value="0" @selected($esiSel !== '1')>Not Applicable</option>
                        <option value="1" @selected($esiSel === '1')>Yes (Apply Payroll ESI Rules)</option>
                    </select>
                </label>
                <label>
                    Professional Tax (PT) Applicable
                    @php($ptSel = old('overrides.pt_applicable', $payload['pt_applicable'] ?? '0'))
                    <select name="overrides[pt_applicable]" id="f-pt_applicable">
                        <option value="0" @selected($ptSel !== '1')>Not Applicable</option>
                        <option value="1" @selected($ptSel === '1')>Yes (Apply Configured PT Slabs)</option>
                    </select>
                </label>
                <label>
                    Monthly Stipend
                    <input type="text" name="overrides[stipend]" id="f-stipend" value="{{ old('overrides.stipend', $payload['stipend'] ?? '') }}">
                </label>
                <label>
                    Training / Skill Domain
                    <input type="text" name="overrides[training_domain]" id="f-training_domain" value="{{ old('overrides.training_domain', $payload['training_domain'] ?? '') }}" placeholder="e.g. Strong Backend development">
                </label>
                <label>
                    College / Institution
                    <input type="text" name="overrides[college_institution]" id="f-college_institution" value="{{ old('overrides.college_institution', $payload['college_institution'] ?? '') }}">
                </label>
                <label>
                    Last Working Date (Exit Docs)
                    <input type="date" name="overrides[last_working_date]" id="f-last_working_date" value="{{ old('overrides.last_working_date', $toInputDate($payload['last_working_date'] ?? null)) }}">
                </label>
                <label>
                    Total Experience Duration (Auto-Calculated)
                    <input type="text" name="overrides[experience_duration]" id="f-experience_duration" value="{{ old('overrides.experience_duration', $payload['experience_duration'] ?? '') }}" placeholder="Auto-calculated from Joining &amp; Last Working Date">
                </label>
            </div>

            <div class="invoice-form-grid" style="margin-top:12px;">
                <label>
                    Custom Subject / Heading Override (Optional)
                    <input type="text" name="document_title" id="f-document_title" value="{{ old('document_title', $document->document_title) }}" placeholder="Leave blank to use template heading">
                </label>
                <label>
                    Special Conditions (Optional)
                    <input type="text" name="overrides[special_conditions]" id="f-special_conditions" value="{{ old('overrides.special_conditions', $payload['special_conditions'] ?? '') }}">
                </label>
            </div>

            <label style="display:block; margin-top:12px;">
                Designation-Specific Roles &amp; Responsibilities (Auto-populated per designation; customizable)
                <textarea name="overrides[role_responsibilities]" id="f-role_responsibilities" rows="5" placeholder="Enter one responsibility per line...">{{ old('overrides.role_responsibilities', '') }}</textarea>
            </label>

            <label style="display:block; margin-top:12px;">
                Additional Remarks (Optional)
                <textarea name="overrides[additional_remarks]" id="f-additional_remarks" rows="2">{{ old('overrides.additional_remarks', $payload['additional_remarks'] ?? '') }}</textarea>
            </label>
        </section>

        {{-- STEP 7 & 8: LIVE PREVIEW & SUBMIT --}}
        <section class="panel invoice-panel">
            <div class="invoice-panel-head">
                <h2>Step 7 &amp; 8: Live Corporate Preview &amp; Save / Submit</h2>
                <button type="button" class="admin-button secondary btn-sm" id="wiz-preview-btn">Refresh Live Preview</button>
            </div>

            <div id="wiz-preview-wrap" style="border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; background:#F8FAFC; margin-bottom:16px; display:none;">
                <div style="padding:8px 14px; background:#0F172A; color:#FFFFFF; font-size:12.5px; display:flex; justify-content:space-between;">
                    <span id="wiz-preview-subject">Live Document Preview</span>
                    <span id="wiz-preview-number" style="font-family:monospace;"></span>
                </div>
                <iframe id="wiz-preview-frame" title="Live Document Preview" style="width:100%; height:620px; border:0; background:#FFFFFF;"></iframe>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <button type="submit" name="action" value="save_draft" class="admin-button secondary">Save as Draft</button>
                <button type="submit" name="action" value="submit" class="admin-button">Submit for Approval &amp; Generate PDF</button>
                <a href="{{ route('admin.hr.documents.index') }}" class="admin-button secondary">Cancel</a>
            </div>
        </section>
    </div>
</form>

<script>
(() => {
    const employees = @json($empJson);
    const docTypes = @json($typesJson);
    const templates = @json($templatesJson);
    const recipientUrlTemplate = @json(route('admin.hr.documents.wizard.recipient', ['employee' => '__ID__']));
    const previewUrl = @json(route('admin.hr.documents.wizard.preview'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const recTypeEl = document.getElementById('wiz-recipient-type');
    const searchEl = document.getElementById('wiz-recipient-search');
    const empSelect = document.getElementById('wiz-employee-id');
    const empWrap = document.getElementById('wiz-employee-wrap');
    const empLabel = document.getElementById('wiz-employee-label');
    const catSelect = document.getElementById('wiz-category-id');
    const typeSelect = document.getElementById('wiz-type-id');
    const tplSelect = document.getElementById('wiz-template-id');
    const sigSelect = document.getElementById('wiz-signatory-id');
    const previewBtn = document.getElementById('wiz-preview-btn');
    const previewWrap = document.getElementById('wiz-preview-wrap');
    const previewFrame = document.getElementById('wiz-preview-frame');

    const filterEmployees = () => {
        const q = (searchEl.value || '').trim().toLowerCase();
        const rType = recTypeEl.value;
        empWrap.style.opacity = rType === 'general' ? '0.6' : '1';
        if (empLabel) {
            empLabel.textContent = rType === 'general'
                ? 'Select Employee / Intern (Optional for New Candidate)'
                : 'Select Employee / Intern *';
        }
        const current = empSelect.value;

        empSelect.innerHTML = '<option value="">Choose recipient...</option>';
        employees.forEach((emp) => {
            if (q && !emp.label.toLowerCase().includes(q) && !emp.email.toLowerCase().includes(q)) return;
            if (!q && (rType === 'intern' || rType === 'trainee') && emp.type !== rType && String(emp.id) !== current) {
                // Keep all visible if none match; prioritize matching type
            }
            const opt = document.createElement('option');
            opt.value = emp.id;
            opt.textContent = emp.label;
            if (String(emp.id) === current) opt.selected = true;
            empSelect.appendChild(opt);
        });
    };

    const filterTypes = () => {
        const catId = catSelect.value;
        const current = typeSelect.value;
        typeSelect.innerHTML = '<option value="">Select document type...</option>';
        docTypes.forEach((dt) => {
            if (catId && String(dt.category_id) !== catId) return;
            const opt = document.createElement('option');
            opt.value = dt.id;
            opt.textContent = `${dt.name} (${dt.prefix})`;
            if (String(dt.id) === current) opt.selected = true;
            typeSelect.appendChild(opt);
        });
        filterTemplates();
    };

    const filterTemplates = () => {
        const typeId = typeSelect.value;
        const matchedType = docTypes.find((t) => String(t.id) === typeId);
        const current = tplSelect.value;
        tplSelect.innerHTML = '<option value="">Select template...</option>';
        templates.forEach((tpl) => {
            if (typeId && String(tpl.document_type_id) !== typeId) return;
            const opt = document.createElement('option');
            opt.value = tpl.id;
            opt.textContent = `${tpl.name} (${tpl.orientation})`;
            if (String(tpl.id) === current || (!current && matchedType && String(matchedType.default_template_id) === String(tpl.id))) {
                opt.selected = true;
            }
            tplSelect.appendChild(opt);
        });
    };

    const loadEmployeeData = async (empId) => {
        if (!empId) return;
        const res = await fetch(recipientUrlTemplate.replace('__ID__', empId), {
            headers: { 'Accept': 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();
        const fields = [
            'employee_name', 'employee_id', 'employee_email', 'employee_phone', 'employee_address',
            'employee_designation', 'employee_department', 'reporting_department', 'employment_type', 'reporting_manager',
            'joining_date', 'internship_start_date', 'internship_end_date', 'internship_duration',
            'probation_period', 'probation_notice_period', 'notice_period', 'working_days', 'working_hours', 'weekly_off',
            'salary', 'annual_ctc', 'basic_salary', 'hra', 'allowances', 'gratuity', 'other_employer_benefits', 'deductions',
            'pf_applicable', 'esi_applicable', 'pt_applicable', 'role_responsibilities',
            'salary_presentation', 'stipend', 'training_domain', 'college_institution',
        ];
        const setFieldValue = (el, val) => {
            if (!el || val === undefined || val === null) return;
            const strVal = String(val);
            if (el.tagName === 'SELECT' && strVal !== '') {
                const exists = Array.from(el.options).some((opt) => opt.value === strVal);
                if (!exists) {
                    const customOpt = document.createElement('option');
                    customOpt.value = strVal;
                    customOpt.textContent = strVal;
                    el.insertBefore(customOpt, el.options[1] || null);
                }
            }
            el.value = strVal;
        };
        fields.forEach((k) => {
            const el = document.getElementById('f-' + k);
            if (el && data[k] !== undefined) setFieldValue(el, data[k]);
        });
        const presEl = document.getElementById('f-salary_presentation');
        if (presEl) presEl.value = 'annual_ctc';
        if (data.annual_ctc && (!data.basic_salary || data.basic_salary === '')) {
            syncFromAnnualCtc();
        }
        if (data.recipient_type) recTypeEl.value = data.recipient_type;
    };

    const calcDurationText = (startStr, endStr) => {
        if (!startStr || !endStr) return '';
        const s = new Date(startStr + 'T00:00:00');
        const e = new Date(endStr + 'T00:00:00');
        if (isNaN(s.getTime()) || isNaN(e.getTime()) || e < s) return '';

        const endMonthLast = new Date(e.getFullYear(), e.getMonth() + 1, 0).getDate();
        const calcEnd = (s.getDate() === 1 && e.getDate() === endMonthLast)
            ? new Date(e.getFullYear(), e.getMonth(), e.getDate() + 1)
            : e;

        let years = calcEnd.getFullYear() - s.getFullYear();
        let months = calcEnd.getMonth() - s.getMonth();
        let days = calcEnd.getDate() - s.getDate();

        if (days < 0) {
            months -= 1;
            const prevMonthDays = new Date(calcEnd.getFullYear(), calcEnd.getMonth(), 0).getDate();
            days += prevMonthDays;
        }
        if (months < 0) {
            years -= 1;
            months += 12;
        }

        const parts = [];
        if (years > 0) parts.push(`${years} Year${years > 1 ? 's' : ''}`);
        if (months > 0) parts.push(`${months} Month${months > 1 ? 's' : ''}`);
        if (days > 0 && years === 0) parts.push(`${days} Day${days > 1 ? 's' : ''}`);
        return parts.length ? parts.join(' ') : '1 Day';
    };

    const syncInternshipDuration = () => {
        const s = document.getElementById('f-internship_start_date')?.value;
        const e = document.getElementById('f-internship_end_date')?.value;
        const out = document.getElementById('f-internship_duration');
        if (out && s && e) {
            const text = calcDurationText(s, e);
            if (text) out.value = text;
        }
    };

    const syncExperienceDuration = () => {
        const s = document.getElementById('f-joining_date')?.value;
        const e = document.getElementById('f-last_working_date')?.value;
        const out = document.getElementById('f-experience_duration');
        if (out && s && e) {
            const text = calcDurationText(s, e);
            if (text) out.value = text;
        }
    };

    const parseMoneyVal = (raw) => {
        if (!raw) return 0;
        const clean = String(raw).replace(/Rs\.|INR|₹|\/month|\/ month|\/annum|\/ annum|,|\s+/gi, '');
        const num = parseFloat(clean);
        return Number.isFinite(num) && num > 0 ? num : 0;
    };

    const fmtMoney = (num) => Number(num || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    const syncFromAnnualCtc = () => {
        const annualEl = document.getElementById('f-annual_ctc');
        const monthlyEl = document.getElementById('f-salary');
        const basicEl = document.getElementById('f-basic_salary');
        const hraEl = document.getElementById('f-hra');
        const allowEl = document.getElementById('f-allowances');
        const annualNum = parseMoneyVal(annualEl?.value);

        if (annualNum <= 0) {
            if (annualEl && annualEl.value.trim() === '') {
                if (monthlyEl) monthlyEl.value = '';
                if (basicEl) basicEl.value = '';
                if (hraEl) hraEl.value = '';
                if (allowEl) allowEl.value = '';
            }
            return;
        }

        const monthly = Math.round((annualNum / 12) * 100) / 100;
        const basic = Math.round(monthly * 0.50 * 100) / 100;
        const hra = Math.round(basic * 0.50 * 100) / 100;
        const allowances = Math.round((monthly - basic - hra) * 100) / 100;

        if (monthlyEl) monthlyEl.value = `Rs. ${fmtMoney(monthly)} / month`;
        if (basicEl) basicEl.value = `Rs. ${fmtMoney(basic)}`;
        if (hraEl) hraEl.value = `Rs. ${fmtMoney(hra)}`;
        if (allowEl) allowEl.value = `Rs. ${fmtMoney(allowances)}`;
    };

    const syncTotalsFromComponents = () => {
        const basic = parseMoneyVal(document.getElementById('f-basic_salary')?.value);
        const hra = parseMoneyVal(document.getElementById('f-hra')?.value);
        const allow = parseMoneyVal(document.getElementById('f-allowances')?.value);
        if (basic + hra + allow <= 0) return;
        const monthly = Math.round((basic + hra + allow) * 100) / 100;
        const annual = Math.round(monthly * 12 * 100) / 100;
        const monthlyEl = document.getElementById('f-salary');
        const annualEl = document.getElementById('f-annual_ctc');
        if (monthlyEl) monthlyEl.value = `Rs. ${fmtMoney(monthly)} / month`;
        if (annualEl) annualEl.value = `Rs. ${fmtMoney(annual)} / annum`;
    };

    document.getElementById('f-annual_ctc')?.addEventListener('input', syncFromAnnualCtc);
    document.getElementById('f-annual_ctc')?.addEventListener('change', syncFromAnnualCtc);
    document.getElementById('f-basic_salary')?.addEventListener('change', syncTotalsFromComponents);
    document.getElementById('f-hra')?.addEventListener('change', syncTotalsFromComponents);
    document.getElementById('f-allowances')?.addEventListener('change', syncTotalsFromComponents);

    const docTitleEl = document.getElementById('f-document_title');
    const desigEl = document.getElementById('f-employee_designation');
    const deptEl = document.getElementById('f-employee_department');
    const respEl = document.getElementById('f-role_responsibilities');
    let subjectAutoManaged = !docTitleEl?.value || docTitleEl.value.trim() === '';
    let respAutoManaged = !respEl?.value || respEl.value.trim() === '';

    docTitleEl?.addEventListener('input', () => {
        subjectAutoManaged = docTitleEl.value.trim() === '';
    });

    respEl?.addEventListener('input', () => {
        respAutoManaged = respEl.value.trim() === '';
    });

    const defaultResponsibilitiesFor = (designation) => {
        const role = (designation || '').toLowerCase();
        if (/devops|sre|cloud|infrastructure/.test(role)) {
            return [
                'Cloud infrastructure provisioning, optimization, and high-availability management.',
                'CI/CD pipeline implementation, build automation, and release reliability.',
                'Production and staging server deployment, observability, and uptime monitoring.',
                'Linux server administration, container orchestration, and patch management.',
                'Security hardening, access controls, and automated backup / disaster recovery management.',
            ].join('\n');
        }
        if (/project manager|product manager|scrum|business analyst/.test(role)) {
            return [
                'End-to-end project planning, milestone tracking, sprint execution, and delivery governance.',
                'Cross-functional engineering, QA, and design team coordination.',
                'Structured client communication, requirement alignment, and stakeholder status reporting.',
                'Resource allocation, capacity forecasting, and timeline risk mitigation.',
                'Delivery quality monitoring, UAT sign-offs, and SLA compliance.',
            ].join('\n');
        }
        if (/qa|test|quality/.test(role)) {
            return [
                'Design and execution of functional, regression, API, and integration test suites.',
                'Automated testing script authoring and CI quality-gate verification.',
                'Defect reproduction, root-cause triage, and release sign-off validation.',
                'Maintaining test plans, traceability matrices, and QA release documentation.',
            ].join('\n');
        }
        if (/developer|engineer|architect|programmer|laravel|tech lead/.test(role)) {
            return [
                'Software application architecture, feature development, and ongoing maintenance.',
                'Relational database schema design, query optimization, and data integrity management.',
                'Secure REST API development, third-party service integrations, and backend scalability.',
                'Code quality stewardship, peer code reviews, automated testing, and bug resolution.',
                'Maintaining technical specifications, deployment notes, and project documentation.',
            ].join('\n');
        }
        return [
            'Executing assigned departmental deliverables with high professional integrity and accuracy.',
            'Collaborating effectively across teams while meeting committed project timelines and quality standards.',
            'Adhering to internal workflows, security practices, and operational documentation requirements.',
        ].join('\n');
    };

    const syncResponsibilitiesFromDesignation = () => {
        if (!respEl || !desigEl || !respAutoManaged) return;
        const role = (desigEl.value || '').trim();
        if (!role) return;
        respEl.value = defaultResponsibilitiesFor(role);
    };

    const syncSubjectFromDesignation = () => {
        if (!docTitleEl || !desigEl || !subjectAutoManaged) return;
        const role = (desigEl.value || '').trim();
        if (!role) return;
        const selectedType = docTypes.find((t) => String(t.id) === String(typeSelect?.value || ''));
        if (!selectedType || selectedType.code === 'EMP_OFFER') {
            docTitleEl.value = `Offer of Employment — ${role}`;
        } else if (selectedType.code === 'INT_OFFER') {
            docTitleEl.value = `Internship Offer — ${role}`;
        }
    };

    const syncDepartmentFromDesignation = () => {
        if (!desigEl || !deptEl) return;
        const opt = desigEl.options[desigEl.selectedIndex];
        const deptName = opt?.dataset?.dept || '';
        if (deptName && (!deptEl.value || deptEl.dataset.userPicked !== '1')) {
            const exists = Array.from(deptEl.options).some((o) => o.value === deptName);
            if (exists) deptEl.value = deptName;
        }
    };

    const refreshPreviewIfOpen = () => {
        if (previewWrap && previewWrap.style.display !== 'none' && tplSelect?.value) {
            previewBtn?.click();
        }
    };

    desigEl?.addEventListener('change', () => {
        syncDepartmentFromDesignation();
        syncSubjectFromDesignation();
        syncResponsibilitiesFromDesignation();
        refreshPreviewIfOpen();
    });

    deptEl?.addEventListener('change', () => {
        deptEl.dataset.userPicked = deptEl.value ? '1' : '';
        refreshPreviewIfOpen();
    });

    document.getElementById('f-internship_start_date')?.addEventListener('change', syncInternshipDuration);
    document.getElementById('f-internship_end_date')?.addEventListener('change', syncInternshipDuration);
    document.getElementById('f-joining_date')?.addEventListener('change', syncExperienceDuration);
    document.getElementById('f-last_working_date')?.addEventListener('change', syncExperienceDuration);

    searchEl?.addEventListener('input', filterEmployees);
    recTypeEl?.addEventListener('change', filterEmployees);
    catSelect?.addEventListener('change', filterTypes);
    typeSelect?.addEventListener('change', () => {
        filterTemplates();
        syncSubjectFromDesignation();
    });
    empSelect?.addEventListener('change', async (e) => {
        if (deptEl) deptEl.dataset.userPicked = '';
        await loadEmployeeData(e.target.value);
        syncSubjectFromDesignation();
        syncInternshipDuration();
        syncExperienceDuration();
        refreshPreviewIfOpen();
    });

    previewBtn?.addEventListener('click', async () => {
        if (!tplSelect.value) {
            alert('Please select a document template first.');
            return;
        }
        const overrides = {};
        document.querySelectorAll('[name^="overrides["]').forEach((el) => {
            const m = el.name.match(/^overrides\[(.+)\]$/);
            if (m) overrides[m[1]] = el.value;
        });
        const deadlineEl = document.getElementById('f-acceptance_deadline');
        if (deadlineEl && deadlineEl.value) {
            overrides.acceptance_deadline = deadlineEl.value;
        }
        if (overrides.salary) {
            overrides.monthly_salary = overrides.salary;
        }

        const res = await fetch(previewUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                template_id: tplSelect.value,
                employee_id: empSelect.value || null,
                signatory_id: sigSelect.value || null,
                document_title: document.getElementById('f-document_title')?.value || null,
                issue_date: document.getElementById('f-issue_date')?.value || null,
                overrides,
            }),
        });
        if (!res.ok) {
            alert('Unable to render preview. Please check required fields.');
            return;
        }
        const json = await res.json();
        document.getElementById('wiz-preview-subject').textContent = json.subject;
        document.getElementById('wiz-preview-number').textContent = json.preview_number;
        previewWrap.style.display = 'block';
        previewFrame.srcdoc = json.html;
    });

    filterTypes();
})();
</script>
@endsection
