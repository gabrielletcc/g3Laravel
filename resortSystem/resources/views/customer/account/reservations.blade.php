{{-- My reservations list. --}}
@extends('customer.layouts.app')

@section('title', 'My Reservations')

@section('content')
    <section class="cl-auth-band cl-account-band">
        <div class="cl-container">
            <p class="cl-eyebrow">Welcome back, {{ auth()->user()->first_name }}</p>
            <h1 class="cl-page-title">My reservations</h1>
            <p class="cl-muted cl-page-lead">Your stays at Casa de Luna. Open one to see its details, or cancel an upcoming stay.</p>
        </div>
    </section>

    <div class="cl-booking-body">
        <div class="cl-container">
            @if (session('status'))
                <p class="cl-notice" role="status">{{ session('status') }}</p>
            @endif

            <section aria-labelledby="upcoming-title">
                <div class="cl-heading-row cl-heading-row--tight">
                    <h2 class="cl-subhead-title" id="upcoming-title">Upcoming</h2>
                    <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--ink cl-btn--sm">Book a new stay</a>
                </div>

                @forelse ($upcoming as $reservation)
                    @include('customer.account._card', ['reservation' => $reservation])
                @empty
                    <div class="cl-empty">
                        <p class="cl-subhead-title">No upcoming stays</p>
                        <p class="cl-muted">When you book while signed in, your reservation will appear here.</p>
                    </div>
                @endforelse
            </section>

            @if ($past->isNotEmpty())
                <section class="cl-account-past" aria-labelledby="past-title">
                    <h2 class="cl-subhead-title" id="past-title">Past &amp; cancelled</h2>
                    @foreach ($past as $reservation)
                        @include('customer.account._card', ['reservation' => $reservation])
                    @endforeach
                </section>
            @endif
        </div>
    </div>
@endsection
