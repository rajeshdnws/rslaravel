@props([
    'authUser',
    'heading' => 'Dashboard',
    'breadcrumbs' => null,
    'unreadCount' => 0,
])
@php
    $recentNotifications = $authUser->notifications()->latest()->take(5)->get();
    $initials = strtoupper(substr($authUser->name, 0, 1) . substr(strrchr($authUser->name, ' ') ?: $authUser->name, 1, 1));
    $crumbs = is_array($breadcrumbs) ? $breadcrumbs : [];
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
<header class="erp-topbar">
    <div class="erp-topbar-left">
        <button type="button" class="erp-sidebar-toggle" data-sidebar-toggle aria-label="Toggle navigation sidebar" title="Toggle sidebar">
            <x-admin.icon name="menu" :size="18" />
        </button>
        <div>
            <x-admin.breadcrumb
                :items="$crumbs"
                :current="$heading"
                :root-label="$isAdminConsoleUser ? 'Admin' : 'Employee Portal'"
                :root-url="$isAdminConsoleUser ? route('admin.dashboard') : route('employee.dashboard')"
            />
            <h1 style="font-size: 20px; font-weight: 800; color: var(--ink); line-height: 1.2;">{{ $heading }}</h1>
        </div>
    </div>

    <div class="erp-topbar-right">
        <div class="erp-global-search">
            <span class="erp-global-search-icon">
                <x-admin.icon name="search" :size="15" />
            </span>
            <input type="search" data-global-nav-search placeholder="Jump to module... (Ctrl+K)" aria-label="Search navigation modules" autocomplete="off">
            <div class="erp-search-results" data-global-nav-results hidden></div>
        </div>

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
                    <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="erp-dropdown-item" style="flex-direction:column; align-items:flex-start; gap:2px;">
                            <span style="font-size:12.5px; font-weight:{{ $notif->read_at ? '600' : '800' }}; color:var(--ink);">
                                {{ $notif->data['title'] ?? 'Notification' }}
                            </span>
                            <span style="font-size:11.5px; color:var(--muted); display:block; max-width:100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ $notif->data['message'] ?? $notif->created_at?->diffForHumans() }}
                            </span>
                        </button>
                    </form>
                @empty
                    <div class="erp-search-empty">All caught up — no notifications</div>
                @endforelse
                <div class="erp-dropdown-divider"></div>
                <a class="erp-dropdown-item" href="{{ route('admin.notifications') }}" style="justify-content:center; color:var(--orange); font-weight:700;">
                    View All Notifications
                </a>
            </div>
        </div>

        <div class="erp-dropdown" data-dropdown>
            <button type="button" class="erp-user-trigger" data-dropdown-toggle aria-expanded="false">
                <span class="admin-user-avatar">{{ $initials }}</span>
                <span class="erp-user-meta">
                    <strong>{{ $authUser->name }}</strong>
                    <small>{{ $authUser->erpRole?->name ?? ucfirst((string) $authUser->role) }}</small>
                </span>
                <x-admin.icon name="chevron-down" :size="14" style="color:var(--muted);" />
            </button>
            <div class="erp-dropdown-menu" data-dropdown-menu>
                <div class="erp-dropdown-head">
                    <strong>{{ $authUser->name }}</strong>
                    <small style="color:var(--muted); font-size:11px;">{{ $authUser->email }}</small>
                </div>
                @if ($authUser->employee || $authUser->hasPermission('employees.view_own'))
                    <a class="erp-dropdown-item" href="{{ route('admin.employees.my-profile') }}">
                        <x-admin.icon name="user" :size="15" />
                        <span>My Profile</span>
                    </a>
                    <a class="erp-dropdown-item" href="{{ route('employee.dashboard') }}">
                        <x-admin.icon name="briefcase" :size="15" />
                        <span>Employee Portal</span>
                    </a>
                @endif
                <a class="erp-dropdown-item" href="{{ route('admin.notifications') }}">
                    <x-admin.icon name="bell" :size="15" />
                    <span>Notifications</span>
                </a>
                <a class="erp-dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener">
                    <x-admin.icon name="external-link" :size="15" />
                    <span>Public Website</span>
                </a>
                <div class="erp-dropdown-divider"></div>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="erp-dropdown-item" style="color:#DC2626;">
                        <x-admin.icon name="logout" :size="15" />
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
