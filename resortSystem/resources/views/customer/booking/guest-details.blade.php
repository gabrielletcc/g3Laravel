{{-- Booking step 4: guest details and payment. --}}
@extends('customer.layouts.app')

@section('title', 'Guest Details & Payment')

@php
    $villa = $summary['villa'];
    $guests = $summary['guests'];
    $selectedPayment = old('payment_method', 'card');
@endphp

@section('content')
    @include('customer.partials.booking-steps', ['step' => 4])

    <div class="cl-booking-body">
        <form class="cl-container cl-checkout" action="{{ route('booking.confirm') }}" method="POST"
              data-confirm="Place this reservation?"
              data-confirm-text="{{ $villa->accommodation_name }}, {{ \Carbon\Carbon::parse($booking['check_in_date'])->format('M j') }} to {{ \Carbon\Carbon::parse($booking['check_out_date'])->format('M j, Y') }}. Total ₱{{ number_format($summary['total']) }}."
              data-confirm-ok="Place reservation" data-confirm-cancel="Review details">
            @csrf
            <div class="cl-checkout-main">
                <a href="{{ route('booking.experiences') }}" class="cl-back">&larr; Back to experiences</a>
                <h1 class="cl-page-title">Almost there</h1>
                <p class="cl-muted cl-page-lead">Tell us who's staying and choose how you would like to pay.</p>

                @include('customer.partials.booking-errors')

                @if ($guest)
                    <div class="cl-signin-strip">
                        <span>Booking as <strong>{{ $guest->name }}</strong>. This stay will appear in My reservations.</span>
                        <a href="{{ route('account.reservations.index') }}" class="cl-link">My reservations</a>
                    </div>
                @else
                    <div class="cl-signin-strip">
                        <span>Already have an account? Sign in to fill in your details.</span>
                        <a href="{{ route('booking.sign-in') }}" class="cl-btn cl-btn--outline cl-btn--sm">Sign in</a>
                    </div>
                @endif

                <section class="cl-panel">
                    <h2 class="cl-subhead-title">Guest details</h2>
                    <div class="cl-form-grid">
                        <div class="cl-field">
                            <label for="first_name" class="cl-label">First name</label>
                            <input class="cl-input" type="text" id="first_name" name="first_name" value="{{ old('first_name', $prefill['first_name'] ?? '') }}" maxlength="50" autocomplete="given-name" required>
                        </div>
                        <div class="cl-field">
                            <label for="last_name" class="cl-label">Last name</label>
                            <input class="cl-input" type="text" id="last_name" name="last_name" value="{{ old('last_name', $prefill['last_name'] ?? '') }}" maxlength="50" autocomplete="family-name" required>
                        </div>
                        <div class="cl-field">
                            <label for="email" class="cl-label">Email address</label>
                            <input class="cl-input" type="email" id="email" name="email" value="{{ old('email', $prefill['email'] ?? '') }}" maxlength="100" autocomplete="email" required>
                        </div>
                        <div class="cl-field">
                            <label for="mobile_number" class="cl-label">Mobile number</label>
                            <input class="cl-input" type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', $prefill['mobile_number'] ?? '+63') }}" maxlength="20" autocomplete="tel" required>
                        </div>
                        <div class="cl-field cl-field--wide">
                            <label for="special_requests" class="cl-label">Special requests <span class="cl-optional">(optional)</span></label>
                            <textarea class="cl-input" id="special_requests" name="special_requests" rows="4" maxlength="500"
                                      placeholder="Arrival time, celebrations, dietary needs&hellip;">{{ old('special_requests') }}</textarea>
                        </div>
                    </div>
                    @unless ($guest)
                        <label class="cl-check">
                            <input type="checkbox" name="create_account" value="1" {{ old('create_account') ? 'checked' : '' }}>
                            <span>Create an account with these details for faster booking next time.</span>
                        </label>
                    @endunless
                </section>

                <section class="cl-panel">
                    <h2 class="cl-subhead-title">Payment method</h2>
                    <div class="cl-payments" role="radiogroup" aria-label="Payment method">
                        @foreach ($paymentMethods as $value => [$label, $hint])
                            <label class="cl-payment">
                                <input type="radio" name="payment_method" value="{{ $value }}" {{ $selectedPayment === $value ? 'checked' : '' }}>
                                <span class="cl-payment-dot" aria-hidden="true"></span>
                                <span>
                                    <span class="cl-payment-label">{{ $label }}</span>
                                    <span class="cl-payment-hint">{{ $hint }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="cl-note">You'll be taken to a secure page to finish paying after you confirm.</p>
                </section>

                <label class="cl-check cl-terms">
                    <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                    <span>I agree to Casa de Luna's <a href="#policy-booking-terms" data-policy="booking-terms">booking terms</a> and <a href="#policy-cancellation" data-policy="cancellation">cancellation policy</a>.</span>
                </label>
            </div>

            <aside class="cl-summary cl-summary--light" aria-label="Your reservation">
                <div class="cl-summary-pad">
                    <p class="cl-eyebrow">Your reservation</p>
                    <div class="cl-summary-villa">
                        @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa->accommodation_name) . '.jpg', 'alt' => '', 'class' => 'cl-summary-thumb'])
                        <div>
                            <p class="cl-summary-villa-name">{{ $villa->accommodation_name }}</p>
                            <p class="cl-eyebrow">{{ $villa->villa_type }}</p>
                        </div>
                    </div>
                </div>

                <dl class="cl-summary-dates">
                    <div><dt>Check-in</dt><dd>{{ \Carbon\Carbon::parse($booking['check_in_date'])->format('D, M j') }}</dd></div>
                    <div><dt>Check-out</dt><dd>{{ \Carbon\Carbon::parse($booking['check_out_date'])->format('D, M j') }}</dd></div>
                    <div><dt>Guests</dt><dd>{{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</dd></div>
                </dl>

                <div class="cl-summary-totals">
                    <div class="cl-summary-line"><span>Villa</span><span>&#8369;{{ number_format($summary['villaTotal']) }}</span></div>
                    <div class="cl-summary-line"><span>Package</span><span>&#8369;{{ number_format($summary['packageTotal']) }}</span></div>
                    <div class="cl-summary-line"><span>Experiences</span><span>&#8369;{{ number_format($summary['experiencesTotal']) }}</span></div>
                </div>

                <div class="cl-summary-grand">
                    <div>
                        <span class="cl-summary-grand-label">Total</span>
                        <span class="cl-note">Taxes &amp; fees at checkout</span>
                    </div>
                    <span class="cl-price">&#8369;{{ number_format($summary['total']) }}</span>
                </div>

                <div class="cl-summary-cta">
                    <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Confirm reservation</button>
                    <p class="cl-note cl-center">Secure checkout</p>
                </div>
            </aside>
        </form>
    </div>

    @include('customer.partials.policy-dialogs', ['agreeField' => 'terms'])
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/policies.js') }}"></script>
@endpush
