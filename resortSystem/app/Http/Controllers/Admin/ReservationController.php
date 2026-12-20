<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AvailabilityRequest;
use App\Http\Requests\Admin\WalkInReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationWorkflow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Admin > Reservations list and walk-in bookings.
// Status buttons are in ReservationStatusController.
class ReservationController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ReservationWorkflow $workflow)
    {
    }

    public function index(): View
    {
        $reservations = Reservation::with(['accommodation', 'user', 'package', 'experiences.amenity'])
            ->withPaidFlag()
            // pending, checked in, approved, then the rest
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'checked_in' THEN 1 WHEN 'approved' THEN 2 ELSE 3 END")
            ->orderBy('check_in_date')
            ->get();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'counts' => $reservations->countBy('status'),
            // last phone number they booked with, to prefill the walk-in form like the online booking does
            'customers' => User::customers()
                ->addSelect(['last_mobile' => Reservation::select('mobile_number')
                    ->whereColumn('reservations.user_id', 'users.user_id')
                    ->whereNotNull('mobile_number')
                    ->latest()
                    ->limit(1)])
                ->orderBy('name')
                ->get(['user_id', 'name', 'email']),
            'amenities' => Amenity::orderBy('amenity_name')->get(['amenity_id', 'amenity_name', 'price_per_use', 'unit_label']),
            'packages' => Package::orderBy('package_id')->get(['package_id', 'package_name', 'price']),
            'paymentMethods' => WalkInReservationRequest::paymentMethods(),
            'today' => today()->toDateString(),
        ]);
    }

    // Walk-in booking, saved as approved
    public function store(WalkInReservationRequest $request): JsonResponse|RedirectResponse
    {
        $reservation = $this->workflow->createWalkIn($request->validated())->load(['accommodation', 'user', 'package', 'experiences.amenity']);

        return $this->respond($request, "{$reservation->code} saved for {$reservation->guest_name}", [
            'reservation' => (new ReservationResource($reservation))->resolve($request),
            'html' => view('admin.reservations._row', ['reservation' => $reservation])->render(),
        ], 201);
    }

    // Free villas for the walk-in form's dates that fit the group,
    // best fit first (same order as "Recommended" on the online booking).
    public function availability(AvailabilityRequest $request): JsonResponse
    {
        $guests = (int) $request->validated('guests', 1);

        $free = Accommodation::freeBetween($request->validated('check_in_date'), $request->validated('check_out_date'))
            ->where('capacity', '>=', $guests)
            ->orderByRaw('CASE WHEN min_guests <= ? THEN 0 ELSE 1 END', [$guests])
            ->orderBy('capacity')
            ->orderBy('price_per_night')
            ->orderBy('accommodation_id')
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
