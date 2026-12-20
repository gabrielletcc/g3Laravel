<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

// Base for admin forms: short error messages + trims inputs.
// Access is handled by the route middleware.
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

    // trim all inputs
    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? trim($value) : $value,
            $this->all(),
        ));
    }
}
