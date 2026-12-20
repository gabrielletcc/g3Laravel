<?php

namespace App\Http\Requests\Admin;

// Approve dialog. Note is optional.
class ApproveReservationRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
