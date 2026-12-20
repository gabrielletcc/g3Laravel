<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Validation\Rule;

// Walk-in form. amenities = [amenity_id => quantity].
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
            // amenity_id => quantity, e.g. amenities[3]=2. Zero means not picked.
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'guest_name.required' => 'Search for a customer or type a new guest’s name.',
            'check_in_date.after_or_equal' => 'Check-in can’t be in the past.',
            'check_out_date.after' => 'Check-out must be after check-in.',
            'accommodation_id.required' => 'Nothing is free for these dates. Try other dates.',
            'amenities.*.integer' => 'Amenity quantities must be whole numbers.',
            'amenities.*.min' => 'Amenity quantities can’t be negative.',
            'amenities.*.max' => 'That’s too many of one amenity (50 at most).',
        ];
    }
}
