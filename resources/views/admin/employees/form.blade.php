@php
    $isPortalRoute = request()->routeIs('employee.*');
    $employmentEditable = ! $employee->exists || ($canEditEmployment ?? true);
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', [
    'heading' => $isPortalRoute ? 'Edit My Profile' : ($employee->exists ? 'Edit Employee '.$employee->employee_code : 'Add Employee'),
    'title' => $isPortalRoute ? 'Edit My Profile' : ($employee->exists ? 'Edit Employee' : 'Add Employee'),
])

@section('content')
<p class="invoice-subtitle">
    {{ $employmentEditable ? 'Manage employee identity, employment hierarchy, emergency contacts, and user account access' : 'Update your personal details, emergency contact, bank account, and PAN information' }}
</p>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <div>
            <h2>{{ $employee->exists ? 'Edit '.$employee->fullName().' ('.$employee->employee_code.')' : 'New Employee Profile' }}</h2>
        </div>
        <a class="admin-button secondary" href="{{ $isPortalRoute ? route('employee.profile') : ($employee->exists ? route('admin.employees.show', $employee) : route('admin.employees')) }}">Back</a>
    </div>

    @if ($errors->any())
        <div class="admin-alert">Please review the validation errors below.</div>
    @endif

    <form
        class="invoice-form-sections"
        method="POST"
        action="{{ $isPortalRoute ? route('employee.profile.update') : ($employee->exists ? route('admin.employees.update', $employee) : route('admin.employees.store')) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($employee->exists)
            @method('PUT')
        @endif

        {{-- Basic & Personal Information --}}
        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Personal &amp; Contact Information</h3>
            <div class="invoice-form-grid">
                <label>
                    Employee ID
                    <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" @disabled(! $employmentEditable) @required($employmentEditable)>
                    @error('employee_code') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Profile Photo
                    <input type="file" name="profile_photo" accept="image/*">
                    @if ($employee->profile_photo_path)
                        <small style="color:#64748b;">Current photo uploaded. Uploading a new file replaces it.</small>
                    @endif
                    @error('profile_photo') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    First Name
                    <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required>
                    @error('first_name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Last Name
                    <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required>
                    @error('last_name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Work Email
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" @disabled(! $employmentEditable) @required($employmentEditable)>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Phone
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="+91 98765 43210">
                    @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Date of Birth
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                    @error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Joining Date
                    <input type="date" name="joining_date" value="{{ old('joining_date', $employee->joining_date?->format('Y-m-d')) }}" @disabled(! $employmentEditable) @required($employmentEditable)>
                    @error('joining_date') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full">
                    Address
                    <textarea name="address" rows="2" placeholder="Residential address">{{ old('address', $employee->address) }}</textarea>
                    @error('address') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </div>

        {{-- Employment Details --}}
        <div class="invoice-section-card" @if (! $employmentEditable) style="background:#F8FAFC; opacity:0.9;" @endif>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                <h3 class="invoice-section-title" style="margin:0;">Employment &amp; Organization</h3>
                @if (! $employmentEditable)
                    <span class="status-pill status-pill--draft">Read-only on own profile (Managed by HR)</span>
                @endif
            </div>
            <div class="invoice-form-grid">
                <label>
                    Department <span id="intern-dept-req" style="display:none; color:#DC2626;">*</span>
                    <select name="department_id" id="emp-department-select" @disabled(! $employmentEditable)>
                        <option value="">Select department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" data-code="{{ $dept->code }}" @selected((string) old('department_id', $employee->department_id) === (string) $dept->id)>
                                {{ $dept->name }} ({{ $dept->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Designation <span id="intern-desig-req" style="display:none; color:#DC2626;">*</span>
                    <select name="designation_id" id="emp-designation-select" @disabled(! $employmentEditable)>
                        <option value="">Select designation</option>
                        @foreach ($designations as $desig)
                            <option
                                value="{{ $desig->id }}"
                                data-dept-id="{{ $desig->department_id ?? '' }}"
                                data-dept-code="{{ $desig->department?->code ?? '' }}"
                                data-level="{{ $desig->level ?? '' }}"
                                @selected((string) old('designation_id', $employee->designation_id) === (string) $desig->id)
                            >
                                {{ $desig->name }} @if($desig->level) ({{ $desig->level }}) @endif
                            </option>
                        @endforeach
                    </select>
                    <small id="intern-designation-hint" style="display:none; color:#64748b;">Internship candidates require a matching department and an Intern-level designation.</small>
                    @error('designation_id') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Reporting Manager
                    <select name="reporting_manager_id" @disabled(! $employmentEditable)>
                        <option value="">No reporting manager</option>
                        @foreach ($managers as $mgr)
                            <option value="{{ $mgr->id }}" @selected((string) old('reporting_manager_id', $employee->reporting_manager_id) === (string) $mgr->id)>
                                {{ $mgr->fullName() }} ({{ $mgr->employee_code }})
                            </option>
                        @endforeach
                    </select>
                    @error('reporting_manager_id') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Employment Type
                    <select name="employment_type" id="emp-type-select" @disabled(! $employmentEditable) @required($employmentEditable)>
                        @foreach (\App\Models\Hr\Employee::EMPLOYMENT_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('employment_type', $employee->employment_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('employment_type') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Employment Status
                    <select name="employment_status" @disabled(! $employmentEditable) @required($employmentEditable)>
                        @foreach (\App\Models\Hr\Employee::EMPLOYMENT_STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('employment_status', $employee->employment_status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('employment_status') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </div>

        {{-- Emergency Contact --}}
        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Emergency Contact</h3>
            <div class="invoice-form-grid">
                <label>
                    Contact Name
                    <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}">
                    @error('emergency_contact_name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Contact Phone
                    <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}">
                    @error('emergency_contact_phone') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Relationship
                    <input type="text" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $employee->emergency_contact_relation) }}" placeholder="e.g. Spouse, Parent, Sibling">
                    @error('emergency_contact_relation') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>
        </div>

        {{-- User Account Association --}}
        @if ($canLinkUser)
            <div class="invoice-section-card">
                <h3 class="invoice-section-title">User Account Association</h3>
                <div class="invoice-form-grid">
                    <label>
                        Link Existing User Account
                        <select name="user_id">
                            <option value="">Not linked to a login user</option>
                            @foreach ($availableUsers as $availUser)
                                <option value="{{ $availUser->id }}" @selected((string) old('user_id', $employee->user_id) === (string) $availUser->id)>
                                    {{ $availUser->name }} ({{ $availUser->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    @if (! $employee->exists)
                        <label style="display:flex; align-items:center; gap:10px; flex-direction:row; align-self:end; min-height:42px;">
                            <input type="checkbox" name="create_user_account" value="1" id="create-user-toggle" style="width:18px; min-height:18px;" @checked(old('create_user_account', true))>
                            <span>Or create a new ERP / Portal login user automatically</span>
                        </label>

                        <label class="create-user-fields" style="{{ old('create_user_account', true) ? '' : 'display:none;' }}">
                            Assign ERP Role
                            <select name="user_role_id">
                                <option value="">Default (Employee)</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected((string) old('user_role_id') === (string) $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="create-user-fields" style="{{ old('create_user_account', true) ? '' : 'display:none;' }}">
                            Login Password (Optional &ndash; or Default)
                            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                <input type="password" name="user_password" id="emp-user-password" value="{{ old('user_password') }}" placeholder="Min 8 characters (or click Use Default)" style="flex:1; min-width:180px;">
                                <button type="button" class="admin-button secondary btn-sm" id="emp-toggle-password">Show</button>
                                <button type="button" class="admin-button secondary btn-sm" id="emp-fill-default-password">Use Default</button>
                                <button type="button" class="admin-button secondary btn-sm" id="emp-generate-password">Generate</button>
                            </div>
                            <label style="display:flex; align-items:center; gap:8px; flex-direction:row; margin-top:6px; font-weight:600; color:var(--muted);">
                                <input type="checkbox" name="use_default_password" value="1" id="use-default-password-toggle" style="width:16px; min-height:16px;" @checked(old('use_default_password', true))>
                                <span>If blank, set company default password (<code>{{ config('admin.default_employee_password', 'Welcome@123') }}</code>)</span>
                            </label>
                            @error('user_password') <span class="field-error">{{ $message }}</span> @enderror
                        </label>
                    @endif
                </div>
            </div>
        @endif

        {{-- Bank & Salary (Strict Separate Permission vs Portal KYC Self-Service) --}}
        @if ($canEditFinancial)
            <div class="invoice-section-card" style="border-left:3px solid #f97316;">
                <h3 class="invoice-section-title">Bank &amp; Salary Details (Restricted)</h3>
                <div class="invoice-form-grid">
                    <label>
                        Monthly Salary / CTC (₹)
                        <input type="number" step="0.01" min="0" name="salary_monthly" value="{{ old('salary_monthly', $employee->salary_monthly) }}">
                        @error('salary_monthly') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Bank Name
                        <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}">
                        @error('bank_name') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Account Holder Name
                        <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $employee->bank_account_holder) }}">
                        @error('bank_account_holder') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Bank Account Number
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" placeholder="9-18 digit account number" maxlength="22">
                        @error('bank_account_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        IFSC Code
                        <input type="text" name="bank_ifsc" value="{{ old('bank_ifsc', $employee->bank_ifsc) }}" placeholder="e.g. KKBK0005295" maxlength="11" style="text-transform:uppercase;">
                        @error('bank_ifsc') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        PAN Number
                        <input type="text" name="pan_number" value="{{ old('pan_number', $employee->pan_number) }}" placeholder="e.g. ABCDE1234F" maxlength="10" style="text-transform:uppercase;">
                        @error('pan_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Aadhaar Number
                        <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $employee->aadhaar_number) }}" placeholder="12-digit Aadhaar (starts 2-9)" maxlength="16">
                        @error('aadhaar_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        UAN Number
                        <input type="text" name="uan_number" value="{{ old('uan_number', $employee->uan_number) }}">
                        @error('uan_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                </div>
            </div>
        @elseif ($isPortalRoute)
            <div class="invoice-section-card" style="border-left:3px solid #f97316;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                    <h3 class="invoice-section-title" style="margin:0;">Bank Account, PAN &amp; Aadhaar Details</h3>
                    <a class="admin-button secondary btn-sm" href="{{ route('employee.profile', ['tab' => 'documents']) }}">Upload Aadhaar / PAN / Bank Proof</a>
                </div>
                <div class="invoice-form-grid">
                    @if ($employee->exists && auth()->user()->can('viewFinancial', $employee))
                        <label>
                            Monthly Salary / CTC (₹)
                            <input type="text" value="{{ $employee->salary_monthly !== null ? number_format((float) $employee->salary_monthly, 2) : '-' }}" disabled>
                        </label>
                    @endif

                    <label>
                        PAN Number
                        <input type="text" name="pan_number" value="{{ old('pan_number', $employee->pan_number) }}" placeholder="e.g. ABCDE1234F" maxlength="10" style="text-transform:uppercase;">
                        @error('pan_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Aadhaar Number
                        <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $employee->aadhaar_number) }}" placeholder="12-digit Aadhaar (starts 2-9)" maxlength="16">
                        @error('aadhaar_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Bank Name
                        <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" placeholder="e.g. HDFC Bank">
                        @error('bank_name') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Account Holder Name
                        <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $employee->bank_account_holder) }}" placeholder="Name as per bank passbook">
                        @error('bank_account_holder') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        Bank Account Number
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" placeholder="9-18 digit account number" maxlength="22">
                        @error('bank_account_number') <span class="field-error">{{ $message }}</span> @enderror
                    </label>

                    <label>
                        IFSC Code
                        <input type="text" name="bank_ifsc" value="{{ old('bank_ifsc', $employee->bank_ifsc) }}" placeholder="e.g. HDFC0001234" maxlength="11" style="text-transform:uppercase;">
                        @error('bank_ifsc') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                </div>
            </div>
        @elseif ($employee->exists && auth()->user()->can('viewFinancial', $employee))
            <div class="invoice-section-card" style="background:#F8FAFC; border-left:3px solid #94A3B8; opacity:0.9;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                    <h3 class="invoice-section-title" style="margin:0;">Bank &amp; Salary Details</h3>
                    <span class="status-pill status-pill--draft">Read-only on own profile</span>
                </div>
                <div class="invoice-form-grid">
                    <label>
                        Monthly Salary / CTC (₹)
                        <input type="text" value="{{ $employee->salary_monthly !== null ? number_format((float) $employee->salary_monthly, 2) : '-' }}" disabled>
                    </label>
                </div>
            </div>
        @endif

        @if ($employmentEditable)
            <div class="invoice-section-card">
                <div class="invoice-form-grid">
                    <label class="full">
                        HR Notes
                        <textarea name="notes" rows="2" placeholder="Internal HR notes">{{ old('notes', $employee->notes) }}</textarea>
                    </label>
                </div>
            </div>
        @endif

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $isPortalRoute ? 'Save Profile Details' : ($employee->exists ? 'Update Employee' : 'Create Employee') }}</button>
            <a class="admin-button secondary" href="{{ $isPortalRoute ? route('employee.profile') : ($employee->exists ? route('admin.employees.show', $employee) : route('admin.employees')) }}">Cancel</a>
        </div>
    </form>
</section>

<script>
(() => {
    const deptSelect = document.getElementById('emp-department-select');
    const desigSelect = document.getElementById('emp-designation-select');
    const typeSelect = document.getElementById('emp-type-select');
    const deptReq = document.getElementById('intern-dept-req');
    const desigReq = document.getElementById('intern-desig-req');
    const hint = document.getElementById('intern-designation-hint');

    const syncDeptDesignation = () => {
        if (!deptSelect || !desigSelect || !typeSelect || deptSelect.disabled || desigSelect.disabled) return;
        const selectedDept = deptSelect.value;
        const isIntern = typeSelect.value === 'intern';

        deptSelect.required = isIntern;
        desigSelect.required = isIntern;
        if (deptReq) deptReq.style.display = isIntern ? 'inline' : 'none';
        if (desigReq) desigReq.style.display = isIntern ? 'inline' : 'none';
        if (hint) hint.style.display = isIntern ? 'block' : 'none';

        Array.from(desigSelect.options).forEach((opt) => {
            if (!opt.value) return;
            const optDept = opt.getAttribute('data-dept-id') || '';
            const optDeptCode = opt.getAttribute('data-dept-code') || '';
            const optLevel = opt.getAttribute('data-level') || '';

            const deptMatch = !selectedDept || !optDept || optDept === selectedDept;
            const internMatch = !isIntern || optLevel === 'Intern' || optDeptCode === 'INTERN';
            const visible = deptMatch && internMatch;

            opt.hidden = !visible;
            opt.disabled = !visible;
        });

        const activeOpt = desigSelect.options[desigSelect.selectedIndex];
        if (activeOpt && activeOpt.value && activeOpt.disabled) {
            desigSelect.value = '';
        }
    };

    deptSelect?.addEventListener('change', syncDeptDesignation);
    typeSelect?.addEventListener('change', syncDeptDesignation);
    syncDeptDesignation();

    const userSelect = document.querySelector('select[name="user_id"]');
    const toggle = document.getElementById('create-user-toggle');
    const fields = document.querySelectorAll('.create-user-fields');
    const syncCreateUser = () => {
        if (!toggle) return;
        fields.forEach((el) => {
            el.style.display = toggle.checked ? 'grid' : 'none';
        });
    };
    if (toggle) {
        toggle.addEventListener('change', syncCreateUser);
        userSelect?.addEventListener('change', () => {
            if (userSelect.value) {
                toggle.checked = false;
                syncCreateUser();
            }
        });
        syncCreateUser();
    }

    const pwdInput = document.getElementById('emp-user-password');
    const togglePwdBtn = document.getElementById('emp-toggle-password');
    const fillDefaultBtn = document.getElementById('emp-fill-default-password');
    const genPwdBtn = document.getElementById('emp-generate-password');
    const defaultPwd = @json((string) config('admin.default_employee_password', 'Welcome@123'));

    togglePwdBtn?.addEventListener('click', () => {
        if (!pwdInput) return;
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        togglePwdBtn.textContent = isPwd ? 'Hide' : 'Show';
    });

    fillDefaultBtn?.addEventListener('click', () => {
        if (!pwdInput) return;
        pwdInput.value = defaultPwd;
        pwdInput.type = 'text';
        if (togglePwdBtn) togglePwdBtn.textContent = 'Hide';
    });

    genPwdBtn?.addEventListener('click', () => {
        if (!pwdInput) return;
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$!';
        let out = '';
        for (let i = 0; i < 12; i++) {
            out += chars[Math.floor(Math.random() * chars.length)];
        }
        pwdInput.value = out;
        pwdInput.type = 'text';
        if (togglePwdBtn) togglePwdBtn.textContent = 'Hide';
    });
})();
</script>
@endsection
