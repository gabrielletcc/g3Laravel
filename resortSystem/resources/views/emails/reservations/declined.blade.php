{{-- Booking declined email. --}}
@extends('emails.layout')

@section('title', 'About your reservation')
@section('eyebrow', 'Reservation update')
@section('preheader', "We're sorry, we couldn't confirm {$reference}.")

@section('content')
    <p style="margin:0 0 14px;">Dear {{ $reservation->first_name ?: $reservation->guest_name }},</p>
    <p style="margin:0 0 14px;">
        Thank you for your interest in Casa de Luna. We're sorry, but we weren't able to confirm
        your reservation {{ $reference }}.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
        <tr>
            <td style="padding:14px 18px; background:#f8ece6; border-left:3px solid #a4482f; font-size:14px; color:#7a2e1d;">
                <span style="font-size:10px; letter-spacing:1.5px; text-transform:uppercase;">Reason</span><br>
                {{ $reservation->decline_reason }}
                @if ($reservation->staff_note)
                    <br><br><span style="color:#3a3532;">{{ $reservation->staff_note }}</span>
                @endif
            </td>
        </tr>
    </table>

    @include('emails.reservations._stay')

    <p style="margin:0 0 14px;">
        If you've already paid, our team will contact you about your refund. We'd love to host you
        another time, and you're welcome to choose new dates.
    </p>

    @include('emails.reservations._button', ['url' => route('booking.search'), 'label' => 'Choose new dates'])

    <p style="margin:24px 0 0;">Warm regards,<br>The Casa de Luna team</p>
@endsection
