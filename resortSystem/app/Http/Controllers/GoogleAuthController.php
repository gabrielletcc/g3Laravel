<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

// Google sign in (Socialite). Customers only, links or creates the account.
class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Google sign in failed. Please try again.']);
        }

        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $google->getEmail())->first();

        if ($user && $user->isStaff()) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Staff accounts must sign in with their username and password.']);
        }

        if ($user) {
            if (! $user->google_id) {
                $user->update(['google_id' => $google->getId()]);
            }
        } else {
            $user = User::create([
                'name' => $google->getName(),
                'email' => $google->getEmail(),
                'username' => $this->makeUsername($google->getEmail()),
                'google_id' => $google->getId(),
                'role' => User::ROLE_CUSTOMER,
                'password' => null,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);

        return redirect()->intended('/');
    }

    // username from the email, adds a number if taken
    private function makeUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '');
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        return $username;
    }
}