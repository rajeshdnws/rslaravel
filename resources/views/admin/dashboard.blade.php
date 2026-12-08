@extends('admin.layout', ['heading' => 'Dashboard', 'title' => 'Dashboard'])

@section('content')
@php
    $authUser = auth()->user();
    $myEmployee = $authUser->employee;
    $todayAttendance = $myEmployee
        ? \App\Models\Hr\AttendanceRecord::where('employee_id', $myEmployee->id)->whereDate('attendance_date', today()->toDateString())->first()
        : null;
    $recentAnnouncements = \App\Models\Hr\Announcement::visibleForEmployee($myEmployee)->latest('id')->limit(4)->get();
    $upcomingHolidays = \App\Models\Hr\Holiday::where('is_active', true)->whereDate('holiday_date', '>=', today()->toDateString())->orderBy('holiday_date')->limit(4)->get();

    $canEmployees = $authUser->hasPermission('employees.view');
    $canAttendance = $authUser->hasPermission('attendance.approve_team') || $authUser->hasPermission('attendance.view_all');
    $canLeaveApprovals = $authUser->hasPermission('leave.approve_team') || $authUser->hasPermission('leave.view_all') || $authUser->hasPermission('leave.approve_hr');
    $canInvoices = $authUser->hasPermission('invoices.view');
    $canFinance = $authUser->hasPermission('finance.dashboard') || $authUser->hasPermission('finance.reports');
    $canProjects = $authUser->hasPermission('projects.view') || $authUser->hasPermission('projects.manage');

    $financeData = $canFinance ? app(\App\Services\Finance\FinancialStatementService::class)->dashboardMetrics() : null;
    $empCount = $canEmployees ? \App\Models\Hr\Employee::count() : 0;
    $activeEmpCount = $canEmployees ? \App\Models\Hr\Employee::where('employment_status', 'active')->count() : 0;
    $todayPresentCount = $canAttendance
        ? \App\Models\Hr\AttendanceRecord::whereDate('attendance_date', today()->toDateString())->whereIn('status', ['present', 'late', 'half_day'])->count()
        : 0;
    $pendingCorrectionsCount = $canAttendance ? \App\Models\Hr\AttendanceCorrection::where('status', 'pending')->count() : 0;
    $pendingLeavesCount = $canLeaveApprovals ? \App\Models\Hr\LeaveApplication::whereIn('status', ['pending_manager', 'pending_hr'])->count() : 0;
    $activeProjects = $canProjects ? \App\Models\Projects\ErpProject::where('status', 'active')->latest('id')->limit(5)->get() : collect();
    $activeProjectsCount = $canProjects ? \App\Models\Projects\ErpProject::where('status', 'active')->count() : 0;
    $recentInvoices = $canInvoices ? \App\Models\Invoice::latest('id')->limit(5)->get() : collect();
    $invoiceCount = $canInvoices ? \App\Models\Invoice::count() : 0;
    $pendingLeaveList = $canLeaveApprovals
        ? \App\Models\Hr\LeaveApplication::with(['employee:id,first_name,last_name,employee_code', 'leaveType:id,name'])->whereIn('status', ['pending_manager', 'pending_hr'])->latest('id')->limit(4)->get()
        : collect();
@endphp

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif
@if (session('alert'))
    <x-admin.alert type="error">{{ session('alert') }}</x-admin.alert>
@endif

<x-admin.page-header
    eyebrow="RS ORANGETECH ERP"
    title="Welcome back, {{ $authUser->name }}"
    subtitle="Live operational metrics, workforce attendance, projects, and accounting overview."
>
    <x-slot:actions>
        @if ($myEmployee)
            <a class="admin-button secondary btn-sm" href="{{ route('employee.dashboard') }}">Employee Portal</a>
        @endif
        @if ($authUser->hasPermission('employees.create'))
            <a class="admin-button secondary btn-sm" href="{{ route('admin.employees.create') }}">+ Add Employee</a>
        @endif
        @if ($authUser->hasPermission('invoices.create'))
            <a class="admin-button btn-sm" href="{{ route('admin.invoices.create') }}">+ New Invoice</a>
        @endif
    </x-slot:actions>
</x-admin.page-header>

@if ($myEmployee)
    <section class="panel" style="margin-bottom:20px; border-left:4px solid var(--orange);">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0; font-size:16px; font-weight:800;">Today's Attendance ({{ today()->format('d M Y') }})</h2>
                <p style="margin:4px 0 0; font-size:13px; color:var(--muted);">
                    @if (! $todayAttendance)
                        You have not checked in yet today.
                    @elseif ($todayAttendance->check_out_at)
                        Checked out &middot; Worked {{ $todayAttendance->formattedWorkedHours() }} ({{ \App\Models\Hr\AttendanceRecord::STATUSES[$todayAttendance->status] ?? $todayAttendance->status }})
                    @else
                        Checked in at {{ $todayAttendance->check_in_at?->format('h:i A') }}
                        @if ($todayAttendance->work_mode === 'wfh') &middot; Work From Home @endif
                        @if ($todayAttendance->is_late) &middot; Late (+{{ $todayAttendance->late_minutes }} min) @endif
                    @endif
                </p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                @if (! $todayAttendance)
                    <form method="POST" action="{{ route('admin.attendance.check-in') }}" style="display:flex; gap:8px; margin:0; flex-wrap:wrap;">
                        @csrf
                        <select name="work_mode" style="min-height:38px; font-size:13px;">
                            <option value="office">Office</option>
                            <option value="wfh">Work From Home</option>
                        </select>
                        <button type="submit" class="admin-button btn-sm">Check In Now</button>
                    </form>
                @elseif (! $todayAttendance->check_out_at)
                    <form method="POST" action="{{ route('admin.attendance.check-out') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="admin-button btn-sm" style="background:#059669;">Check Out</button>
                    </form>
                @endif
                <a class="admin-button secondary btn-sm" href="{{ route('admin.attendance.my') }}">Attendance Log</a>
                <a class="admin-button secondary btn-sm" href="{{ route('admin.leaves.my') }}">Apply Leave</a>
            </div>
        </div>
    </section>
@endif

<section class="metric-grid">
    @if ($canFinance && $financeData)
        <x-admin.stat-card
            label="Monthly Revenue"
            :value="'INR ' . number_format((float) $financeData['monthly_revenue'], 2)"
            :meta="$financeData['period_label']"
            icon="trending-up"
            tone="green"
            :href="route('admin.finance.dashboard')"
        />
        <x-admin.stat-card
            label="Monthly Expenses"
            :value="'INR ' . number_format((float) $financeData['monthly_expenses'], 2)"
            :meta="$financeData['pending_payments_count'] . ' unpaid vendor bills'"
            icon="banknote"
            tone="red"
            :href="route('admin.finance.expenses')"
        />
        <x-admin.stat-card
            label="Net Profit"
            :value="'INR ' . number_format((float) $financeData['net_profit'], 2)"
            :meta="'Bank: INR ' . number_format((float) $financeData['bank_balance'], 0)"
            icon="wallet"
            tone="blue"
            :href="route('admin.finance.statements.pnl')"
        />
        <x-admin.stat-card
            label="Outstanding Invoices"
            :value="'INR ' . number_format((float) $financeData['outstanding_invoices_total'], 2)"
            :meta="$financeData['outstanding_invoices_count'] . ' open receivables'"
            icon="file-text"
            tone="amber"
            :href="route('admin.invoices')"
        />
    @endif

    @if ($canEmployees)
        <x-admin.stat-card
            label="Workforce"
            :value="number_format($empCount)"
            :meta="$activeEmpCount . ' active employees'"
            icon="users"
            tone="blue"
            :href="route('admin.employees')"
        />
    @endif

    @if ($canAttendance)
        <x-admin.stat-card
            label="Today's Attendance"
            :value="number_format($todayPresentCount)"
            :meta="$pendingCorrectionsCount . ' pending corrections'"
            icon="clock"
            tone="green"
            :href="route('admin.attendance.team')"
        />
    @endif

    @if ($canLeaveApprovals)
        <x-admin.stat-card
            label="Leave Queue"
            :value="number_format($pendingLeavesCount)"
            meta="Awaiting manager or HR review"
            icon="calendar"
            tone="amber"
            :href="route('admin.leaves.approvals')"
        />
    @endif

    @if ($canProjects)
        <x-admin.stat-card
            label="Active Projects"
            :value="number_format($activeProjectsCount)"
            meta="Live ERP project tracks"
            icon="folder"
            tone="orange"
            :href="route('admin.projects.index')"
        />
    @endif

    @if (! $canFinance && $canInvoices)
        <x-admin.stat-card
            label="Total Invoices"
            :value="number_format($invoiceCount)"
            meta="Sales & billing ledger"
            icon="file-text"
            tone="orange"
            :href="route('admin.invoices')"
        />
    @endif
</section>

@if ($canFinance && $financeData && !empty($financeData['monthly_series']))
    @php
        $series = $financeData['monthly_series'];
        $maxVal = max(1, collect($series)->max(fn ($r) => max((float) $r['revenue'], (float) $r['expense'])));
        $chartW = 720;
        $chartH = 220;
        $padL = 48;
        $padR = 16;
        $padT = 16;
        $padB = 34;
        $plotW = $chartW - $padL - $padR;
        $plotH = $chartH - $padT - $padB;
        $groupW = $plotW / max(1, count($series));
    @endphp
    <div style="margin-bottom:20px;">
        <x-admin.card title="Revenue vs Expenses (Last 6 Months)" subtitle="Posted General Ledger performance across recent billing cycles">
            <x-slot:actions>
                <div class="report-legend">
                    <span class="report-legend-item"><span class="report-dot" style="background:#F97316;"></span> Revenue</span>
                    <span class="report-legend-item"><span class="report-dot" style="background:#4F6BED;"></span> Expenses</span>
                </div>
            </x-slot:actions>
            <div class="report-svg-wrap">
                <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" style="width:100%; max-width:{{ $chartW }}px; height:auto; display:block;" role="img" aria-label="Revenue vs Expenses chart">
                    @for ($g = 0; $g <= 4; $g++)
                        @php
                            $gy = $padT + ($plotH * $g / 4);
                            $gVal = round($maxVal * (4 - $g) / 4);
                        @endphp
                        <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $chartW - $padR }}" y2="{{ $gy }}" stroke="#E2E8F0" stroke-dasharray="3 3" />
                        <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10.5" fill="#64748B">{{ number_format($gVal / 1000, 1) }}k</text>
                    @endfor

                    @foreach ($series as $idx => $point)
                        @php
                            $cx = $padL + ($idx * $groupW) + ($groupW / 2);
                            $revH = max(2, round(((float) $point['revenue'] / $maxVal) * $plotH, 1));
                            $expH = max(2, round(((float) $point['expense'] / $maxVal) * $plotH, 1));
                            $barW = min(24, max(12, ($groupW - 22) / 2));
                        @endphp
                        <rect x="{{ $cx - $barW - 2 }}" y="{{ $padT + $plotH - $revH }}" width="{{ $barW }}" height="{{ $revH }}" rx="4" fill="#F97316">
                            <title>{{ $point['label'] }} Revenue: INR {{ number_format((float) $point['revenue'], 2) }}</title>
                        </rect>
                        <rect x="{{ $cx + 2 }}" y="{{ $padT + $plotH - $expH }}" width="{{ $barW }}" height="{{ $expH }}" rx="4" fill="#4F6BED">
                            <title>{{ $point['label'] }} Expenses: INR {{ number_format((float) $point['expense'], 2) }}</title>
                        </rect>
                        <text x="{{ $cx }}" y="{{ $chartH - 10 }}" text-anchor="middle" font-size="11" font-weight="600" fill="#475569">{{ $point['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </x-admin.card>
    </div>
@endif

<div class="admin-grid">
    @if ($canInvoices)
        <x-admin.card title="Recent Invoices" subtitle="Latest client billing records">
            <x-slot:actions>
                <a class="admin-button secondary btn-sm" href="{{ route('admin.invoices') }}">All Invoices</a>
            </x-slot:actions>
            @if ($recentInvoices->isEmpty())
                <x-admin.empty-state icon="file-text" title="No invoices created yet" description="Create your first GST or non-GST invoice to track receivables." />
            @else
                <x-admin.table>
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentInvoices as $inv)
                            <tr>
                                <td><a class="invoice-number-link" href="{{ route('admin.invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->customer_name }}</td>
                                <td style="font-weight:700;">{{ $inv->currency ?? 'INR' }} {{ number_format((float) $inv->total_amount, 2) }}</td>
                                <td><x-admin.badge :variant="$inv->status">{{ $inv->status }}</x-admin.badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-admin.table>
            @endif
        </x-admin.card>
    @elseif ($canProjects)
        <x-admin.card title="Active Projects" subtitle="Current ongoing delivery tracks">
            <x-slot:actions>
                <a class="admin-button secondary btn-sm" href="{{ route('admin.projects.index') }}">View Projects</a>
            </x-slot:actions>
            @if ($activeProjects->isEmpty())
                <x-admin.empty-state icon="folder" title="No active projects" description="Projects marked Active appear here with completion progress." />
            @else
                <div class="activity-list">
                    @foreach ($activeProjects as $proj)
                        <div>
                            <div style="display:flex; justify-content:space-between; gap:10px; align-items:center;">
                                <a href="{{ route('admin.projects.show', $proj) }}" style="font-weight:700; color:var(--ink);">{{ $proj->project_code }} &middot; {{ $proj->name }}</a>
                                <span style="font-size:12px; font-weight:700; color:var(--orange);">{{ (int) ($proj->progress_percent ?? 0) }}%</span>
                            </div>
                            <span style="margin-top:4px; display:block;">{{ $proj->client_name ?? 'Internal Project' }} @if($proj->due_date) &middot; Due {{ $proj->due_date->format('d M Y') }} @endif</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-admin.card>
    @endif

    <x-admin.card title="Announcements & Holidays" subtitle="Company notices and upcoming holiday dates">
        <x-slot:actions>
            @if ($authUser->hasPermission('announcements.view') || $authUser->hasPermission('announcements.manage'))
                <a class="admin-button secondary btn-sm" href="{{ route('admin.announcements') }}">All Notices</a>
            @endif
        </x-slot:actions>
        <div class="activity-list">
            @forelse ($recentAnnouncements as $ann)
                <div>
                    <div style="display:flex; justify-content:space-between; gap:8px;">
                        <strong>{{ $ann->title }}</strong>
                        <span style="font-size:11.5px;">{{ $ann->created_at?->format('d M') }}</span>
                    </div>
                    <span>{{ \Illuminate\Support\Str::limit($ann->content, 100) }}</span>
                </div>
            @empty
                <p style="color:var(--muted); margin:0;">No company announcements posted yet.</p>
            @endforelse
            @foreach ($upcomingHolidays as $hol)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; background:#F8FAFC; border-style:dashed;">
                    <div>
                        <strong style="font-size:13px;">{{ $hol->name }}</strong>
                        <span>Upcoming Holiday</span>
                    </div>
                    <x-admin.badge variant="probation">{{ $hol->holiday_date?->format('d M Y') }}</x-admin.badge>
                </div>
            @endforeach
        </div>
    </x-admin.card>
</div>

@if ($canLeaveApprovals && $pendingLeaveList->isNotEmpty())
    <div style="margin-top:20px;">
        <x-admin.card title="Pending Leave Requests" subtitle="Leave requests awaiting approval action">
            <x-slot:actions>
                <a class="admin-button secondary btn-sm" href="{{ route('admin.leaves.approvals') }}">Open Leave Queue</a>
            </x-slot:actions>
            <x-admin.table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Dates</th>
                        <th>Days</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingLeaveList as $lv)
                        <tr>
                            <td><strong>{{ $lv->employee?->full_name ?? 'Employee' }}</strong></td>
                            <td>{{ $lv->leaveType?->name ?? 'Leave' }}</td>
                            <td>{{ $lv->start_date?->format('d M Y') }} &ndash; {{ $lv->end_date?->format('d M Y') }}</td>
                            <td>{{ $lv->total_days }}</td>
                            <td><x-admin.badge variant="on_leave">{{ str_replace('_', ' ', strtoupper($lv->status)) }}</x-admin.badge></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table>
        </x-admin.card>
    </div>
@endif

<div style="margin-top:20px;">
    <x-admin.card title="Quick ERP Workspaces" subtitle="Direct access based on your role permissions">
        <div class="module-grid">
            @if ($myEmployee)
                <a class="module-card" href="{{ route('admin.employees.my-profile') }}">
                    <span>Self-Service</span>
                    <strong>My Profile</strong>
                    <small>Personal details, documents, and shift overview.</small>
                </a>
                <a class="module-card" href="{{ route('admin.payroll.my-payslips') }}">
                    <span>Compensation</span>
                    <strong>Salary Slips</strong>
                    <small>View monthly earnings and download PDF payslips.</small>
                </a>
            @endif
            @if ($canEmployees)
                <a class="module-card" href="{{ route('admin.employees') }}">
                    <span>Directory</span>
                    <strong>Employees</strong>
                    <small>Manage profiles, designations, and onboarding.</small>
                </a>
            @endif
            @if ($canProjects)
                <a class="module-card" href="{{ route('admin.projects.index') }}">
                    <span>Delivery</span>
                    <strong>Projects &amp; Tasks</strong>
                    <small>Track client deliverables, tasks, and milestones.</small>
                </a>
            @endif
            @if ($canFinance)
                <a class="module-card" href="{{ route('admin.finance.journals') }}">
                    <span>Accounting</span>
                    <strong>Journal &amp; Ledger</strong>
                    <small>Double-entry journals, COA, and trial statements.</small>
                </a>
            @endif
            @if ($authUser->hasPermission('payroll.view') || $authUser->hasPermission('payroll.process'))
                <a class="module-card" href="{{ route('admin.payroll.index') }}">
                    <span>Payroll</span>
                    <strong>Monthly Runs</strong>
                    <small>Calculate, review, approve, and post salary runs.</small>
                </a>
            @endif
            @if ($canInvoices)
                <a class="module-card" href="{{ route('admin.invoices.reports') }}">
                    <span>Analytics</span>
                    <strong>Financial Reports</strong>
                    <small>Year-wise revenue, collections, and dues breakdown.</small>
                </a>
            @endif
        </div>
    </x-admin.card>
</div>
@endsection
