<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminUser
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isPortal = $request->is('portal', 'portal/*');
        $loginRoute = $isPortal ? 'login' : 'admin.login';
        $user = Auth::user();

        if (! $user) {
            return redirect()->guest(route($loginRoute));
        }

        $user->loadMissing('erpRole.permissions', 'employee');

        $allowed = $isPortal
            ? ($user->status === 'active' && ($user->canAccessAdmin() || $user->employee !== null))
            : $user->canAccessAdmin();

        if (! $allowed) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route($loginRoute)
                ->withErrors([
                    'email' => $isPortal
                        ? 'Only active employee or authorized ERP accounts can access the employee portal.'
                        : 'Only active administrator or authorized ERP accounts can access the backend.',
                ]);
        }

        return $next($request);
    }
}
