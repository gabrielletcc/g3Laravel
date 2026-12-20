<?php

namespace App\Services;

use App\Mail\ReservationApproved;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationMail;
use App\Mail\ReservationReceived;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;
use Throwable;

// Sends reservation emails. Mail errors are logged, never thrown.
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
