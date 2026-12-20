<?php

namespace App\Mail;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Payment receipt, sent from the Xendit webhook.
class PaymentReceived extends Mailable
{
    public function __construct(public Reservation $reservation, public Payment $payment)
    {
        $this->reservation->loadMissing(['accommodation', 'package', 'experiences.amenity']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment received · ' . $this->reservation->reference,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-received');
    }
}