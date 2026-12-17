@extends('site.layout', [
    'title' => 'Employee Login | RS Orange Tech',
    'description' => 'Sign in to the RS Orange Tech Employee Self-Service Portal for attendance, leave management, salary slips, and project tasks.',
    'robots' => 'noindex, nofollow',
])

@section('content')
<section class="site-auth-section">
    <div class="site-auth-grid">
        <div class="site-auth-info">
            <span class="site-auth-eyebrow">Employee Self-Service Portal</span>
            <h1>Welcome back to RS Orange Tech</h1>
            <p>Sign in with your employee work email and password to access your self-service ERP workspace at <strong>/portal</strong>.</p>
            <ul class="site-auth-features">
                <li>Daily check-in / check-out &amp; attendance log</li>
                <li>Leave applications &amp; balance tracking</li>
                <li>Monthly PDF salary slips &amp; company announcements</li>
                <li>Assigned projects, milestones &amp; team tasks</li>
            </ul>
        </div>

        <div class="site-auth-card">
            <div class="site-auth-card-head">
                @if (file_exists(public_path('rslogo.png')))
                    <img src="{{ asset('rslogo.png') }}" alt="RS Orange Tech" style="height: 36px; width: auto; margin-bottom: 12px;">
                @endif
                <h2>Employee Login</h2>
                <p>Enter your credentials to continue to the employee portal.</p>
            </div>

            @if (session('status'))
                <div class="site-auth-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="site-auth-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="site-auth-form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>
                    Work Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@rsorangetech.com" required autofocus>
                </label>

                <label>
                    Password
                    <input type="password" name="password" placeholder="Enter your password" required>
                </label>

                <div class="site-auth-row">
                    <label class="site-auth-remember">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep me signed in</span>
                    </label>
                    <a class="site-auth-link" href="{{ route('password.request') }}">Forgot Password?</a>
                </div>

                <button type="submit" class="site-auth-submit">Sign In to Employee Portal</button>
            </form>

            <div class="site-auth-footer">
                <span>Administrator? <a href="{{ route('admin.login') }}">Admin Console Login</a></span>
                <span>Need credentials? <a href="{{ route('contact') }}">Contact HR</a></span>
            </div>
        </div>
    </div>
</section>
@endsection
