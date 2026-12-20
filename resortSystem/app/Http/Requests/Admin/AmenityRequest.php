<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

// Add/edit amenity form.
class AmenityRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $amenity = $this->route('amenity');

        return [
            'amenity_name' => [
                'required', 'string', 'max:100',
                Rule::unique('amenities', 'amenity_name')->ignore($amenity?->getKey(), 'amenity_id'),
            ],
            'description' => ['required', 'string', 'max:500'],
            'price_per_use' => ['required', 'numeric', 'min:0', 'max:9999999'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'amenity_name.unique' => 'An amenity with this name already exists.',
            'price_per_use.min' => 'Must be 0 or more.',
        ];
    }
}
