<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AvailabilityRequest;
use App\Http\Requests\Admin\WalkInReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationWorkflow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Reservations list and walk-in bookings. Status changes (approve, decline,
 * check in, check out) live in ReservationStatusController.
 */
class ReservationController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ReservationWorkflow $workflow)
    {
    }

    public function index(): View
    {
        $reservations = Reservation::with(['accommodation', 'user'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'checked_in' THEN 1 WHEN 'approved' THEN 2 ELSE 3 END")
            ->orderBy('check_in_date')
            ->get();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'counts' => $reservations->countBy('status'),
            'customers' => User::customers()->orderBy('name')->get(['user_id', 'name', 'email']),
            'today' => today()->toDateString(),
        ]);
    }

    /** "+ Walk-in reservation": saved as Approved. */
    public function store(WalkInReservationRequest $request): JsonResponse|RedirectResponse
    {
        $reservation = $this->workflow->createWalkIn($request->validated())->load(['accommodation', 'user']);

        return $this->respond($request, "{$reservation->code} saved for {$reservation->guest_name}", [
            'reservation' => (new ReservationResource($reservation))->resolve($request),
            'html' => view('admin.reservations._row', ['reservation' => $reservation])->render(),
        ], 201);
    }

    /** Accommodations free for the walk-in form's dates. */
    public function availability(AvailabilityRequest $request): JsonResponse
    {
        $free = Accommodation::freeBetween($request->validated('check_in_date'), $request->validated('check_out_date'))
            ->orderBy('accommodation_name')
            ->get(['accommodation_id', 'accommodation_name', 'price_per_night', 'capacity']);

        return response()->json([
            'accommodations' => $free->map(fn (Accommodation $accommodation) => [
                'id' => $accommodation->getKey(),
                'name' => $accommodation->accommodation_name,
                'price' => (float) $accommodation->price_per_night,
                'capacity' => $accommodation->capacity,
            ]),
        ]);
    }
}
