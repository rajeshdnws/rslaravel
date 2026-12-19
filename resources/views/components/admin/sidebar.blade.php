@props([
    'authUser',
    'unreadCount' => 0,
])
@php
    $canSelfService = (bool) ($authUser->employee || $authUser->hasPermission('employees.view_own'));
    $isPeopleActive = request()->routeIs('admin.employees*', 'admin.departments*', 'admin.designations*');
    $isHrActive = request()->routeIs('admin.hr*', 'admin.announcements*', 'admin.holidays*');
    $isAttendanceLeaveActive = request()->routeIs('admin.attendance*', 'admin.leaves*');
    $isPayrollActive = request()->routeIs('admin.payroll*');
    $isFinanceActive = request()->routeIs('admin.finance*');
    $isProjectsActive = request()->routeIs('admin.projects*', 'employee.projects*', 'employee.tasks*');
    $isSalesActive = request()->routeIs('admin.invoices*', 'admin.leads*', 'admin.inventory_*');
    $isCmsActive = request()->routeIs('admin.pages*', 'admin.posts*', 'admin.portfolio_projects*', 'admin.categories*', 'admin.media*', 'admin.seo*');
    $isSystemActive = request()->routeIs('admin.users*', 'admin.roles*', 'admin.settings*', 'admin.audit-logs*', 'admin.notifications*');

    $showPeople = $authUser->hasPermission('employees.view')
        || $authUser->hasPermission('employees.create')
        || $authUser->hasPermission('departments.view')
        || $authUser->hasPermission('designations.view')
        || $canSelfService;

    $showHr = $authUser->hasPermission('hr_lifecycle.manage')
        || $authUser->hasPermission('hr_documents.view')
        || $authUser->hasPermission('hr_documents.create')
        || $authUser->hasPermission('hr_documents.templates')
        || $authUser->hasPermission('announcements.view')
        || $authUser->hasPermission('announcements.manage')
        || $authUser->hasPermission('holidays.view')
        || $authUser->hasPermission('holidays.manage')
        || $authUser->hasPermission('hr_settings.manage')
        || (bool) $authUser->employee;

    $isHrDocsActive = request()->routeIs('admin.hr.documents*');
    $showHrDocs = $authUser->hasPermission('hr_documents.view')
        || $authUser->hasPermission('hr_documents.create')
        || $authUser->hasPermission('hr_documents.templates');

    $showAttendanceLeave = (bool) $authUser->employee
        || $authUser->hasPermission('attendance.approve_team')
        || $authUser->hasPermission('attendance.view_all')
        || $authUser->hasPermission('leave.approve_team')
        || $authUser->hasPermission('leave.view_all')
        || $authUser->hasPermission('leave.approve_hr')
        || $authUser->hasPermission('leave.manage_types')
        || $authUser->hasPermission('leave.allocate');

    $showPayroll = (bool) $authUser->employee
        || $authUser->hasPermission('payroll.view')
        || $authUser->hasPermission('payroll.process')
        || $authUser->hasPermission('payroll.approve')
        || $authUser->hasPermission('payroll.pay')
        || $authUser->hasPermission('payroll.manage_structures')
        || $authUser->hasPermission('payroll.configure')
        || $authUser->hasPermission('payroll.post_accounting');

    $showFinance = $authUser->hasPermission('finance.dashboard')
        || $authUser->hasPermission('finance.income')
        || $authUser->hasPermission('finance.expenses')
        || $authUser->hasPermission('finance.banking')
        || $authUser->hasPermission('finance.ledger')
        || $authUser->hasPermission('finance.budgets')
        || $authUser->hasPermission('finance.reports');

    $showProjects = $authUser->hasPermission('projects.view')
        || $authUser->hasPermission('projects.manage')
        || (bool) $authUser->employee;

    $showSales = $authUser->hasPermission('invoices.view')
        || $authUser->hasPermission('invoices.create')
        || $authUser->hasPermission('invoices.reports')
        || $authUser->hasPermission('cms.manage');

    $showCms = $authUser->hasPermission('cms.manage');

    $isAdminConsoleUser = $authUser->isSuperAdmin()
        || $showCms
        || $authUser->hasPermission('roles.view')
        || $authUser->hasPermission('audit_logs.view')
        || $authUser->hasPermission('employees.view')
        || $authUser->hasPermission('finance.dashboard')
        || $authUser->hasPermission('invoices.view')
        || $authUser->hasPermission('payroll.view')
        || $authUser->hasPermission('hr_lifecycle.manage')
        || $authUser->hasPermission('projects.view')
        || $authUser->hasPermission('projects.manage')
        || $authUser->hasPermission('attendance.approve_team')
        || $authUser->hasPermission('leave.approve_team');
@endphp

<aside class="sidebar" data-admin-sidebar aria-label="Primary Sidebar">
    <div class="erp-sidebar-header">
        <a class="admin-brand" href="{{ $isAdminConsoleUser ? route('admin.dashboard') : route('employee.dashboard') }}">
            @if (file_exists(public_path('rslogo.png')))
                <img class="admin-brand-logo" src="{{ parse_url(asset('rslogo.png'), PHP_URL_PATH) }}" alt="RS ORANGETECH Logo">
            @else
                <span>RS</span>
            @endif
            <div class="erp-brand-text">
                <strong>RS ORANGETECH</strong>
                <small>Enterprise ERP</small>
            </div>
        </a>
        <button type="button" class="erp-sidebar-close-btn" data-sidebar-close aria-label="Close navigation menu">
            <x-admin.icon name="x" :size="16" />
        </button>
    </div>

    <div class="erp-sidebar-scroll">
        <nav class="admin-nav">
            <div class="nav-group-label">Overview</div>
            @if ($isAdminConsoleUser)
                <a class="erp-nav-single {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" data-tooltip="Dashboard">
                    <span class="erp-nav-icon"><x-admin.icon name="dashboard" :size="18" /></span>
                    <span class="erp-nav-label">Dashboard</span>
                </a>
            @endif

            @if ($canSelfService)
                <a class="erp-nav-single {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}" data-tooltip="Employee Portal">
                    <span class="erp-nav-icon"><x-admin.icon name="user" :size="18" /></span>
                    <span class="erp-nav-label">Employee Portal</span>
                </a>
            @endif

            <div class="nav-group-label">Operations &amp; ERP</div>

            @if ($showPeople)
                <x-admin.nav-group id="people" label="People & Organization" icon="users" :active="$isPeopleActive">
                    @if ($authUser->hasPermission('employees.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.employees*') && ! request()->routeIs('admin.employees.my-profile', 'admin.employees.create') ? 'active' : '' }}" href="{{ route('admin.employees') }}">
                            <span class="erp-nav-child-dot"></span><span>Employees</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('employees.create'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.employees.create') ? 'active' : '' }}" href="{{ route('admin.employees.create') }}">
                            <span class="erp-nav-child-dot"></span><span>Add Employee</span>
                        </a>
                    @endif
                    @if ($canSelfService)
                        <a class="erp-nav-child {{ request()->routeIs('admin.employees.my-profile') ? 'active' : '' }}" href="{{ route('admin.employees.my-profile') }}">
                            <span class="erp-nav-child-dot"></span><span>My Profile</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('departments.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.departments*') ? 'active' : '' }}" href="{{ route('admin.departments') }}">
                            <span class="erp-nav-child-dot"></span><span>Departments</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('designations.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.designations*') ? 'active' : '' }}" href="{{ route('admin.designations') }}">
                            <span class="erp-nav-child-dot"></span><span>Designations</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showHr)
                <x-admin.nav-group id="hr" label="HR Management" icon="briefcase" :active="$isHrActive">
                    @if ($authUser->hasPermission('hr_lifecycle.manage') || $showHrDocs)
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.dashboard*') ? 'active' : '' }}" href="{{ route('admin.hr.dashboard') }}">
                            <span class="erp-nav-child-dot"></span><span>HR Dashboard</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('hr_lifecycle.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.recruitment*') ? 'active' : '' }}" href="{{ route('admin.hr.recruitment') }}">
                            <span class="erp-nav-child-dot"></span><span>Recruitment &amp; Onboarding</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.lifecycle*') ? 'active' : '' }}" href="{{ route('admin.hr.lifecycle') }}">
                            <span class="erp-nav-child-dot"></span><span>Employee Lifecycle</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.internships*') ? 'active' : '' }}" href="{{ route('admin.hr.internships') }}">
                            <span class="erp-nav-child-dot"></span><span>Internship &amp; Training</span>
                        </a>
                    @endif
                    @if ($showHrDocs)
                        <div class="erp-nav-subgroup {{ $isHrDocsActive ? 'has-active is-open' : '' }}" data-nav-subgroup="hr_documents" data-has-active="{{ $isHrDocsActive ? '1' : '0' }}">
                            <button type="button" class="erp-nav-subtrigger" data-nav-subtrigger aria-expanded="{{ $isHrDocsActive ? 'true' : 'false' }}">
                                <span class="erp-nav-subtrigger-left">
                                    <span class="erp-nav-child-dot"></span><span>Document Management</span>
                                </span>
                                <span class="erp-nav-subchevron"><x-admin.icon name="chevron-right" :size="13" /></span>
                            </button>
                            <div class="erp-nav-subchildren-wrap">
                                <div class="erp-nav-subchildren">
                                    @if ($authUser->hasPermission('hr_documents.view'))
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.index', 'admin.hr.documents.dashboard') ? 'active' : '' }}" href="{{ route('admin.hr.documents.index') }}">
                                            <span class="erp-nav-child-dot"></span><span>All Documents</span>
                                        </a>
                                    @endif
                                    @if ($authUser->hasPermission('hr_documents.create'))
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.create') ? 'active' : '' }}" href="{{ route('admin.hr.documents.create') }}">
                                            <span class="erp-nav-child-dot"></span><span>Generate New Document</span>
                                        </a>
                                    @endif
                                    @if ($authUser->hasPermission('hr_documents.templates'))
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.templates*', 'admin.hr.documents.types*', 'admin.hr.documents.signatories*') ? 'active' : '' }}" href="{{ route('admin.hr.documents.templates.index') }}">
                                            <span class="erp-nav-child-dot"></span><span>Document Templates</span>
                                        </a>
                                    @endif
                                    @if ($authUser->hasPermission('hr_documents.view'))
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.employee-letters*') ? 'active' : '' }}" href="{{ route('admin.hr.documents.employee-letters') }}">
                                            <span class="erp-nav-child-dot"></span><span>Employee Letters</span>
                                        </a>
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.internship-certificates*') ? 'active' : '' }}" href="{{ route('admin.hr.documents.internship-certificates') }}">
                                            <span class="erp-nav-child-dot"></span><span>Internship Certificates</span>
                                        </a>
                                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.documents.history*') ? 'active' : '' }}" href="{{ route('admin.hr.documents.history') }}">
                                            <span class="erp-nav-child-dot"></span><span>Document History</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($authUser->hasPermission('announcements.view') || $authUser->hasPermission('announcements.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.announcements*') ? 'active' : '' }}" href="{{ route('admin.announcements') }}">
                            <span class="erp-nav-child-dot"></span><span>Announcements</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('hr_lifecycle.manage') || $authUser->hasPermission('hr_settings.manage') || $authUser->hasPermission('announcements.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.policies*') ? 'active' : '' }}" href="{{ route('admin.hr.policies') }}">
                            <span class="erp-nav-child-dot"></span><span>Company Policies</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('holidays.view') || $authUser->hasPermission('holidays.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.holidays*') ? 'active' : '' }}" href="{{ route('admin.holidays') }}">
                            <span class="erp-nav-child-dot"></span><span>Holiday Calendar</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('hr_settings.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.settings*') ? 'active' : '' }}" href="{{ route('admin.hr.settings') }}">
                            <span class="erp-nav-child-dot"></span><span>HR &amp; Leave Settings</span>
                        </a>
                    @endif
                    @if ($authUser->employee)
                        <a class="erp-nav-child {{ request()->routeIs('admin.hr.my-resignation*') ? 'active' : '' }}" href="{{ route('admin.hr.my-resignation') }}">
                            <span class="erp-nav-child-dot"></span><span>My Resignation</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showAttendanceLeave)
                <x-admin.nav-group id="attendance" label="Attendance & Leave" icon="clock" :active="$isAttendanceLeaveActive">
                    @if ($authUser->employee)
                        <a class="erp-nav-child {{ request()->routeIs('admin.attendance.my*') ? 'active' : '' }}" href="{{ route('admin.attendance.my') }}">
                            <span class="erp-nav-child-dot"></span><span>My Attendance</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('attendance.approve_team') || $authUser->hasPermission('attendance.view_all'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.attendance.team*') ? 'active' : '' }}" href="{{ route('admin.attendance.team') }}">
                            <span class="erp-nav-child-dot"></span><span>Team Attendance</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.attendance.reports*') ? 'active' : '' }}" href="{{ route('admin.attendance.reports') }}">
                            <span class="erp-nav-child-dot"></span><span>Attendance Reports</span>
                        </a>
                    @endif
                    @if ($authUser->employee)
                        <a class="erp-nav-child {{ request()->routeIs('admin.leaves.my*') ? 'active' : '' }}" href="{{ route('admin.leaves.my') }}">
                            <span class="erp-nav-child-dot"></span><span>My Leaves</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('leave.approve_team') || $authUser->hasPermission('leave.view_all') || $authUser->hasPermission('leave.approve_hr'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.leaves.approvals*') ? 'active' : '' }}" href="{{ route('admin.leaves.approvals') }}">
                            <span class="erp-nav-child-dot"></span><span>Leave Approvals</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('leave.manage_types'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.leaves.types*') ? 'active' : '' }}" href="{{ route('admin.leaves.types') }}">
                            <span class="erp-nav-child-dot"></span><span>Leave Types</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('leave.allocate'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.leaves.allocations*') ? 'active' : '' }}" href="{{ route('admin.leaves.allocations') }}">
                            <span class="erp-nav-child-dot"></span><span>Leave Allocations</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showPayroll)
                <x-admin.nav-group id="payroll" label="Payroll" icon="wallet" :active="$isPayrollActive">
                    @if ($authUser->hasPermission('payroll.view') || $authUser->hasPermission('payroll.process') || $authUser->hasPermission('payroll.approve') || $authUser->hasPermission('payroll.pay'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.index', 'admin.payroll.show') ? 'active' : '' }}" href="{{ route('admin.payroll.index') }}">
                            <span class="erp-nav-child-dot"></span><span>Monthly Payroll Runs</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('payroll.manage_structures'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.structures*') ? 'active' : '' }}" href="{{ route('admin.payroll.structures') }}">
                            <span class="erp-nav-child-dot"></span><span>Salary Structures</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.adjustments*') ? 'active' : '' }}" href="{{ route('admin.payroll.adjustments') }}">
                            <span class="erp-nav-child-dot"></span><span>Payroll Adjustments</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.advances*') ? 'active' : '' }}" href="{{ route('admin.payroll.advances') }}">
                            <span class="erp-nav-child-dot"></span><span>Salary Advances</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('payroll.post_accounting') || $authUser->hasPermission('payroll.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.accounting*') ? 'active' : '' }}" href="{{ route('admin.payroll.accounting') }}">
                            <span class="erp-nav-child-dot"></span><span>Accounting Batches</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('payroll.configure'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.settings*') ? 'active' : '' }}" href="{{ route('admin.payroll.settings') }}">
                            <span class="erp-nav-child-dot"></span><span>Statutory Settings</span>
                        </a>
                    @endif
                    @if ($authUser->employee)
                        <a class="erp-nav-child {{ request()->routeIs('admin.payroll.my-payslips*') ? 'active' : '' }}" href="{{ route('admin.payroll.my-payslips') }}">
                            <span class="erp-nav-child-dot"></span><span>My Payslips</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showFinance)
                <x-admin.nav-group id="finance" label="Finance & Accounts" icon="banknote" :active="$isFinanceActive">
                    @if ($authUser->hasPermission('finance.dashboard'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.dashboard') ? 'active' : '' }}" href="{{ route('admin.finance.dashboard') }}">
                            <span class="erp-nav-child-dot"></span><span>Finance Dashboard</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.income'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.incomes*') ? 'active' : '' }}" href="{{ route('admin.finance.incomes') }}">
                            <span class="erp-nav-child-dot"></span><span>Income Records</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.expenses'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.expenses*') ? 'active' : '' }}" href="{{ route('admin.finance.expenses') }}">
                            <span class="erp-nav-child-dot"></span><span>Expenses</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.categories*') ? 'active' : '' }}" href="{{ route('admin.finance.categories') }}">
                            <span class="erp-nav-child-dot"></span><span>Expense Categories</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.vendors*') ? 'active' : '' }}" href="{{ route('admin.finance.vendors') }}">
                            <span class="erp-nav-child-dot"></span><span>Vendors</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.recurring*') ? 'active' : '' }}" href="{{ route('admin.finance.recurring') }}">
                            <span class="erp-nav-child-dot"></span><span>Recurring Expenses</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.banking'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.banking*') ? 'active' : '' }}" href="{{ route('admin.finance.banking') }}">
                            <span class="erp-nav-child-dot"></span><span>Bank &amp; Cash Accounts</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.reconciliations*') ? 'active' : '' }}" href="{{ route('admin.finance.reconciliations') }}">
                            <span class="erp-nav-child-dot"></span><span>Bank Reconciliation</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.ledger'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.coa*') ? 'active' : '' }}" href="{{ route('admin.finance.coa') }}">
                            <span class="erp-nav-child-dot"></span><span>Chart of Accounts</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.gl*') ? 'active' : '' }}" href="{{ route('admin.finance.gl') }}">
                            <span class="erp-nav-child-dot"></span><span>General Ledger</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.journals*') ? 'active' : '' }}" href="{{ route('admin.finance.journals') }}">
                            <span class="erp-nav-child-dot"></span><span>Journal Entries</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.budgets'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.budgets*') ? 'active' : '' }}" href="{{ route('admin.finance.budgets') }}">
                            <span class="erp-nav-child-dot"></span><span>Budgets</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('finance.reports'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.statements.pnl') ? 'active' : '' }}" href="{{ route('admin.finance.statements.pnl') }}">
                            <span class="erp-nav-child-dot"></span><span>Profit &amp; Loss</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.statements.balance-sheet') ? 'active' : '' }}" href="{{ route('admin.finance.statements.balance-sheet') }}">
                            <span class="erp-nav-child-dot"></span><span>Balance Sheet</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.finance.statements.cash-flow') ? 'active' : '' }}" href="{{ route('admin.finance.statements.cash-flow') }}">
                            <span class="erp-nav-child-dot"></span><span>Cash Flow Statement</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showProjects)
                <x-admin.nav-group id="projects" label="Projects & Tasks" icon="folder" :active="$isProjectsActive">
                    @if ($authUser->hasPermission('projects.view') || $authUser->hasPermission('projects.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.projects.index', 'admin.projects.show') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                            <span class="erp-nav-child-dot"></span><span>All Projects</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.projects.reports*') ? 'active' : '' }}" href="{{ route('admin.projects.reports') }}">
                            <span class="erp-nav-child-dot"></span><span>Progress Reports</span>
                        </a>
                    @endif
                    @if ($authUser->employee)
                        <a class="erp-nav-child {{ request()->routeIs('employee.projects*', 'employee.tasks*') ? 'active' : '' }}" href="{{ route('employee.projects') }}">
                            <span class="erp-nav-child-dot"></span><span>My Projects &amp; Tasks</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showSales)
                <x-admin.nav-group id="sales" label="Sales & Operations" icon="file-text" :active="$isSalesActive">
                    @if ($authUser->hasPermission('invoices.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.invoices', 'admin.invoices.show', 'admin.invoices.edit') ? 'active' : '' }}" href="{{ route('admin.invoices') }}">
                            <span class="erp-nav-child-dot"></span><span>Invoices</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('invoices.create'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.invoices.create') ? 'active' : '' }}" href="{{ route('admin.invoices.create') }}">
                            <span class="erp-nav-child-dot"></span><span>Create Invoice</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('invoices.reports'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.invoices.reports') ? 'active' : '' }}" href="{{ route('admin.invoices.reports') }}">
                            <span class="erp-nav-child-dot"></span><span>Invoice Financial Reports</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('cms.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.leads*') ? 'active' : '' }}" href="{{ route('admin.leads') }}">
                            <span class="erp-nav-child-dot"></span><span>Leads</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.inventory_installations*') ? 'active' : '' }}" href="{{ route('admin.inventory_installations') }}">
                            <span class="erp-nav-child-dot"></span><span>Client Installations</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.inventory_store_profiles*') ? 'active' : '' }}" href="{{ route('admin.inventory_store_profiles') }}">
                            <span class="erp-nav-child-dot"></span><span>Store Profiles</span>
                        </a>
                        <a class="erp-nav-child {{ request()->routeIs('admin.inventory_licenses*') ? 'active' : '' }}" href="{{ route('admin.inventory_licenses') }}">
                            <span class="erp-nav-child-dot"></span><span>Licenses</span>
                        </a>
                    @endif
                </x-admin.nav-group>
            @endif

            @if ($showCms)
                <x-admin.nav-group id="cms" label="Website CMS" icon="globe" :active="$isCmsActive">
                    <a class="erp-nav-child {{ request()->routeIs('admin.pages*') ? 'active' : '' }}" href="{{ route('admin.pages') }}">
                        <span class="erp-nav-child-dot"></span><span>Pages</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.posts*') ? 'active' : '' }}" href="{{ route('admin.posts') }}">
                        <span class="erp-nav-child-dot"></span><span>Blog Posts</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.portfolio_projects*') ? 'active' : '' }}" href="{{ route('admin.portfolio_projects') }}">
                        <span class="erp-nav-child-dot"></span><span>Portfolio</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                        <span class="erp-nav-child-dot"></span><span>Categories</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.media*') ? 'active' : '' }}" href="{{ route('admin.media') }}">
                        <span class="erp-nav-child-dot"></span><span>Media Library</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.seo*') && ! request()->routeIs('admin.seo.growth*') ? 'active' : '' }}" href="{{ route('admin.seo') }}">
                        <span class="erp-nav-child-dot"></span><span>SEO Settings</span>
                    </a>
                    <a class="erp-nav-child {{ request()->routeIs('admin.seo.growth*') ? 'active' : '' }}" href="{{ route('admin.seo.growth') }}">
                        <span class="erp-nav-child-dot"></span><span>Organic Growth</span>
                    </a>
                </x-admin.nav-group>
            @endif

            @php
                $showSystemMenu = $authUser->hasPermission('cms.manage')
                    || $authUser->hasPermission('roles.view')
                    || $authUser->hasPermission('audit_logs.view');
            @endphp

            @if ($showSystemMenu)
                <div class="nav-group-label">Administration</div>
                <x-admin.nav-group id="system" label="System & Security" icon="settings" :active="$isSystemActive" :badge="$unreadCount > 0 ? $unreadCount : null">
                    @if ($authUser->hasPermission('cms.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                            <span class="erp-nav-child-dot"></span><span>Users</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('roles.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.roles*') ? 'active' : '' }}" href="{{ route('admin.roles') }}">
                            <span class="erp-nav-child-dot"></span><span>Roles &amp; Permissions</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('cms.manage'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                            <span class="erp-nav-child-dot"></span><span>System Settings</span>
                        </a>
                    @endif
                    @if ($authUser->hasPermission('audit_logs.view'))
                        <a class="erp-nav-child {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}" href="{{ route('admin.audit-logs') }}">
                            <span class="erp-nav-child-dot"></span><span>Audit Logs</span>
                        </a>
                    @endif
                    <a class="erp-nav-child {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}" href="{{ route('admin.notifications') }}">
                        <span class="erp-nav-child-dot"></span><span>Notifications</span>
                    </a>
                </x-admin.nav-group>
            @else
                <a class="erp-nav-single {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}" href="{{ route('admin.notifications') }}" data-tooltip="Notifications">
                    <span class="erp-nav-icon"><x-admin.icon name="bell" :size="18" /></span>
                    <span class="erp-nav-label">Notifications</span>
                    @if ($unreadCount > 0)
                        <span class="erp-nav-badge">{{ $unreadCount }}</span>
                    @endif
                </a>
            @endif
        </nav>
    </div>

    <div class="erp-sidebar-footer">
        <a class="view-site" href="{{ route('home') }}" target="_blank" rel="noopener" data-tooltip="View Website">
            <x-admin.icon name="external-link" :size="16" />
            <span class="view-site-text">View Public Site</span>
        </a>
    </div>
</aside>
