<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for admin-side forms. Access is checked by the route's `role`
 * middleware; this class gives every form the same short messages the
 * design uses under each field ("Required.", "Must be at least 1.").
 */
abstract class AdminFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Required.',
            'numeric' => 'Enter a number.',
            'integer' => 'Enter a whole number.',
            'max.string' => 'Keep this under :max characters.',
            'email' => 'Enter a valid email.',
            'date' => 'Enter a valid date.',
        ] + $this->customMessages();
    }

    /**
     * @return array<string, string>
     */
    protected function customMessages(): array
    {
        return [];
    }

    /** Trim every string input before validating. */
    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? trim($value) : $value,
            $this->all(),
        ));
    }
}
