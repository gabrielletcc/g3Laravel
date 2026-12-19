<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * "Reset password" on the Users page: the old password stops working at
 * once, and a temporary one is shown to the admin a single time.
 */
class UserPasswordController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ActivityLogger $logger)
    {
    }

    public function store(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $temporary = User::generateTemporaryPassword();

        $user->forceFill([
            'password' => $temporary,
            'must_change_password' => true,
            'remember_token' => Str::random(60), // signs out "keep me signed in" sessions
        ])->save();

        $this->logger->record("Reset the password of “{$user->username}”");

        return $this->respond($request, "Password reset for {$user->name}", [
            'temporary_password' => $temporary,
            'user' => ['name' => $user->name, 'username' => $user->username],
        ]);
    }
}
