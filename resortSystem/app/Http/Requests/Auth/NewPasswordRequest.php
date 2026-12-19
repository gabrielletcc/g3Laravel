<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Choosing a new password: after a temporary password, or from a reset link
 * (which also sends token + email).
 */
class NewPasswordRequest extends FormRequest
{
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
            'token' => [$this->routeIs('password.store') ? 'required' : 'prohibited', 'string'],
            'email' => [$this->routeIs('password.store') ? 'required' : 'prohibited', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'password.confirmed' => 'Passwords don’t match.',
        ];
    }
}
