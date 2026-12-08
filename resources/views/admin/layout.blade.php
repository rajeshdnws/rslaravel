<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} | RS ORANGETECH ERP</title>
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
    @endphp
    <div class="admin-shell" data-admin-shell>
        <x-admin.sidebar :auth-user="$authUser" :unread-count="$unreadCount" />

        <div class="erp-sidebar-backdrop" data-sidebar-backdrop data-sidebar-close></div>

        <div class="admin-main">
            <x-admin.header
                :auth-user="$authUser"
                :heading="$heading ?? 'Dashboard'"
                :breadcrumbs="$breadcrumbs ?? []"
                :unread-count="$unreadCount"
            />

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
