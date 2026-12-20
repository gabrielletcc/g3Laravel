{{-- Booking received email. --}}
@extends('emails.layout')

@section('title', 'We’ve received your reservation')
@section('eyebrow', 'Reservation request')
@section('preheader', "Your request {$reference} is in. We'll confirm it once payment is verified.")

@section('content')
    <p style="margin:0 0 14px;">Dear {{ $reservation->first_name ?: $reservation->guest_name }},</p>
    <p style="margin:0 0 14px;">
        Thank you for choosing Casa de Luna. Your reservation request is in and is
        <strong style="color:#6F482C; font-weight:500;">awaiting confirmation</strong>.
        We'll email you again as soon as our team confirms it.
    </p>

    @include('emails.reservations._stay')

    <p style="margin:0 0 14px;">
        <strong style="font-weight:500; color:#1B1917;">Payment:</strong> {{ $paymentLabel }}.
        Your villa is held for you once payment is verified.
    </p>
    @if ($reservation->special_requests)
        <p style="margin:0 0 14px;"><strong style="font-weight:500; color:#1B1917;">Your requests:</strong> {{ $reservation->special_requests }}</p>
    @endif

    @if ($accountUrl)
        @include('emails.reservations._button', ['url' => $accountUrl, 'label' => 'View my reservation'])
    @endif

    <p style="margin:24px 0 0;">Warm regards,<br>The Casa de Luna team</p>
@endsection
