<?php

namespace App\Mail;

use App\Http\Controllers\BookingController;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Shared base for the emails a guest gets about their reservation.
 * Each subclass only names its subject and template.
 */
abstract class ReservationMail extends Mailable
{
    use Queueable, SerializesModels;

    public const SENDER_NAME = 'Casa de Luna';

    public function __construct(public Reservation $reservation)
    {
        $this->reservation->loadMissing(['accommodation', 'package', 'experiences.amenity']);
    }

    abstract protected function subjectLine(): string;

    abstract protected function template(): string;

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), self::SENDER_NAME),
            replyTo: [new Address(config('mail.reply_to.address', 'stay@casadelunaresort.ph'), self::SENDER_NAME)],
            subject: $this->subjectLine(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->template(),
            with: [
                'reference' => $this->reservation->reference,
                'paymentLabel' => BookingController::PAYMENT_METHODS[$this->reservation->payment_method][0]
                    ?? 'Pay at the front desk',
                'accountUrl' => $this->reservation->user_id
                    ? route('account.reservations.show', $this->reservation)
                    : null,
            ],
        );
    }
}
