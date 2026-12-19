<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Customer-side rules: a guest only ever sees and cancels their own
 * reservations. Someone else's reservation answers 404, so its ID
 * can't be used to tell whether it exists.
 */
class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): Response
    {
        return $this->owns($user, $reservation)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function cancel(User $user, Reservation $reservation): Response
    {
        if (! $this->owns($user, $reservation)) {
            return Response::denyAsNotFound();
        }

        return $reservation->canBeCancelledByGuest()
            ? Response::allow()
            : Response::deny('This reservation can no longer be cancelled online. Please contact the front desk.');
    }

    private function owns(User $user, Reservation $reservation): bool
    {
        return $reservation->user_id !== null
            && (int) $reservation->user_id === (int) $user->getKey();
    }
}
