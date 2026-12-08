<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if ($this->isAdminUser()) {
            return redirect()->route($this->homeRouteName());
        }

        return view('admin.login');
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

        if (! $this->isAdminUser()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Only active administrator accounts can access the backend.']);
        }

        return redirect()->intended(route($this->homeRouteName()));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function isAdminUser(): bool
    {
        $user = Auth::user();
        $user?->loadMissing('erpRole');

        return $user?->canAccessAdmin() ?? false;
    }

    private function homeRouteName(): string
    {
        $user = Auth::user();
        if ($user && $user->role !== 'administrator' && $user->erpRole?->slug === 'employee') {
            return 'employee.dashboard';
        }

        return 'admin.dashboard';
    }
}
