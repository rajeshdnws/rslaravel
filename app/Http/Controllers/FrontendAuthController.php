<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    private function canAccessPortal(User $user): bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        $user->loadMissing('erpRole', 'employee');

        return $user->canAccessAdmin() || $user->employee !== null;
    }
}
