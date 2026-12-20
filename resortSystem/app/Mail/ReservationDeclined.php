<?php

namespace App\Mail;

// Sent when staff decline a booking.
class ReservationDeclined extends ReservationMail
{
    protected function subjectLine(): string
    {
        return "About your reservation {$this->reservation->reference}";
    }

    protected function template(): string
    {
        return 'emails.reservations.declined';
    }
}
