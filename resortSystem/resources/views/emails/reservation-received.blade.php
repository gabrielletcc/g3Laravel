{{-- Not used. See emails/reservations/received. --}}
@extends('emails.layout')

@section('preheader', 'We\'ve received your reservation ' . $reservation->reference . '.')
@section('eyebrow', 'Reservation received')
@section('heading', 'Your sanctuary awaits')
@section('intro')
    Thank you, {{ $reservation->first_name }}. We've received your reservation and our team will review it shortly. We'll email you as soon as it's confirmed.
@endsection

@section('content')
    @include('emails.partials.reservation-card', ['reservation' => $reservation, 'chip' => 'Pending', 'showPrice' => true])
@endsection

@section('cta')
    @include('emails.partials.buttons', ['reservation' => $reservation])
@endsection