<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class PackageRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        // Tags arrive as inclusions[]; drop blanks and duplicates.
        $inclusions = collect((array) $this->input('inclusions', []))
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->unique(fn ($item) => mb_strtolower($item))
            ->values()
            ->all();

        $this->merge(['inclusions' => $inclusions]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $package = $this->route('package');

        return [
            'package_name' => [
                'required', 'string', 'max:100',
                Rule::unique('packages', 'package_name')->ignore($package?->getKey(), 'package_id'),
            ],
            'description' => ['required', 'string', 'max:500'],
            'inclusions' => ['required', 'array', 'min:1', 'max:20'],
            'inclusions.*' => ['string', 'max:100', 'not_regex:/[\r\n]/'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'package_name.unique' => 'A package with this name already exists.',
            'inclusions.required' => 'Add at least one inclusion.',
            'inclusions.min' => 'Add at least one inclusion.',
            'inclusions.max' => 'Keep it to :max inclusions or fewer.',
            'inclusions.*.max' => 'Each inclusion must be under :max characters.',
            'price.min' => 'Must be 0 or more.',
        ];
    }

    /** Stored one per line, the way the customer pages read it. */
    public function inclusionsText(): string
    {
        return implode("\n", $this->validated('inclusions'));
    }
}
