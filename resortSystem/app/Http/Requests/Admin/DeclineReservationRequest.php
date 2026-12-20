<?php

namespace App\Http\Requests\Admin;

use App\Models\Reservation;
use Illuminate\Validation\Rule;

// Decline dialog. Reason required, message optional.
class DeclineReservationRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::in(Reservation::DECLINE_REASONS)],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'reason.required' => 'Choose a reason so the guest knows why.',
            'reason.in' => 'Choose one of the listed reasons.',
        ];
    }
}
