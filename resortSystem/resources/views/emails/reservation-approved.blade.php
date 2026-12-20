{{-- Not used. See emails/reservations/approved. --}}
@extends('emails.layout')

@section('preheader', 'Your reservation ' . $reservation->reference . ' is confirmed.')
@section('eyebrow', 'Reservation confirmed')
@section('heading', 'See you under the moon')
@section('intro')
    Good news, {{ $reservation->first_name }}. Your stay at {{ $reservation->accommodation->accommodation_name ?? 'Casa de Luna' }} is confirmed.
    @if ($reservation->staff_note)
        <br><br>A note from our team: &ldquo;{{ $reservation->staff_note }}&rdquo;
    @endif
@endsection

@section('content')
    @include('emails.partials.reservation-card', ['reservation' => $reservation, 'chip' => 'Confirmed', 'showPrice' => false])
@endsection

@section('cta')
    @include('emails.partials.buttons', ['reservation' => $reservation])
@endsection