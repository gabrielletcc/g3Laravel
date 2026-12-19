<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;

class WalkInReservationRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'guest_name' => ['required', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'user_id')->where('role', User::ROLE_CUSTOMER)],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'guest_name.required' => 'Search for a customer or type a new guest’s name.',
            'check_in_date.after_or_equal' => 'Check-in can’t be in the past.',
            'check_out_date.after' => 'Check-out must be after check-in.',
            'accommodation_id.required' => 'Nothing is free for these dates. Try other dates.',
        ];
    }
}
