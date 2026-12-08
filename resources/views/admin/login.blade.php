<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | RS ORANGETECH ERP</title>
    <link rel="icon" type="image/svg+xml" href="{{ parse_url(asset('favicon.svg'), PHP_URL_PATH) }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="{{ parse_url(asset('css/admin.css'), PHP_URL_PATH) }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin-login-page">
    <main class="login-shell">
        <div class="login-panel">
            <div class="login-brand admin-brand" style="padding:0; gap:12px;">
                @if (file_exists(public_path('rslogo.png')))
                    <img class="admin-brand-logo" src="{{ parse_url(asset('rslogo.png'), PHP_URL_PATH) }}" alt="RS ORANGETECH Logo" style="width:42px; height:42px;">
                @else
                    <span>RS</span>
                @endif
                <div class="erp-brand-text">
                    <strong style="color:var(--ink); font-size:17px;">RS ORANGETECH</strong>
                    <small style="color:var(--muted);">Enterprise ERP &amp; CMS Console</small>
                </div>
            </div>

            <div class="login-heading">
                <p class="crumb" style="margin-bottom:4px;">Secure Access</p>
                <h1 style="font-size:24px; font-weight:800; color:var(--ink); letter-spacing:-0.02em;">Admin Login</h1>
                <p style="font-size:13.5px; color:var(--muted); margin-top:4px;">Sign in with your administrator or employee ERP credentials.</p>
            </div>

            @if ($errors->any())
                <div class="admin-alert">{{ $errors->first() }}</div>
            @endif

            <form class="login-form" method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="name@rsorangetech.com" required autofocus>
                </label>

                <label>
                    Password
                    <input type="password" name="password" placeholder="Enter your password" required>
                </label>

                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
                    <label class="remember-row" style="margin:0;">
                        <input type="checkbox" name="remember" value="1">
                        <span style="font-weight:600; color:var(--muted);">Keep me signed in</span>
                    </label>
                    <a href="{{ route('password.request') }}" style="font-size:12.5px; font-weight:700; color:var(--orange);">Forgot password?</a>
                </div>

                <button class="admin-button" type="submit" style="width:100%; margin-top:4px;">Sign In</button>
            </form>

            <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; font-size:12.5px; color:var(--muted);">
                <a href="{{ route('home') }}" style="font-weight:600; color:var(--muted);">&larr; Return to website</a>
                <span>RS ORANGETECH ERP</span>
            </div>
        </div>
    </main>
</body>
</html>
