{{-- Booking done page. --}}
@extends('customer.layouts.app')

@section('title', 'Reservation Received')

@php
    $guestParts = [$reservation->adults . ' ' . ($reservation->adults === 1 ? 'adult' : 'adults')];
    if ($reservation->children > 0) {
        $guestParts[] = $reservation->children . ' ' . ($reservation->children === 1 ? 'child' : 'children');
    }
    $payment = $paymentMethods[$reservation->payment_method][0] ?? $reservation->payment_method;
    $isPaid = $reservation->isPaid();
    $isBankTransfer = $reservation->payment_method === 'bank_transfer';
@endphp

@section('content')
    <section class="cl-hero cl-hero--has-card">
        @include('customer.partials.photo', ['src' => 'hero/confirmation.jpg', 'alt' => '', 'class' => 'cl-hero-media', 'dark' => true, 'eager' => true])
        <div class="cl-hero-content">
            <span class="cl-confirm-check" aria-hidden="true">&#10003;</span>
            <h1 class="cl-hero-title cl-hero-title--soft">Your sanctuary awaits</h1>
            <p class="cl-hero-sub">We've received your reservation. A confirmation will be sent to<span class="cl-hero-email">{{ $reservation->email }}</span></p>
        </div>
    </section>

    <div class="cl-container cl-hero-overlap cl-hero-overlap--narrow">
        <article class="cl-receipt">
            <header class="cl-receipt-head">
                <div>
                    <p class="cl-eyebrow">Reservation ID</p>
                    <p class="cl-receipt-id">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="cl-status cl-status--{{ $reservation->status }}">
                    @if ($isPaid && $reservation->status === 'pending')
                        Paid &middot; awaiting approval
                    @elseif ($reservation->status === 'pending')
                        Pending payment
                    @else
                        {{ ucfirst($reservation->status) }}
                    @endif
                </span>
            </header>

            <div class="cl-receipt-villa">
                @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($reservation->accommodation_name) . '.jpg', 'alt' => $reservation->accommodation_name, 'class' => 'cl-receipt-media'])
                <div class="cl-receipt-villa-info">
                    <p class="cl-eyebrow">{{ $reservation->villa_type }}</p>
                    <h2 class="cl-villa-name">{{ $reservation->accommodation_name }}</h2>
                    <dl class="cl-summary-dates cl-summary-dates--plain">
                        <div><dt>Check-in</dt><dd>{{ $reservation->check_in_date->format('D, M j, Y') }}</dd></div>
                        <div><dt>Check-out</dt><dd>{{ $reservation->check_out_date->format('D, M j, Y') }}</dd></div>
                        <div><dt>Guests</dt><dd>{{ implode(', ', $guestParts) }} &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="cl-receipt-breakdown">
                <p class="cl-eyebrow">Price breakdown</p>
                <div class="cl-summary-line">
                    <span>Villa &middot; &#8369;{{ number_format($reservation->price_per_night) }} &times; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                    <span>&#8369;{{ number_format($reservation->villa_total) }}</span>
                </div>
                @if ($reservation->package_name)
                    <div class="cl-summary-line">
                        <span>{{ $reservation->package_name }} &middot; up to {{ $reservation->max_guests }} guests</span>
                        <span>&#8369;{{ number_format($reservation->package_price) }}</span>
                    </div>
                @endif
                @foreach ($experiences as $experience)
                    <div class="cl-summary-line">
                        <span>{{ $experience->amenity_name }} &middot; {{ $experience->quantity }} {{ $experience->quantity === 1 ? $experience->unit_label : \Illuminate\Support\Str::plural($experience->unit_label) }}</span>
                        <span>&#8369;{{ number_format($experience->subtotal) }}</span>
                    </div>
                @endforeach

                <div class="cl-receipt-total">
                    <span class="cl-eyebrow">Total</span>
                    <span class="cl-price cl-price--lg">&#8369;{{ number_format($reservation->total_price) }}</span>
                </div>
            </div>

            <dl class="cl-receipt-foot">
                <div><dt>Booked by</dt><dd>{{ $reservation->first_name }} {{ $reservation->last_name }}</dd></div>
                <div><dt>Payment method</dt><dd>{{ $payment }}</dd></div>
                <div><dt>Booked on</dt><dd>{{ $reservation->created_at->format('M j, Y') }}</dd></div>
            </dl>

            {{-- Payment status --}}
            <div class="cl-receipt-payment" style="padding: 1rem 1.5rem;">
                @if (session('error'))
                    <p style="color: #b91c1c;">{{ session('error') }}</p>
                @endif

                @if ($isPaid)
                    <p><strong>Payment received &#10003;</strong> Thank you! Our team will review and approve your reservation shortly.</p>
                @elseif ($isBankTransfer)
                    <p>We're holding your reservation until your bank transfer is verified.</p>
                @else
                    <p>We're confirming your payment. This can take a moment. If you haven't paid yet, you can complete it below.</p>
                    <a href="{{ route('payment.start', $reservation->reservation_id) }}" class="cl-btn cl-btn--ink">Pay now</a>
                @endif
            </div>
        </article>

        <div class="cl-receipt-actions">
            <a href="{{ route('home') }}" class="cl-btn cl-btn--outline">Back to home</a>
            @if (auth()->check() && (int) $reservation->user_id === (int) auth()->id())
                <a href="{{ route('account.reservations.index') }}" class="cl-btn cl-btn--outline">My reservations</a>
            @endif
            <a href="{{ route('experiences.index') }}" class="cl-btn cl-btn--ink">Explore experiences</a>
        </div>
    </div>
@endsection