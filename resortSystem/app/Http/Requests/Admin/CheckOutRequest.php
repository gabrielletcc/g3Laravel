<?php

namespace App\Http\Requests\Admin;

use App\Models\Accommodation;
use Illuminate\Validation\Rule;

// Check out dialog. 'after' = villa status after checkout.
class CheckOutRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'after' => ['required', Rule::in([Accommodation::STATUS_AVAILABLE, Accommodation::STATUS_MAINTENANCE])],
        ];
    }
}
