<?php

namespace App\Http\Requests\Admin;

// Check in dialog checkboxes.
class CheckInRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'id_checked' => ['nullable', 'boolean'],
            'paid' => ['nullable', 'boolean'],
        ];
    }
}
