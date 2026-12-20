{{-- data-res JSON for admin.js. --}}
data-row="{{ $reservation->code }}" data-res="{{ \App\Http\Resources\ReservationResource::make($reservation)->toJson() }}"
