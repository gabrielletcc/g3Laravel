{{-- Not used yet. --}}
@extends('emails.layout')

@section('preheader', 'Your reservation ' . $reservation->reference . ' was cancelled.')
@section('eyebrow', 'Reservation cancelled')
@section('heading', 'Your reservation was cancelled')
@section('intro')
    Hi {{ $reservation->first_name }}, this confirms that reservation {{ $reservation->reference }} has been cancelled. If this wasn't you, please contact us.
@endsection

@section('content')
    @include('emails.partials.reservation-card', ['reservation' => $reservation, 'chip' => 'Cancelled', 'showPrice' => false])
@endsection

@section('cta')
    @include('emails.partials.buttons', ['reservation' => $reservation, 'ctaUrl' => route('booking.search'), 'ctaLabel' => 'Book again'])
@endsection