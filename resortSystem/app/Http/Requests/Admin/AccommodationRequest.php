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
        ];
    }

    protected function customMessages(): array
    {
        return [
            'accommodation_name.unique' => 'An accommodation with this name already exists.',
            'capacity.min' => 'Must be at least 1.',
            'capacity.max' => 'Must be :max or fewer.',
            'price_per_night.min' => 'Must be 0 or more.',
        ];
    }
}
