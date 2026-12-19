<?php

namespace App\Mail;

/** Sent right after a guest books online: their request is in and pending. */
class ReservationReceived extends ReservationMail
{
    protected function subjectLine(): string
    {
        return "We've received your reservation {$this->reservation->reference}";
    }

    protected function template(): string
    {
        return 'emails.reservations.received';
    }
}
