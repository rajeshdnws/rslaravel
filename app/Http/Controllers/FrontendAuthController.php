<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FrontendAuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user && $this->canAccessPortal($user)) {
            return redirect()->route('employee.dashboard');
        }

        return view('site.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (! $user || ! $this->canAccessPortal($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Only active employee or authorized ERP accounts can sign in here.'])
                ->onlyInput('email');
        }

        return redirect()->intended(route('employee.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function forgotPassword(): View
    {
        return view('site.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $activeUser = User::where('email', $validated['email'])
            ->where('status', 'active')
            ->first();

        if ($activeUser) {
            Password::broker()->sendResetLink(['email' => $validated['email']]);
            AuditLogger::log('password_reset_requested', $activeUser, "Password reset link requested for {$activeUser->email}");
        }

        return back()->with('status', 'If an active account matches that email, a password reset link has been sent.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('site.reset-password', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $targetUser = User::where('email', $validated['email'])->first();
        if ($targetUser && $targetUser->status !== 'active') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account is inactive and cannot reset its password.']);
        }

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));

                AuditLogger::log('password_reset_completed', $user, "Password reset completed for {$user->email}");
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Your password has been reset. You can now sign in with your new password.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

    private function canAccessPortal(User $user): bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        $user->loadMissing('erpRole', 'employee');

        return $user->canAccessAdmin() || $user->employee !== null;
    }
}
