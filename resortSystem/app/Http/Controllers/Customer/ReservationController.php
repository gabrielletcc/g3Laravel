<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * "My reservations" on the customer site: the signed-in guest's own
 * bookings, one booking's receipt, and cancelling an upcoming stay.
 */
class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = $request->user()
            ->reservations()
            ->with(['accommodation', 'package'])
            ->orderByDesc('check_in_date')
            ->get();

        [$upcoming, $past] = $reservations->partition(fn (Reservation $r) => $r->isUpcoming());

        return view('customer.account.reservations', [
            'upcoming' => $upcoming->sortBy('check_in_date')->values(),
            'past' => $past->values(),
        ]);
    }

    public function show(Reservation $reservation): View
    {
        Gate::authorize('view', $reservation);

        $reservation->load(['accommodation', 'package', 'experiences.amenity']);

        return view('customer.account.reservation', [
            'reservation' => $reservation,
            'paymentMethods' => BookingController::PAYMENT_METHODS,
        ]);
    }

    public function cancel(Reservation $reservation, ReservationWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('cancel', $reservation);

        $workflow->cancelByGuest($reservation);

        return redirect()
            ->route('account.reservations.show', $reservation)
            ->with('status', 'Your reservation has been cancelled.');
    }
}
