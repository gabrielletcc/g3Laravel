<?php

namespace App\Http\Requests\Admin;

use App\Models\Accommodation;
use Illuminate\Validation\Rule;

// Add/edit accommodation form.
class AccommodationRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $accommodation = $this->route('accommodation');

        return [
            'accommodation_name' => [
                'required', 'string', 'max:100',
                Rule::unique('accommodations', 'accommodation_name')->ignore($accommodation?->getKey(), 'accommodation_id'),
            ],
            'description' => ['required', 'string', 'max:1000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'availability_status' => ['required', Rule::in(array_keys(Accommodation::STATUSES))],

            // Shown on the guest Villas, Home and booking pages.
            'category' => ['required', 'string', 'max:100'],
            'villa_type' => ['required', 'string', 'max:100'],
            'min_guests' => ['required', 'integer', 'min:1', 'lte:capacity'],
            'size_sqm' => ['required', 'integer', 'min:1', 'max:10000'],
            'bed_setup' => ['required', 'string', 'max:100'],
            'overview' => ['required', 'string', 'max:2000'],
            // comma separated, e.g. "Private pool, Ocean view"
            'highlights' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'accommodation_name.unique' => 'An accommodation with this name already exists.',
            'capacity.min' => 'Must be at least 1.',
            'capacity.max' => 'Must be :max or fewer.',
            'price_per_night.min' => 'Must be 0 or more.',
            'min_guests.min' => 'Must be at least 1.',
            'min_guests.lte' => 'Can’t be more than the capacity.',
            'size_sqm.min' => 'Must be at least 1.',
            'size_sqm.max' => 'Must be :max or less.',
        ];
    }
}
