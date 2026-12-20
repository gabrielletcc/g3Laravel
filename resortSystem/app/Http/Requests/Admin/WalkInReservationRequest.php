<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\BookingController;
use App\Models\User;
use Illuminate\Validation\Rule;

// Walk-in form. Asks for the same things as the online booking
// (guests, villa, package, amenities, guest details, payment).
// amenities = [amenity_id => quantity].
class WalkInReservationRequest extends AdminFormRequest
{
    /**
     * Payment methods at the front desk: cash plus the online ones.
     *
     * @return array<string, string> key => label
     */
    public static function paymentMethods(): array
    {
        return ['cash' => 'Cash'] + array_map(fn (array $method) => $method[0], BookingController::PAYMENT_METHODS);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'user_id')->where('role', User::ROLE_CUSTOMER)],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'mobile_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'rooms' => ['required', 'integer', 'min:1', 'max:10'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['required', 'integer', 'min:0', 'max:10'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
            'package_id' => ['nullable', 'integer', 'exists:packages,package_id'],
            // amenity_id => quantity, e.g. amenities[3]=2. Zero means not picked.
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(self::paymentMethods()))],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'first_name.required' => 'Enter the guest’s first name.',
            'last_name.required' => 'Enter the guest’s last name.',
            'mobile_number.required' => 'Enter a mobile number so the front desk can reach the guest.',
            'mobile_number.regex' => 'Use digits only, e.g. +63 917 123 4567.',
            'check_in_date.after_or_equal' => 'Check-in can’t be in the past.',
            'check_out_date.after' => 'Check-out must be after check-in.',
            'adults.min' => 'At least one adult must be on the booking.',
            'accommodation_id.required' => 'No villa fits this group for these dates. Try other dates or fewer guests.',
            'payment_method.required' => 'Choose how the guest is paying.',
            'amenities.*.integer' => 'Amenity quantities must be whole numbers.',
            'amenities.*.min' => 'Amenity quantities can’t be negative.',
            'amenities.*.max' => 'That’s too many of one amenity (50 at most).',
        ];
    }
}
