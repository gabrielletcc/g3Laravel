<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

/**
 * "Forgot password?" — emails a reset link (it works for 60 minutes, see
 * config/auth.php). The answer is the same whether or not the account
 * exists, so nobody can test which usernames or emails are registered.
 */
class ForgotPasswordController extends Controller
{
    public const MESSAGE = 'If an account matches, a link is on its way. It works for 60 minutes.';

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(
            ['identity' => ['required', 'string', 'max:100']],
            ['identity.required' => 'Enter your username or email.'],
        );

        $identity = strtolower(trim($request->string('identity')));
        $user = User::where('email', $identity)->orWhere('username', $identity)->first();

        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
        }

        return $request->expectsJson()
            ? response()->json(['message' => self::MESSAGE])
            : back()->with('status', self::MESSAGE);
    }
}
