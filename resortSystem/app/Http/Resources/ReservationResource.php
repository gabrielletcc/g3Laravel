<?php

namespace App\Http\Resources;

use App\Exceptions\ReservationConflictException;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Reservation JSON for admin.js (data-res on each row).
// If you add a field, update admin.js too.
class ReservationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $accommodation = $this->accommodation;
        $conflict = $this->status === Reservation::STATUS_PENDING ? $this->conflictingReservation() : null;

        return [
            'id' => $this->getKey(),
            'code' => $this->code,
            'guest' => $this->guest_name,
            'email' => $this->guest_email ?? '—',
            'mobile' => $this->mobile_number,
            'party' => $this->party_summary,
            'package' => $this->package?->package_name,
            'payment' => $this->payment_label,
            'requests' => $this->special_requests,
            'accommodation' => $accommodation?->accommodation_name ?? 'Deleted accommodation',
            'capacity' => $accommodation?->capacity,
            'price_per_night' => (float) ($accommodation?->price_per_night ?? 0),
            'check_in' => $this->check_in_date->toDateString(),
            'check_out' => $this->check_out_date->toDateString(),
            'nights' => $this->nights,
            'total' => (float) $this->total_price,
            'paid' => $this->isPaid(),
            'amenities' => $this->experiences->map(fn ($experience) => [
                'name' => $experience->amenity?->amenity_name ?? 'Deleted amenity',
                'quantity' => $experience->quantity,
                'subtotal' => (float) $experience->subtotal,
            ])->values()->all(),
            'status' => $this->status,
            'status_label' => $this->status_label,
            'conflict' => $conflict ? ReservationConflictException::describe($this->resource, $conflict) : null,
            'history' => $this->history(),
            'urls' => [
                'approve' => route('admin.reservations.approve', $this->resource),
                'undo' => route('admin.reservations.undo-approval', $this->resource),
                'decline' => route('admin.reservations.decline', $this->resource),
                'checkin' => route('admin.reservations.check-in', $this->resource),
                'checkout' => route('admin.reservations.check-out', $this->resource),
            ],
        ];
    }
}
