{{-- Reservation details + cancel. --}}
@extends('customer.layouts.app')

@section('title', 'Reservation CDL-' . str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT))

@php
    $villa = $reservation->accommodation;
    $nights = $reservation->nights;
    $guestParts = [$reservation->adults . ' ' . ((int) $reservation->adults === 1 ? 'adult' : 'adults')];
    if ($reservation->children > 0) {
        $guestParts[] = $reservation->children . ' ' . ((int) $reservation->children === 1 ? 'child' : 'children');
    }
    $payment = $paymentMethods[$reservation->payment_method][0] ?? ($reservation->payment_method ? ucfirst($reservation->payment_method) : 'Pay at the front desk');
    $villaTotal = $reservation->villa_total ?? $reservation->total_price;
@endphp

@section('content')
    <div class="cl-booking-body">
        <div class="cl-container cl-account-detail">
            <a href="{{ route('account.reservations.index') }}" class="cl-back">&larr; My reservations</a>

            @if (session('status'))
                <p class="cl-notice" role="status">{{ session('status') }}</p>
            @endif
            @include('customer.partials.booking-errors')

            <article class="cl-receipt">
                <header class="cl-receipt-head">
                    <div>
                        <p class="cl-eyebrow">Reservation ID</p>
                        <p class="cl-receipt-id">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    @include('customer.account._status', ['reservation' => $reservation])
                </header>

                @if ($reservation->status === 'declined')
                    <p class="cl-receipt-note">
                        We couldn't confirm this stay{{ $reservation->decline_reason ? ': ' . $reservation->decline_reason : '' }}.
                        @if ($reservation->staff_note) <span class="cl-muted">&ldquo;{{ $reservation->staff_note }}&rdquo;</span> @endif
                    </p>
                @elseif ($reservation->status === 'cancelled')
                    <p class="cl-receipt-note">You cancelled this stay{{ $reservation->cancelled_at ? ' on ' . $reservation->cancelled_at->format('M j, Y') : '' }}.</p>
                @elseif ($reservation->status === 'pending')
                    <p class="cl-receipt-note">We've received your request and will confirm it once payment is verified.</p>
                @endif

                <div class="cl-receipt-villa">
                    @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa?->accommodation_name ?? 'villa') . '.jpg', 'alt' => $villa?->accommodation_name ?? '', 'class' => 'cl-receipt-media'])
                    <div class="cl-receipt-villa-info">
                        <p class="cl-eyebrow">{{ $villa?->villa_type }}</p>
                        <h1 class="cl-villa-name">{{ $villa?->accommodation_name ?? 'Accommodation removed' }}</h1>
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
                        <span>Villa &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                        <span>&#8369;{{ number_format($villaTotal) }}</span>
                    </div>
                    @if ($reservation->package)
                        <div class="cl-summary-line">
                            <span>{{ $reservation->package->package_name }}</span>
                            <span>&#8369;{{ number_format($reservation->package_price) }}</span>
                        </div>
                    @endif
                    @foreach ($reservation->experiences as $experience)
                        @php($unit = $experience->amenity?->unit_label ?? 'guest')
                        <div class="cl-summary-line">
                            <span>{{ $experience->amenity?->amenity_name ?? 'Experience' }} &middot; {{ $experience->quantity }} {{ (int) $experience->quantity === 1 ? $unit : Str::plural($unit) }}</span>
                            <span>&#8369;{{ number_format($experience->subtotal) }}</span>
                        </div>
                    @endforeach

                    <div class="cl-receipt-total">
                        <span class="cl-eyebrow">Total</span>
                        <span class="cl-price cl-price--lg">&#8369;{{ number_format($reservation->total_price) }}</span>
                    </div>
                </div>

                <dl class="cl-receipt-foot">
                    <div><dt>Booked by</dt><dd>{{ $reservation->guest_name }}</dd></div>
                    <div><dt>Payment method</dt><dd>{{ $payment }}</dd></div>
                    <div><dt>Booked on</dt><dd>{{ $reservation->created_at?->format('M j, Y') }}</dd></div>
                </dl>
            </article>

            <div class="cl-receipt-actions">
                <a href="{{ route('account.reservations.index') }}" class="cl-btn cl-btn--outline">Back to my reservations</a>
                @can('cancel', $reservation)
                    <button type="button" class="cl-btn cl-btn--danger" data-open-dialog="cancel-reservation">Cancel reservation</button>
                @endcan
            </div>
        </div>
    </div>

    @can('cancel', $reservation)
        <dialog class="cl-dialog cl-dialog--sm" id="cancel-reservation" aria-labelledby="cancel-reservation-title">
            <form class="cl-dialog-inner" action="{{ route('account.reservations.cancel', $reservation) }}" method="POST">
                @csrf
                @method('PATCH')
                <header class="cl-dialog-head">
                    <div>
                        <p class="cl-eyebrow">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</p>
                        <h2 class="cl-dialog-title" id="cancel-reservation-title">Cancel this stay?</h2>
                    </div>
                    <button type="button" class="cl-dialog-close" data-dialog-close aria-label="Close">&times;</button>
                </header>
                <div class="cl-dialog-body">
                    <p>
                        {{ $villa?->accommodation_name }}, {{ $reservation->dateRange(true) }}.
                        The villa will be released for other guests and this can't be undone.
                    </p>
                    <p>Refunds follow our <a href="#policy-cancellation" data-policy="cancellation">cancellation policy</a>.</p>
                </div>
                <footer class="cl-dialog-foot">
                    <button type="button" class="cl-btn cl-btn--outline" data-dialog-close>Keep my reservation</button>
                    <button type="submit" class="cl-btn cl-btn--danger">Yes, cancel it</button>
                </footer>
            </form>
        </dialog>

        @include('customer.partials.policy-dialogs')
    @endcan
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/policies.js') }}"></script>
    <script src="{{ asset('js/customer/account.js') }}"></script>
@endpush
