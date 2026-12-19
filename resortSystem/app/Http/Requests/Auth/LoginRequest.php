<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Sign in with a username or an email. Used by both the staff login and the
 * guest sign-in; the staff login passes $staffOnly = true.
 */
class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required' => 'Enter your username or email.',
            'password.required' => 'Enter your password.',
        ];
    }

    /**
     * @throws ValidationException
     */
    public function authenticate(bool $staffOnly = false): User
    {
        $this->ensureIsNotRateLimited();

        $login = trim($this->string('login'));
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$field => $login, 'password' => $this->string('password')->toString()];

        $allowed = $staffOnly ? [fn (User $user) => $user->isStaff()] : [];

        if (! Auth::attemptWhen($credentials, $allowed, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => $staffOnly
                    ? 'That username and password don’t match a staff account. Try again, or ask an admin to reset your password.'
                    : 'Those details don’t match our records.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        return Auth::user();
    }

    /**
     * @throws ValidationException
     */
    private function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => 'Too many sign-in attempts. Try again in '.ceil($seconds / 60).' minute(s).',
        ]);
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('login')).'|'.$this->ip());
    }
}
