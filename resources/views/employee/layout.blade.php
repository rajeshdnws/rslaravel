<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Employee Portal' }} | RS ORANGETECH ERP</title>
    <link rel="icon" type="image/svg+xml" href="{{ parse_url(asset('favicon.svg'), PHP_URL_PATH) }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="{{ parse_url(asset('css/admin.css'), PHP_URL_PATH) }}?v={{ filemtime(public_path('css/admin.css')) }}">
    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $unreadCount = $authUser->unreadNotifications()->count();
        $recentNotifications = $authUser->notifications()->latest()->take(5)->get();
        $initials = strtoupper(substr($authUser->name, 0, 1) . substr(strrchr($authUser->name, ' ') ?: $authUser->name, 1, 1));
        $isAdminConsoleUser = $authUser->isSuperAdmin()
            || $authUser->hasPermission('cms.manage')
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
    <div class="admin-shell" data-admin-shell>
        <aside class="sidebar" data-admin-sidebar aria-label="Employee Portal Sidebar">
            <div class="erp-sidebar-header">
                <a class="admin-brand" href="{{ route('employee.dashboard') }}">
                    @if (file_exists(public_path('rslogo.png')))
                        <img class="admin-brand-logo" src="{{ parse_url(asset('rslogo.png'), PHP_URL_PATH) }}" alt="RS ORANGETECH Logo">
                    @else
                        <span>RS</span>
                    @endif
                    <div class="erp-brand-text">
                        <strong>RS ORANGETECH</strong>
                        <small>Employee Portal</small>
                    </div>
                </a>
                <button type="button" class="erp-sidebar-close-btn" data-sidebar-close aria-label="Close navigation menu">
                    <x-admin.icon name="x" :size="16" />
                </button>
            </div>

            <div class="erp-sidebar-scroll">
                <nav class="admin-nav">
                    <div class="nav-group-label">Self-Service</div>
                    <a class="erp-nav-single {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}" data-tooltip="Employee Dashboard">
                        <span class="erp-nav-icon"><x-admin.icon name="dashboard" :size="18" /></span>
                        <span class="erp-nav-label">Employee Dashboard</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.projects*', 'employee.tasks*') ? 'active' : '' }}" href="{{ route('employee.projects') }}" data-tooltip="My Projects & Tasks">
                        <span class="erp-nav-icon"><x-admin.icon name="folder" :size="18" /></span>
                        <span class="erp-nav-label">My Projects &amp; Tasks</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.profile*', 'admin.employees.my-profile') ? 'active' : '' }}" href="{{ route('employee.profile') }}" data-tooltip="My Profile">
                        <span class="erp-nav-icon"><x-admin.icon name="user" :size="18" /></span>
                        <span class="erp-nav-label">My Profile</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.password*') ? 'active' : '' }}" href="{{ route('employee.password.edit') }}" data-tooltip="Change Password">
                        <span class="erp-nav-icon"><x-admin.icon name="lock" :size="18" /></span>
                        <span class="erp-nav-label">Change Password</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.attendance*', 'admin.attendance.my') ? 'active' : '' }}" href="{{ route('employee.attendance') }}" data-tooltip="Attendance Details">
                        <span class="erp-nav-icon"><x-admin.icon name="clock" :size="18" /></span>
                        <span class="erp-nav-label">Attendance Details</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.leaves*', 'admin.leaves.my') ? 'active' : '' }}" href="{{ route('employee.leaves') }}" data-tooltip="Leave History">
                        <span class="erp-nav-icon"><x-admin.icon name="calendar" :size="18" /></span>
                        <span class="erp-nav-label">Leave History</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.payslips*', 'admin.payroll.my-payslips') ? 'active' : '' }}" href="{{ route('employee.payslips') }}" data-tooltip="Salary Slips">
                        <span class="erp-nav-icon"><x-admin.icon name="wallet" :size="18" /></span>
                        <span class="erp-nav-label">Salary Slips</span>
                    </a>

                    <div class="nav-group-label">Company</div>
                    <a class="erp-nav-single {{ request()->routeIs('employee.announcements*', 'admin.announcements*') ? 'active' : '' }}" href="{{ route('employee.announcements') }}" data-tooltip="Announcements">
                        <span class="erp-nav-icon"><x-admin.icon name="bell" :size="18" /></span>
                        <span class="erp-nav-label">Announcements</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.holidays*', 'admin.holidays*') ? 'active' : '' }}" href="{{ route('employee.holidays') }}" data-tooltip="Holiday Calendar">
                        <span class="erp-nav-icon"><x-admin.icon name="calendar" :size="18" /></span>
                        <span class="erp-nav-label">Holiday Calendar</span>
                    </a>
                    <a class="erp-nav-single {{ request()->routeIs('employee.resignation*', 'admin.hr.my-resignation*') ? 'active' : '' }}" href="{{ route('employee.resignation') }}" data-tooltip="Resignation">
                        <span class="erp-nav-icon"><x-admin.icon name="briefcase" :size="18" /></span>
                        <span class="erp-nav-label">Resignation</span>
                    </a>
                    @if ($isAdminConsoleUser)
                        <a class="erp-nav-single" href="{{ route('admin.dashboard') }}" data-tooltip="Admin Console">
                            <span class="erp-nav-icon"><x-admin.icon name="shield" :size="18" /></span>
                            <span class="erp-nav-label">Admin Console</span>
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

        <div class="erp-sidebar-backdrop" data-sidebar-backdrop data-sidebar-close></div>

        <div class="admin-main">
            <header class="erp-topbar">
                <div class="erp-topbar-left">
                    <button type="button" class="erp-sidebar-toggle" data-sidebar-toggle aria-label="Toggle navigation sidebar">
                        <x-admin.icon name="menu" :size="18" />
                    </button>
                    <div>
                        <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                            <a href="{{ route('employee.dashboard') }}">Employee Portal</a>
                            <span class="erp-breadcrumb-sep">/</span>
                            <span class="erp-breadcrumb-current">{{ $heading ?? 'My Workspace' }}</span>
                        </nav>
                        <h1 style="font-size: 20px; font-weight: 800; color: var(--ink); line-height: 1.2;">{{ $heading ?? 'My Workspace' }}</h1>
                    </div>
                </div>

                <div class="erp-topbar-right">
                    <div class="erp-dropdown" data-dropdown>
                        <button type="button" class="erp-icon-btn" data-dropdown-toggle aria-expanded="false" aria-label="Notifications">
                            <x-admin.icon name="bell" :size="18" />
                            @if ($unreadCount > 0)
                                <span class="erp-unread-dot">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                            @endif
                        </button>
                        <div class="erp-dropdown-menu erp-dropdown-menu--wide" data-dropdown-menu>
                            <div class="erp-dropdown-head">
                                <strong>Notifications</strong>
                                <span style="font-size:12px; color:var(--muted);">{{ $unreadCount }} unread</span>
                            </div>
                            @forelse ($recentNotifications as $notif)
                                <form method="POST" action="{{ route('employee.notifications.read', $notif->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="erp-dropdown-item" style="flex-direction:column; align-items:flex-start; gap:2px;">
                                        <span style="font-size:12.5px; font-weight:{{ $notif->read_at ? '600' : '800' }}; color:var(--ink);">{{ $notif->data['title'] ?? 'Notification' }}</span>
                                        <span style="font-size:11.5px; color:var(--muted);">{{ $notif->data['message'] ?? $notif->created_at?->diffForHumans() }}</span>
                                    </button>
                                </form>
                            @empty
                                <div class="erp-search-empty">No notifications yet</div>
                            @endforelse
                            <div class="erp-dropdown-divider"></div>
                            <a class="erp-dropdown-item" href="{{ route('employee.notifications') }}" style="justify-content:center; color:var(--orange); font-weight:700;">View All Alerts</a>
                        </div>
                    </div>

                    <div class="erp-dropdown" data-dropdown>
                        <button type="button" class="erp-user-trigger" data-dropdown-toggle aria-expanded="false">
                            <span class="admin-user-avatar">{{ $initials }}</span>
                            <span class="erp-user-meta">
                                <strong>{{ $authUser->name }}</strong>
                                <small>{{ $authUser->employee?->employee_code ?? ($authUser->erpRole?->name ?? 'Employee') }}</small>
                            </span>
                            <x-admin.icon name="chevron-down" :size="14" style="color:var(--muted);" />
                        </button>
                        <div class="erp-dropdown-menu" data-dropdown-menu>
                            <a class="erp-dropdown-item" href="{{ route('employee.profile') }}">
                                <x-admin.icon name="user" :size="15" /><span>My Profile</span>
                            </a>
                            <a class="erp-dropdown-item" href="{{ route('employee.password.edit') }}">
                                <x-admin.icon name="lock" :size="15" /><span>Change Password</span>
                            </a>
                            <a class="erp-dropdown-item" href="{{ route('employee.notifications') }}">
                                <x-admin.icon name="bell" :size="15" /><span>Notifications</span>
                            </a>
                            <div class="erp-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="erp-dropdown-item" style="color:#DC2626;">
                                    <x-admin.icon name="logout" :size="15" /><span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="erp-content">
                @yield('content')
            </main>
        </div>
    </div>

    <x-admin.modal />
    <script src="{{ parse_url(asset('js/admin-ui.js'), PHP_URL_PATH) }}?v={{ filemtime(public_path('js/admin-ui.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
