<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Guest registration (/create-account). New accounts are always customers;
 * staff accounts are created by an admin from the Users page.
 */
class RegisterController extends Controller
{
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            ...$request->safe()->only(['name', 'username', 'email']),
            'password' => $request->validated('password'), // hashed by the model cast
            'role' => User::ROLE_CUSTOMER,
        ]);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('status', "Welcome to Casa de Luna, {$user->first_name}. Your account is ready.");
    }
}
