@extends('site.layout', [
    'title' => 'Forgot Password | RS Orange Tech',
    'description' => 'Request a password reset link for your RS Orange Tech Employee Portal account.',
    'robots' => 'noindex, nofollow',
])

@section('content')
<section class="site-auth-section">
    <div class="site-auth-grid">
        <div class="site-auth-info">
            <span class="site-auth-eyebrow">Account Recovery</span>
            <h1>Reset your portal password</h1>
            <p>Enter your registered work email address and we will send you a secure, time-limited password reset link.</p>
            <ul class="site-auth-features">
                <li>Reset link expires automatically after 60 minutes</li>
                <li>Works for active Employee Portal and ERP accounts</li>
                <li>Need help updating your email? Contact HR</li>
            </ul>
        </div>

        <div class="site-auth-card">
            <div class="site-auth-card-head">
                @if (file_exists(public_path('rslogo.png')))
                    <img src="{{ asset('rslogo.png') }}" alt="RS Orange Tech" style="height: 36px; width: auto; margin-bottom: 12px;">
                @endif
                <h2>Forgot Password</h2>
                <p>Enter your work email to receive a reset link.</p>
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

            <form class="site-auth-form" method="POST" action="{{ route('password.email') }}">
                @csrf
                <label>
                    Work Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@rsorangetech.com" required autofocus>
                </label>

                <button type="submit" class="site-auth-submit">Send Password Reset Link</button>
            </form>

            <div class="site-auth-footer">
                <a href="{{ route('login') }}">&larr; Back to Employee Login</a>
                <span>Admin user? <a href="{{ route('admin.login') }}">Admin Login</a></span>
            </div>
        </div>
    </div>
</section>
@endsection
