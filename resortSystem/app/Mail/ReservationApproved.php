<?php

namespace App\Mail;

/** Sent when staff approve a pending reservation. */
class ReservationApproved extends ReservationMail
{
    protected function subjectLine(): string
    {
        return "Your stay is confirmed · {$this->reservation->reference}";
    }

    protected function template(): string
    {
        return 'emails.reservations.approved';
    }
}
