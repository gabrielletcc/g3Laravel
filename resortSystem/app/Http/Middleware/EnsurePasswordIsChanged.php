<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Accounts created by an admin, or whose password an admin reset, sign in
 * with a temporary password. Until they choose a new one, every page sends
 * them to the "Choose a new password" screen.
 */
class EnsurePasswordIsChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->must_change_password) {
            if ($request->expectsJson()) {
                abort(403, 'Choose a new password before continuing.');
            }

            return redirect()->route('password.change');
        }

        return $next($request);
    }
}
