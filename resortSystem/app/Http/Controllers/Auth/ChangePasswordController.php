<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\NewPasswordRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * After signing in with a temporary password, the user must choose their own.
 */
class ChangePasswordController extends Controller
{
    public function __construct(private ActivityLogger $logger)
    {
    }

    public function edit(Request $request): View|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return redirect()->route($request->user()->isStaff() ? 'admin.dashboard' : 'home');
        }

        return view('auth.change-password');
    }

    public function update(NewPasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Choose a password that’s different from the temporary one.',
            ]);
        }

        $user->forceFill([
            'password' => $request->validated('password'),
            'must_change_password' => false,
        ])->save();

        $request->session()->regenerate();
        $this->logger->record('Changed their temporary password');

        return redirect()->route($user->isStaff() ? 'admin.dashboard' : 'home')
            ->with('toast', 'Your new password is saved.');
    }
}
