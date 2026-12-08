@php
    $isPortalRoute = request()->routeIs('employee.*');
@endphp
@extends($isPortalRoute ? 'employee.layout' : 'admin.layout', [
    'heading' => $employee->fullName(),
    'title' => $employee->employee_code.' - '.$employee->fullName(),
])

@section('content')
<p class="invoice-subtitle">{{ $employee->employee_code }} · {{ $employee->designation?->name ?? 'No designation' }} · {{ $employee->department?->name ?? 'No department' }}</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('created_credentials'))
    @php
        $creds = session('created_credentials');
    @endphp
    <div class="admin-notice" style="background:#EFF6FF; border-color:#BFDBFE; color:#1E3A8A;">
        <strong>Employee Portal Login Account Ready:</strong>
        Email: <code>{{ $creds['email'] }}</code> &middot;
        Password: <code>{{ $creds['password'] }}</code> &middot;
        Login URL: <a href="{{ route('login') }}" target="_blank" style="text-decoration:underline; font-weight:700;">{{ route('login') }}</a>
    </div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="erp-profile-banner">
        <div class="erp-profile-identity">
            <span class="erp-avatar erp-avatar--lg">
                @if ($employee->profile_photo_path)
                    <img src="{{ $isPortalRoute ? route('employee.profile.photo') : route('admin.employees.photo', $employee) }}" alt="{{ $employee->fullName() }}">
                @else
                    {{ $employee->initials() }}
                @endif
            </span>
            <div>
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <h2 style="margin:0;">{{ $employee->fullName() }}</h2>
                    <span class="status-pill status-pill--{{ $employee->employment_status }}">
                        {{ $employee->employmentStatusLabel() }}
                    </span>
                </div>
                <p style="margin-top:4px; font-size:13.5px;">
                    <strong>{{ $employee->employee_code }}</strong> · {{ $employee->email }}
                    @if ($employee->phone) · {{ $employee->phone }} @endif
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            @if (! $isPortalRoute && auth()->user()->hasPermission('employees.view'))
                <a class="admin-button secondary" href="{{ route('admin.employees') }}">All Employees</a>
            @endif
            @if ($isPortalRoute && auth()->user()->can('updateOwnProfile', $employee))
                <a class="admin-button" href="{{ route('employee.profile.edit') }}">Edit My Profile</a>
                <a class="admin-button secondary" href="{{ route('employee.password.edit') }}">Change Password</a>
            @elseif (! $isPortalRoute)
                @can('update', $employee)
                    <a class="admin-button" href="{{ route('admin.employees.edit', $employee) }}">Edit Profile</a>
                @else
                    @if (auth()->user()->can('updateOwnProfile', $employee))
                        <a class="admin-button" href="{{ route('employee.profile.edit') }}">Edit My Profile</a>
                    @endif
                @endcan
            @endif
        </div>
    </div>

    {{-- 5 Detail Tabs --}}
    <nav class="erp-tabs" aria-label="Employee profile tabs">
        <a class="erp-tab {{ $activeTab === 'overview' ? 'active' : '' }}" href="{{ $isPortalRoute ? route('employee.profile', ['tab' => 'overview']) : route('admin.employees.show', ['employee' => $employee, 'tab' => 'overview']) }}">Overview</a>
        <a class="erp-tab {{ $activeTab === 'personal' ? 'active' : '' }}" href="{{ $isPortalRoute ? route('employee.profile', ['tab' => 'personal']) : route('admin.employees.show', ['employee' => $employee, 'tab' => 'personal']) }}">Personal Details</a>
        <a class="erp-tab {{ $activeTab === 'employment' ? 'active' : '' }}" href="{{ $isPortalRoute ? route('employee.profile', ['tab' => 'employment']) : route('admin.employees.show', ['employee' => $employee, 'tab' => 'employment']) }}">Employment Details</a>
        <a class="erp-tab {{ $activeTab === 'documents' ? 'active' : '' }}" href="{{ $isPortalRoute ? route('employee.profile', ['tab' => 'documents']) : route('admin.employees.show', ['employee' => $employee, 'tab' => 'documents']) }}">Documents ({{ $visibleDocuments->count() }})</a>
        @if ($canViewHistory)
            <a class="erp-tab {{ $activeTab === 'history' ? 'active' : '' }}" href="{{ $isPortalRoute ? route('employee.profile', ['tab' => 'history']) : route('admin.employees.show', ['employee' => $employee, 'tab' => 'history']) }}">History</a>
        @endif
    </nav>

    {{-- TAB 1: OVERVIEW --}}
    @if ($activeTab === 'overview')
        <div class="invoice-doc-grid">
            <div class="invoice-info-card">
                <h3>Summary</h3>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Employee ID</span><strong>{{ $employee->employee_code }}</strong></div>
                    <div class="erp-kv-row"><span>Department</span><strong>{{ $employee->department?->name ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Designation</span><strong>{{ $employee->designation?->name ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Reporting Manager</span><strong>{{ $employee->reportingManager?->fullName() ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Joining Date</span><strong>{{ $employee->joining_date?->format('M j, Y') ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Employment Type</span><strong>{{ $employee->employmentTypeLabel() }}</strong></div>
                </div>
            </div>

            <div class="invoice-info-card">
                <h3>Account &amp; Status</h3>
                <div class="erp-kv-list" style="margin-bottom:16px;">
                    <div class="erp-kv-row"><span>Status</span><strong>{{ $employee->employmentStatusLabel() }}</strong></div>
                    <div class="erp-kv-row">
                        <span>Linked User</span>
                        <strong>{{ $employee->user ? $employee->user->email : 'Not linked' }}</strong>
                    </div>
                    <div class="erp-kv-row">
                        <span>ERP Role</span>
                        <strong>{{ $employee->user?->erpRole?->name ?? ($employee->user ? ucfirst($employee->user->role) : '-') }}</strong>
                    </div>
                    <div class="erp-kv-row"><span>Documents</span><strong>{{ $visibleDocuments->count() }} uploaded</strong></div>
                </div>

                @if ($canUpdateStatus && auth()->user()->can('editEmployment', $employee))
                    <form method="POST" action="{{ route('admin.employees.status', $employee) }}" style="display:flex; gap:8px; align-items:center;">
                        @csrf
                        @method('PATCH')
                        <select name="employment_status" style="min-height:36px;">
                            @foreach (\App\Models\Hr\Employee::EMPLOYMENT_STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($employee->employment_status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="admin-button secondary" style="min-height:36px;">Update Status</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($isPortalRoute && auth()->user()->can('updateOwnProfile', $employee))
            <div class="invoice-info-card" style="border-left:3px solid #f97316; margin-top:16px;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
                    <h3 style="margin:0;">Bank Account, PAN &amp; Aadhaar Details</h3>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a class="admin-button secondary btn-sm" href="{{ route('employee.profile.edit') }}">Edit Bank / KYC</a>
                        <a class="admin-button secondary btn-sm" href="{{ route('employee.profile', ['tab' => 'documents']) }}">Upload Aadhaar / PAN / Bank Proof</a>
                    </div>
                </div>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Bank Name</span><strong>{{ $employee->bank_name ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Holder</span><strong>{{ $employee->bank_account_holder ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Number</span><strong>{{ $employee->bank_account_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>IFSC Code</span><strong>{{ $employee->bank_ifsc ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>PAN Number</span><strong>{{ $employee->pan_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Aadhaar Number</span><strong>{{ $employee->aadhaar_number ?: '-' }}</strong></div>
                </div>
            </div>
        @endif

        @if ($employee->notes && (auth()->user()->hasPermission('employees.view') || auth()->user()->hasPermission('employees.edit')))
            <div class="invoice-info-card">
                <h3>Internal HR Notes</h3>
                <p>{!! nl2br(e($employee->notes)) !!}</p>
            </div>
        @endif

    {{-- TAB 2: PERSONAL DETAILS --}}
    @elseif ($activeTab === 'personal')
        <div class="invoice-doc-grid">
            <div class="invoice-info-card">
                <h3>Personal Information</h3>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Full Name</span><strong>{{ $employee->fullName() }}</strong></div>
                    <div class="erp-kv-row"><span>Email</span><strong>{{ $employee->email }}</strong></div>
                    <div class="erp-kv-row"><span>Phone</span><strong>{{ $employee->phone ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Date of Birth</span><strong>{{ $employee->date_of_birth?->format('M j, Y') ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Address</span><strong>{{ $employee->address ?: '-' }}</strong></div>
                </div>
            </div>

            <div class="invoice-info-card">
                <h3>Emergency Contact</h3>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Contact Name</span><strong>{{ $employee->emergency_contact_name ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Contact Phone</span><strong>{{ $employee->emergency_contact_phone ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Relationship</span><strong>{{ $employee->emergency_contact_relation ?: '-' }}</strong></div>
                </div>
            </div>
        </div>

        @if ($canViewFinancial)
            <div class="invoice-info-card" style="border-left:3px solid #f97316;">
                <h3>Bank &amp; Salary Information</h3>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Monthly Salary / CTC</span><strong>{{ $employee->salary_monthly !== null ? '₹'.number_format((float) $employee->salary_monthly, 2) : '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Bank Name</span><strong>{{ $employee->bank_name ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Holder</span><strong>{{ $employee->bank_account_holder ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Number</span><strong>{{ $employee->bank_account_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>IFSC Code</span><strong>{{ $employee->bank_ifsc ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>PAN Number</span><strong>{{ $employee->pan_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Aadhaar Number</span><strong>{{ $employee->aadhaar_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>UAN Number</span><strong>{{ $employee->uan_number ?: '-' }}</strong></div>
                </div>
            </div>
        @elseif ($isPortalRoute && auth()->user()->can('updateOwnProfile', $employee))
            <div class="invoice-info-card" style="border-left:3px solid #f97316;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
                    <h3 style="margin:0;">Bank Account, PAN &amp; Aadhaar Details</h3>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a class="admin-button secondary btn-sm" href="{{ route('employee.profile.edit') }}">Edit Bank / KYC</a>
                        <a class="admin-button secondary btn-sm" href="{{ route('employee.profile', ['tab' => 'documents']) }}">Upload Aadhaar / PAN / Bank Proof</a>
                    </div>
                </div>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Bank Name</span><strong>{{ $employee->bank_name ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Holder</span><strong>{{ $employee->bank_account_holder ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Account Number</span><strong>{{ $employee->bank_account_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>IFSC Code</span><strong>{{ $employee->bank_ifsc ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>PAN Number</span><strong>{{ $employee->pan_number ?: '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Aadhaar Number</span><strong>{{ $employee->aadhaar_number ?: '-' }}</strong></div>
                </div>
            </div>
        @endif

    {{-- TAB 3: EMPLOYMENT DETAILS --}}
    @elseif ($activeTab === 'employment')
        <div class="invoice-doc-grid">
            <div class="invoice-info-card">
                <h3>Employment Details</h3>
                <div class="erp-kv-list">
                    <div class="erp-kv-row"><span>Employee ID</span><strong>{{ $employee->employee_code }}</strong></div>
                    <div class="erp-kv-row"><span>Department</span><strong>{{ $employee->department?->name ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Designation</span><strong>{{ $employee->designation?->name ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Reporting Manager</span><strong>{{ $employee->reportingManager?->fullName() ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Joining Date</span><strong>{{ $employee->joining_date?->format('M j, Y') ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>Employment Type</span><strong>{{ $employee->employmentTypeLabel() }}</strong></div>
                    <div class="erp-kv-row"><span>Status</span><strong>{{ $employee->employmentStatusLabel() }}</strong></div>
                </div>
            </div>

            <div class="invoice-info-card">
                <h3>User Account Association</h3>
                <div class="erp-kv-list" style="margin-bottom:14px;">
                    <div class="erp-kv-row"><span>Linked User</span><strong>{{ $employee->user?->name ?? 'None' }}</strong></div>
                    <div class="erp-kv-row"><span>Login Email</span><strong>{{ $employee->user?->email ?? '-' }}</strong></div>
                    <div class="erp-kv-row"><span>ERP Role</span><strong>{{ $employee->user?->erpRole?->name ?? ($employee->user ? ucfirst($employee->user->role) : '-') }}</strong></div>
                </div>

                @if ($canLinkUser)
                    <form method="POST" action="{{ route('admin.employees.link-user', $employee) }}" class="invoice-form-grid" style="gap:10px;">
                        @csrf
                        @method('PATCH')
                        <label>
                            User Account
                            <select name="user_id" style="min-height:36px;">
                                <option value="">Unlink user account</option>
                                @foreach ($availableUsers as $u)
                                    <option value="{{ $u->id }}" @selected($employee->user_id === $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Assign ERP Role
                            <select name="role_id" style="min-height:36px;">
                                <option value="">Keep current role</option>
                                @foreach ($roles as $r)
                                    <option value="{{ $r->id }}" @selected($employee->user?->role_id === $r->id)>{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="full">
                            <button type="submit" class="admin-button secondary" style="min-height:36px;">Save User Link</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        @if ($employee->subordinates->isNotEmpty())
            <div class="invoice-info-card">
                <h3>Direct Reports ({{ $employee->subordinates->count() }})</h3>
                <div class="erp-kv-list">
                    @foreach ($employee->subordinates as $sub)
                        <div class="erp-kv-row">
                            <span>{{ $sub->employee_code }} · {{ $sub->fullName() }}</span>
                            <strong>{{ $sub->designation?->name ?? '-' }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    {{-- TAB 4: DOCUMENTS --}}
    @elseif ($activeTab === 'documents')
        @if ($canManageDocuments || ($isPortalRoute && auth()->user()->can('uploadOwnDocument', $employee)))
            <div class="invoice-section-card" style="margin-bottom:20px;">
                <h3 class="invoice-section-title">Upload Document (Aadhaar Card, PAN Card, Bank Proof &amp; Certificates)</h3>
                <form method="POST" action="{{ $isPortalRoute ? route('employee.documents.store') : route('admin.employees.documents.store', $employee) }}" enctype="multipart/form-data" class="invoice-form-grid">
                    @csrf
                    <label>
                        Document Title
                        <input type="text" name="title" placeholder="e.g. Signed Offer Letter" required>
                        @error('title') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        Document Type
                        <select name="document_type" required>
                            @foreach (\App\Models\Hr\EmployeeDocument::DOCUMENT_TYPES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('document_type') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        File (PDF, Image, DOC/DOCX — max 5MB)
                        <input type="file" name="document" required>
                        @error('document') <span class="field-error">{{ $message }}</span> @enderror
                    </label>
                    <label>
                        Issue Date
                        <input type="date" name="issue_date">
                    </label>
                    <label>
                        Expiry Date
                        <input type="date" name="expiry_date">
                    </label>
                    <label>
                        Notes
                        <input type="text" name="notes" placeholder="Optional note">
                    </label>
                    <div class="full">
                        <button type="submit" class="admin-button" style="min-height:38px;">Upload Document</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>TITLE</th>
                        <th>TYPE</th>
                        <th>FILE</th>
                        <th>DATES</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($visibleDocuments as $doc)
                        <tr>
                            <td><strong>{{ $doc->title }}</strong></td>
                            <td>{{ $doc->typeLabel() }}</td>
                            <td>{{ $doc->original_filename }} ({{ $doc->formattedSize() }})</td>
                            <td>
                                @if ($doc->issue_date) Issued: {{ $doc->issue_date->format('M j, Y') }} @endif
                                @if ($doc->expiry_date) · Exp: {{ $doc->expiry_date->format('M j, Y') }} @endif
                                @if (! $doc->issue_date && ! $doc->expiry_date) - @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $doc->is_verified ? 'status-pill--paid' : 'status-pill--draft' }}">
                                    {{ $doc->is_verified ? 'Verified' : 'Pending' }}
                                </span>
                            </td>
                            <td class="actions-td">
                                <div class="invoice-actions">
                                    <a class="quick-status-btn" href="{{ $isPortalRoute ? route('employee.documents.download', $doc) : route('admin.employees.documents.download', [$employee, $doc]) }}">Download</a>
                                    @if ($canManageDocuments)
                                        <form method="POST" action="{{ route('admin.employees.documents.verify', [$employee, $doc]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="quick-status-btn quick-status-btn--paid">
                                                {{ $doc->is_verified ? 'Unverify' : 'Verify' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.employees.documents.destroy', [$employee, $doc]) }}" data-confirm="Delete document {{ $doc->title }}?" data-confirm-title="Delete Document">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                                        </form>
                                    @elseif ($isPortalRoute && ! $doc->is_verified && auth()->user()->can('uploadOwnDocument', $employee))
                                        <form method="POST" action="{{ route('employee.documents.destroy', $doc) }}" data-confirm="Delete document {{ $doc->title }}?" data-confirm-title="Delete Document">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No documents uploaded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAB 5: HISTORY --}}
    @elseif ($activeTab === 'history' && $canViewHistory)
        <div class="erp-timeline">
            @forelse ($employee->auditLogs as $log)
                <div class="erp-timeline-item">
                    <div class="erp-timeline-head">
                        <strong>{{ strtoupper(str_replace('_', ' ', $log->action)) }} — {{ $log->summary }}</strong>
                        <span style="color:#64748b;">
                            {{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->format('M j, Y H:i') }}
                        </span>
                    </div>
                    @if ($log->new_values)
                        <div style="font-size:12px; color:#475569; margin-top:4px;">
                            Changes: {{ collect($log->new_values)->map(fn ($v, $k) => $k.': '.(is_array($v) ? json_encode($v) : $v))->implode(', ') }}
                        </div>
                    @endif
                </div>
            @empty
                <p style="color:#64748b;">No audit history recorded for this employee yet.</p>
            @endforelse
        </div>
    @endif
</section>
@endsection
