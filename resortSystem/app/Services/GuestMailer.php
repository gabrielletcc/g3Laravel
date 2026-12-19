<?php

namespace App\Services;

use App\Mail\ReservationApproved;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationMail;
use App\Mail\ReservationReceived;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the guest about their reservation. A mail server that is down must
 * never undo a booking or an approval, so failures are reported to the log
 * and the request carries on.
 */
class GuestMailer
{
    public function received(Reservation $reservation): bool
    {
        return $this->send($reservation, new ReservationReceived($reservation));
    }

    public function approved(Reservation $reservation): bool
    {
        return $this->send($reservation, new ReservationApproved($reservation));
    }

    public function declined(Reservation $reservation): bool
    {
        return $this->send($reservation, new ReservationDeclined($reservation));
    }

    private function send(Reservation $reservation, ReservationMail $mail): bool
    {
        $email = $reservation->guest_email;
        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email, $reservation->guest_name)->send($mail);

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
