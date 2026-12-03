<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Panel' }} | RS Orange Tech</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="{{ parse_url(asset('css/admin.css'), PHP_URL_PATH) }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span>RS</span>
                <strong>Admin</strong>
            </a>
            <nav class="admin-nav">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-invoices {{ request()->routeIs('admin.invoices*') ? 'active' : '' }}" href="{{ route('admin.invoices') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <line x1="10" y1="9" x2="8" y2="9"></line>
                    </svg>
                    <span>Invoices</span>
                </a>
                @foreach (config('admin.resources') as $slug => $item)
                    <a class="{{ request()->routeIs('admin.'.$slug) ? 'active' : '' }}" href="{{ route('admin.'.$slug) }}">{{ $item['title'] }}</a>
                @endforeach
            </nav>
            <a class="view-site" href="{{ route('home') }}">View Website</a>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="crumb">Admin Panel</p>
                    <h1>{{ $heading ?? 'Dashboard' }}</h1>
                </div>
                <div class="admin-user">
                    <span>{{ strtoupper(substr(auth()->user()->name, 0, 1).substr(strrchr(auth()->user()->name, ' ') ?: auth()->user()->name, 1, 1)) }}</span>
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Logout</button>
                    </form>
                </div>
            </header>

            @yield('content')
        </div>
    </div>
</body>
</html>
