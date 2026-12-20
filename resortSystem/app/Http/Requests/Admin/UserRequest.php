<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;

// Add/edit user form. Username and email are lowercased.
class UserRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'username' => strtolower((string) $this->input('username')),
            'email' => strtolower((string) $this->input('email')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user?->getKey(), 'user_id'),
            ],
            'email' => [
                'required', 'string', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($user?->getKey(), 'user_id'),
            ],
            // can't change your own role (so there's always an admin)
            'role' => $this->isEditingSelf()
                ? ['prohibited']
                : ['required', Rule::in(array_keys(User::ROLES))],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'username.unique' => 'This username is taken.',
            'username.regex' => 'Use only letters, numbers, dots, dashes and underscores.',
            'email.unique' => 'This email is already used by another account.',
            'role.prohibited' => 'You can’t change your own role.',
            'role.required' => 'Pick a role.',
        ];
    }

    public function isEditingSelf(): bool
    {
        $user = $this->route('user');

        return $user && $user->is($this->user());
    }
}
