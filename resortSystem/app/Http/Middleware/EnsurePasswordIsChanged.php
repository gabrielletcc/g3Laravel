<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// 'password.changed' middleware. Sends temp-password users to change it first.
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
