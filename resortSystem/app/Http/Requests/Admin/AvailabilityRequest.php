<?php

namespace App\Http\Requests\Admin;

// Dates for the walk-in availability check.
class AvailabilityRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
        ];
    }
}
