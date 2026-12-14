@php
    $guestParts = [$reservation->adults . ' ' . ($reservation->adults === 1 ? 'adult' : 'adults')];
    if ($reservation->children > 0) {
        $guestParts[] = $reservation->children . ' ' . ($reservation->children === 1 ? 'child' : 'children');
    }
    $payment = $paymentMethods[$reservation->payment_method][0] ?? $reservation->payment_method;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Received</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body class="bk-page">
    @include('partials.site-header')

    <section class="bk-confirm-hero">
        <span class="bk-confirm-check" aria-hidden="true">&#10003;</span>
        <h1>Your sanctuary awaits</h1>
        <p>We've received your reservation. A confirmation will be sent to {{ $reservation->email }}.</p>
    </section>

    <main class="bk-confirm">
        <div class="bk-confirm-head">
            <div>
                <p class="bk-eyebrow">Reservation ID</p>
                <p class="bk-confirm-id">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
            <span class="bk-status bk-status-{{ $reservation->status }}">
                {{ $reservation->status === 'pending' ? 'Pending payment' : ucfirst($reservation->status) }}
            </span>
        </div>

        <div class="bk-confirm-villa">
            <div class="bk-confirm-photo bk-photo" style="background-image: url('{{ asset($reservation->image_path) }}');"></div>
            <div class="bk-confirm-villa-info">
                <p class="bk-eyebrow">{{ $reservation->villa_type }}</p>
                <h2 class="bk-villa-name">{{ $reservation->accommodation_name }}</h2>
                <div class="bk-confirm-dates">
                    <div><span class="bk-eyebrow">Check-in</span>{{ $reservation->check_in_date->format('D, M j, Y') }}</div>
                    <div><span class="bk-eyebrow">Check-out</span>{{ $reservation->check_out_date->format('D, M j, Y') }}</div>
                    <div><span class="bk-eyebrow">Guests</span>{{ implode(', ', $guestParts) }} | {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</div>
                </div>
            </div>
        </div>

        <div class="bk-confirm-breakdown">
            <p class="bk-eyebrow">Price breakdown</p>
            <div class="bk-summary-line">
                <span>Villa &middot; &#8369;{{ number_format($reservation->price_per_night) }} x {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                <span>&#8369;{{ number_format($reservation->villa_total) }}</span>
            </div>
            @if ($reservation->package_name)
                <div class="bk-summary-line">
                    <span>{{ $reservation->package_name }} &middot; up to {{ $reservation->max_guests }} guests</span>
                    <span>&#8369;{{ number_format($reservation->package_price) }}</span>
                </div>
            @endif
            @foreach ($experiences as $experience)
                <div class="bk-summary-line">
                    <span>{{ $experience->amenity_name }} &middot; {{ $experience->quantity }} {{ $experience->quantity === 1 ? $experience->unit_label : \Illuminate\Support\Str::plural($experience->unit_label) }}</span>
                    <span>&#8369;{{ number_format($experience->subtotal) }}</span>
                </div>
            @endforeach

            <div class="bk-confirm-total">
                <span class="bk-eyebrow">Total</span>
                <span class="bk-price">&#8369;{{ number_format($reservation->total_price) }}</span>
            </div>
        </div>

        <div class="bk-confirm-foot">
            <div><span class="bk-eyebrow">Booked by</span>{{ $reservation->first_name }} {{ $reservation->last_name }}</div>
            <div><span class="bk-eyebrow">Payment method</span>{{ $payment }}</div>
            <div><span class="bk-eyebrow">Booked on</span>{{ $reservation->created_at->format('M j, Y') }}</div>
        </div>
    </main>

    @include('partials.site-footer')
</body>
</html>
