{{-- Page after paying on Xendit. Reloads a few times until the webhook marks it paid. --}}
@extends('customer.layouts.app')

@section('title', $isPaid ? 'Payment received' : 'Confirming payment')

@section('content')
    <div class="cl-container" style="max-width: 640px; padding: 6rem 1rem; text-align: center;">
        @if ($isPaid)
            <span class="cl-confirm-check" aria-hidden="true">&#10003;</span>
            <h1 class="cl-hero-title cl-hero-title--soft" style="color: inherit;">Payment received</h1>
            <p>Thank you, {{ $reservation->first_name }}! Your payment of
                <strong>&#8369;{{ number_format($reservation->total_price, 2) }}</strong>
                for <strong>{{ $reservation->accommodation->accommodation_name ?? 'your villa' }}</strong> went through.</p>
            <p>Reservation <strong>{{ $reservation->reference }}</strong> is now waiting for our team's approval.
                We'll email you once it's confirmed.</p>
        @else
            <h1 class="cl-hero-title cl-hero-title--soft" style="color: inherit;">Confirming your payment…</h1>
            <p id="waiting">This only takes a few seconds. Please don't close this page.</p>
            <p id="slow" hidden>This is taking longer than usual. You can check your reservation page in a moment.</p>
        @endif

        <div class="cl-receipt-actions" style="margin-top: 2rem;">
            <a href="{{ route('booking.confirmation', $reservation->reservation_id) }}" class="cl-btn cl-btn--outline">View reservation</a>
            <a href="{{ route('home') }}" class="cl-btn cl-btn--ink">Back to home</a>
        </div>
    </div>

    @unless ($isPaid)
        <script>
            (function () {
                var key = 'payPoll-{{ $reservation->reservation_id }}';
                var tries = +(sessionStorage.getItem(key) || 0);
                if (tries < 8) {
                    sessionStorage.setItem(key, tries + 1);
                    setTimeout(function () { location.reload(); }, 4000);
                } else {
                    document.getElementById('waiting').hidden = true;
                    document.getElementById('slow').hidden = false;
                }
            })();
        </script>
    @endunless
@endsection