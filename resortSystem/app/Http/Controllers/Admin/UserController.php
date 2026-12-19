<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin only. Passwords never leave the server except the one-time
 * temporary password returned when an account is created or reset.
 */
class UserController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ActivityLogger $logger)
    {
    }

    public function index(): View
    {
        $users = User::orderByRaw("CASE role WHEN 'admin' THEN 0 WHEN 'employee' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'counts' => $users->countBy('role'),
        ]);
    }

    public function store(UserRequest $request): JsonResponse|RedirectResponse
    {
        $temporary = User::generateTemporaryPassword();

        $user = User::create([
            ...$request->validated(),
            'password' => $temporary,            // hashed by the model cast
            'must_change_password' => true,      // they choose their own at first sign-in
        ]);

        $this->logger->record("Created {$user->role_label} account “{$user->username}”");

        return $this->respond($request, "{$user->name} created", [
            'html' => $this->row($request, $user),
            'temporary_password' => $temporary,
            'user' => ['name' => $user->name, 'username' => $user->username],
        ], 201);
    }

    public function update(UserRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $user->update($request->validated());
        $this->logger->record("Updated account “{$user->username}”".($user->wasChanged('role') ? " · role set to {$user->role_label}" : ''));

        return $this->respond($request, "{$user->name} saved", ['html' => $this->row($request, $user)]);
    }

    private function row(Request $request, User $user): string
    {
        return view('admin.users._row', ['user' => $user, 'me' => $request->user()])->render();
    }
}
