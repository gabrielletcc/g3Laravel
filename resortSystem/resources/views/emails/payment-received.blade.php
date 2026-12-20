{{-- Payment receipt email. --}}
@extends('emails.reservations.layout')

@section('preheader', 'We\'ve received your payment for ' . $reservation->reference . '.')
@section('eyebrow', 'Payment received')
@section('heading', 'Thank you, ' . $reservation->first_name)
@section('intro')
    We've received your payment of &#8369;{{ number_format($payment->amount, 2) }}. Our team will review your reservation and email you once it's confirmed.
@endsection

@section('content')
    @include('emails.partials.reservation-card', [
        'reservation' => $reservation, 'chip' => 'Paid', 'showPrice' => true,
        'totalLabel' => 'Total paid', 'totalAmount' => $payment->amount,
    ])
@endsection

@section('cta')
    @include('emails.partials.buttons', ['reservation' => $reservation])
@endsection