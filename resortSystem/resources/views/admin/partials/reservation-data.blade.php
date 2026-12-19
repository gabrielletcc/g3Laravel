{{-- data-res: what admin.js knows about a reservation (App\Http\Resources\ReservationResource). --}}
data-row="{{ $reservation->code }}" data-res="{{ \App\Http\Resources\ReservationResource::make($reservation)->toJson() }}"
