@extends('site.layout', [
    'title' => 'Reset Password | RS Orange Tech',
    'description' => 'Set a new password for your RS Orange Tech Employee Portal account.',
    'robots' => 'noindex, nofollow',
])

@section('content')
<section class="site-auth-section">
    <div class="site-auth-grid">
        <div class="site-auth-info">
            <span class="site-auth-eyebrow">Password Reset</span>
            <h1>Choose a strong new password</h1>
            <p>Enter your new password below (minimum 8 characters) to regain access to your RS Orange Tech Employee Portal.</p>
            <ul class="site-auth-features">
                <li>Use at least 8 characters with letters and numbers</li>
                <li>Your old reset token is invalidated after completion</li>
                <li>Sign back in directly to access <strong>/portal</strong></li>
            </ul>
        </div>

        <div class="site-auth-card">
            <div class="site-auth-card-head">
                @if (file_exists(public_path('rslogo.png')))
                    <img src="{{ asset('rslogo.png') }}" alt="RS Orange Tech" style="height: 36px; width: auto; margin-bottom: 12px;">
                @endif
                <h2>Set New Password</h2>
                <p>Complete your password reset below.</p>
            </div>

            @if ($errors->any())
                <div class="site-auth-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="site-auth-form" method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <label>
                    Work Email
                    <input type="email" name="email" value="{{ old('email', $email) }}" placeholder="you@rsorangetech.com" required autofocus>
                </label>

                <label>
                    New Password
                    <input type="password" name="password" placeholder="Minimum 8 characters" minlength="8" required>
                </label>

                <label>
                    Confirm New Password
                    <input type="password" name="password_confirmation" placeholder="Re-enter new password" minlength="8" required>
                </label>

                <button type="submit" class="site-auth-submit">Reset Password</button>
            </form>

            <div class="site-auth-footer">
                <a href="{{ route('login') }}">&larr; Back to Employee Login</a>
                <span>Need help? <a href="{{ route('contact') }}">Contact HR</a></span>
            </div>
        </div>
    </div>
</section>
@endsection
