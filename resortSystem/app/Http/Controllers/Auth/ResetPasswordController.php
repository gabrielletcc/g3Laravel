<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\NewPasswordRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The page a reset link opens (route name "password.reset" is what
 * Laravel's reset email links to). Staff get the admin-styled page,
 * guests the customer-styled one, decided by the email in the link.
 */
class ResetPasswordController extends Controller
{
    public function __construct(private ActivityLogger $logger)
    {
    }

    public function create(Request $request, string $token): View
    {
        $email = (string) $request->string('email');
        $isStaff = $email !== '' && (bool) User::where('email', $email)->first()?->isStaff();

        return view($isStaff ? 'auth.reset-password' : 'customer.auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function store(NewPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'must_change_password' => false,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
                $this->logger->record('Reset their password from an email link', $user);
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'This reset link is invalid or has expired. Ask for a new one.']);
        }

        $user = User::where('email', $request->input('email'))->first();

        return redirect()->route($user?->isStaff() ? 'admin.login' : 'login')
            ->with('status', 'Your password has been changed. You can sign in now.');
    }
}
