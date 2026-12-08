@extends('admin.layout', ['heading' => 'HR Lifecycle', 'title' => 'HR Lifecycle'])

@section('content')
<p class="invoice-subtitle">Manage employee onboarding, probation confirmation, promotions/transfers, and resignations/exits</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

@if ($errors->any())
    <div class="admin-alert">{{ $errors->first() }}</div>
@endif

<section class="panel invoice-panel">
    <nav class="erp-tabs" aria-label="HR lifecycle sections">
        <a class="erp-tab {{ $activeTab === 'onboarding' ? 'active' : '' }}" href="{{ route('admin.hr.lifecycle', ['tab' => 'onboarding']) }}">Onboarding</a>
        <a class="erp-tab {{ $activeTab === 'probation' ? 'active' : '' }}" href="{{ route('admin.hr.lifecycle', ['tab' => 'probation']) }}">Probation &amp; Confirmation</a>
        <a class="erp-tab {{ $activeTab === 'movements' ? 'active' : '' }}" href="{{ route('admin.hr.lifecycle', ['tab' => 'movements']) }}">Promotions &amp; Transfers</a>
        <a class="erp-tab {{ $activeTab === 'resignations' ? 'active' : '' }}" href="{{ route('admin.hr.lifecycle', ['tab' => 'resignations']) }}">Resignations &amp; Exit</a>
    </nav>

    {{-- TAB 1: ONBOARDING --}}
    @if ($activeTab === 'onboarding')
        <div class="invoice-doc-grid">
            <div class="invoice-section-card">
                <h3 class="invoice-section-title">Initialize Default Onboarding Checklist</h3>
                <form method="POST" action="{{ route('admin.hr.onboarding.init') }}" class="invoice-form-grid">
                    @csrf
                    <label>
                        Employee
                        <select name="employee_id" required>
                            <option value="">Select employee</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Target Due Date
                        <input type="date" name="due_date" value="{{ now()->addDays(7)->toDateString() }}">
                    </label>
                    <div class="full">
                        <button type="submit" class="admin-button" style="min-height:38px;">Generate Checklist</button>
                    </div>
                </form>
            </div>

            <div class="invoice-section-card">
                <h3 class="invoice-section-title">Add Custom Onboarding Task</h3>
                <form method="POST" action="{{ route('admin.hr.onboarding.tasks.store') }}" class="invoice-form-grid">
                    @csrf
                    <label>
                        Employee
                        <select name="employee_id" required>
                            <option value="">Select employee</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Category
                        <select name="category" required>
                            @foreach (\App\Models\Hr\EmployeeOnboardingTask::CATEGORIES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="full">
                        Task Title
                        <input type="text" name="title" placeholder="e.g. Issue company laptop & GitHub access" required>
                    </label>
                    <label>
                        Assigned To
                        <select name="assigned_to">
                            <option value="">Unassigned</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Due Date
                        <input type="date" name="due_date">
                    </label>
                    <div class="full">
                        <button type="submit" class="admin-button secondary" style="min-height:38px;">Add Task</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>TASK</th>
                        <th>CATEGORY</th>
                        <th>DUE DATE</th>
                        <th>STATUS</th>
                        <th>UPDATE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($onboardingTasks as $task)
                        <tr>
                            <td><strong>{{ $task->employee?->employee_code }}</strong> · {{ $task->employee?->fullName() }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ \App\Models\Hr\EmployeeOnboardingTask::CATEGORIES[$task->category] ?? $task->category }}</td>
                            <td>{{ $task->due_date?->format('M j, Y') ?? '-' }}</td>
                            <td>
                                <span class="status-pill {{ $task->status === 'completed' ? 'status-pill--active' : ($task->status === 'in_progress' ? 'status-pill--probation' : 'status-pill--draft') }}">
                                    {{ \App\Models\Hr\EmployeeOnboardingTask::STATUSES[$task->status] ?? $task->status }}
                                </span>
                            </td>
                            <td class="actions-td">
                                <form method="POST" action="{{ route('admin.hr.onboarding.tasks.update', $task) }}" style="display:flex; gap:6px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="width:auto; min-height:32px; padding:4px 8px;">
                                        @foreach (\App\Models\Hr\EmployeeOnboardingTask::STATUSES as $k => $lbl)
                                            <option value="{{ $k }}" @selected($task->status === $k)>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="quick-status-btn quick-status-btn--paid">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No onboarding tasks yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAB 2: PROBATION & CONFIRMATION --}}
    @elseif ($activeTab === 'probation')
        <div class="invoice-section-card" style="margin-bottom:20px;">
            <h3 class="invoice-section-title">Schedule Probation Review</h3>
            <form method="POST" action="{{ route('admin.hr.probation.store') }}" class="invoice-form-grid">
                @csrf
                <label>
                    Employee
                    <select name="employee_id" required>
                        <option value="">Select employee</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }} ({{ $emp->employmentStatusLabel() }})</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Probation End Date
                    <input type="date" name="probation_end_date" value="{{ now()->addMonths(3)->toDateString() }}" required>
                </label>
                <label>
                    Review Date
                    <input type="date" name="review_date" value="{{ now()->toDateString() }}">
                </label>
                <label>
                    Reviewer
                    <select name="reviewer_id">
                        <option value="">Select reviewer</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="full">
                    <button type="submit" class="admin-button" style="min-height:38px;">Create Probation Review</button>
                </div>
            </form>
        </div>

        <div class="table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>PROBATION END</th>
                        <th>OUTCOME</th>
                        <th>DECISION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($probationReviews as $review)
                        <tr>
                            <td>
                                <strong>{{ $review->employee?->employee_code }}</strong> · {{ $review->employee?->fullName() }}
                                <div style="font-size:12px; color:#64748b;">{{ $review->employee?->department?->name ?? '-' }}</div>
                            </td>
                            <td>
                                {{ $review->probation_end_date?->format('M j, Y') }}
                                @if ($review->extended_until)
                                    <div style="font-size:12px; color:#ea580c;">Extended until {{ $review->extended_until->format('M j, Y') }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $review->outcome === 'confirmed' ? 'status-pill--active' : ($review->outcome === 'terminated' ? 'status-pill--terminated' : 'status-pill--probation') }}">
                                    {{ \App\Models\Hr\ProbationReview::OUTCOMES[$review->outcome] ?? $review->outcome }}
                                </span>
                            </td>
                            <td class="actions-td">
                                @if ($review->outcome === 'pending' || $review->outcome === 'extended')
                                    <form method="POST" action="{{ route('admin.hr.probation.decide', $review) }}" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="outcome" style="width:auto; min-height:32px; padding:4px 8px;">
                                            <option value="confirmed">Confirm (Active)</option>
                                            <option value="extended">Extend</option>
                                            <option value="terminated">Terminate</option>
                                        </select>
                                        <input type="date" name="extended_until" style="width:135px; min-height:32px; padding:4px 8px;" title="If extending">
                                        <input type="text" name="feedback" placeholder="Review remarks" style="width:160px; min-height:32px; padding:4px 8px;">
                                        <button type="submit" class="quick-status-btn quick-status-btn--paid">Apply</button>
                                    </form>
                                @else
                                    <span style="font-size:12.5px; color:#64748b;">Decided {{ $review->decided_at?->format('M j, Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; padding:24px; color:#64748b;">No probation reviews recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAB 3: PROMOTIONS & TRANSFERS --}}
    @elseif ($activeTab === 'movements')
        <div class="invoice-section-card" style="margin-bottom:20px;">
            <h3 class="invoice-section-title">Record Promotion / Transfer</h3>
            <form method="POST" action="{{ route('admin.hr.movements.store') }}" class="invoice-form-grid">
                @csrf
                <label>
                    Employee
                    <select name="employee_id" required>
                        <option value="">Select employee</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->employee_code }} - {{ $emp->fullName() }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Movement Type
                    <select name="movement_type" required>
                        @foreach (\App\Models\Hr\EmployeeMovement::TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Effective Date
                    <input type="date" name="effective_date" value="{{ now()->toDateString() }}" required>
                </label>
                <label>
                    New Department
                    <select name="to_department_id">
                        <option value="">Keep existing department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    New Designation
                    <select name="to_designation_id">
                        <option value="">Keep existing designation</option>
                        @foreach ($designations as $desig)
                            <option value="{{ $desig->id }}">{{ $desig->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    New Reporting Manager
                    <select name="to_manager_id">
                        <option value="">Keep existing manager</option>
                        @foreach ($employees as $mgr)
                            <option value="{{ $mgr->id }}">{{ $mgr->fullName() }} ({{ $mgr->employee_code }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="full">
                    Reason / Notes
                    <input type="text" name="reason" placeholder="Reason for promotion or transfer">
                </label>
                <div class="full">
                    <button type="submit" class="admin-button" style="min-height:38px;">Apply Promotion / Transfer</button>
                </div>
            </form>
        </div>

        <div class="table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>EFFECTIVE</th>
                        <th>EMPLOYEE</th>
                        <th>TYPE</th>
                        <th>FROM → TO</th>
                        <th>REASON</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $mv)
                        <tr>
                            <td>{{ $mv->effective_date?->format('M j, Y') }}</td>
                            <td><strong>{{ $mv->employee?->employee_code }}</strong> · {{ $mv->employee?->fullName() }}</td>
                            <td>{{ \App\Models\Hr\EmployeeMovement::TYPES[$mv->movement_type] ?? $mv->movement_type }}</td>
                            <td>
                                Dept: {{ $mv->fromDepartment?->name ?? '-' }} → <strong>{{ $mv->toDepartment?->name ?? '-' }}</strong><br>
                                <small style="color:#64748b;">Role: {{ $mv->fromDesignation?->name ?? '-' }} → {{ $mv->toDesignation?->name ?? '-' }}</small>
                            </td>
                            <td>{{ $mv->reason ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No promotions or transfers recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    {{-- TAB 4: RESIGNATIONS & EXIT --}}
    @elseif ($activeTab === 'resignations')
        <div class="table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>DATES</th>
                        <th>REASON</th>
                        <th>STATUS</th>
                        <th>EXIT CLEARANCE &amp; ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resignations as $res)
                        <tr>
                            <td>
                                <strong>{{ $res->employee?->employee_code }}</strong> · {{ $res->employee?->fullName() }}
                                <div style="font-size:12px; color:#64748b;">{{ $res->employee?->department?->name ?? '-' }}</div>
                            </td>
                            <td>
                                Resigned: {{ $res->resignation_date?->format('M j, Y') }}<br>
                                <small style="color:#64748b;">LWD: {{ $res->last_working_day?->format('M j, Y') ?? '-' }} ({{ $res->notice_period_days }}d)</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($res->reason, 60) }}</td>
                            <td>
                                <span class="status-pill {{ $res->status === 'exit_completed' ? 'status-pill--resigned' : ($res->status === 'accepted' ? 'status-pill--notice_period' : 'status-pill--draft') }}">
                                    {{ \App\Models\Hr\EmployeeResignation::STATUSES[$res->status] ?? $res->status }}
                                </span>
                            </td>
                            <td class="actions-td">
                                @if (in_array($res->status, ['submitted', 'accepted'], true))
                                    <form method="POST" action="{{ route('admin.hr.resignations.process', $res) }}" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" style="width:auto; min-height:32px; padding:4px 8px;">
                                            <option value="accepted" @selected($res->status === 'accepted')>Accept (Notice Period)</option>
                                            <option value="exit_completed">Complete Exit (Resigned)</option>
                                            <option value="rejected">Reject</option>
                                        </select>
                                        <label style="display:inline-flex; align-items:center; gap:4px; font-size:12px;"><input type="checkbox" name="asset_clearance_done" value="1" @checked($res->asset_clearance_done) style="width:14px; min-height:14px;"> Assets</label>
                                        <label style="display:inline-flex; align-items:center; gap:4px; font-size:12px;"><input type="checkbox" name="knowledge_transfer_done" value="1" @checked($res->knowledge_transfer_done) style="width:14px; min-height:14px;"> KT</label>
                                        <label style="display:inline-flex; align-items:center; gap:4px; font-size:12px;"><input type="checkbox" name="fnf_clearance_done" value="1" @checked($res->fnf_clearance_done) style="width:14px; min-height:14px;"> Exit Check</label>
                                        <button type="submit" class="quick-status-btn quick-status-btn--paid">Process</button>
                                    </form>
                                @else
                                    <span style="font-size:12.5px; color:#64748b;">Processed {{ $res->processed_at?->format('M j, Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No resignation requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
