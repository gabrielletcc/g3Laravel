@php
    $villa = $summary['villa'];
    $guests = $summary['guests'];
    $selectedPayment = old('payment_method', 'card');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Details &amp; Payment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body class="bk-page">
    @include('partials.site-header')
    @include('partials.booking-steps', ['step' => 4])

    <form class="bk-layout" action="{{ route('booking.confirm') }}" method="POST">
        @csrf
        <div class="bk-content">
            <a href="{{ route('booking.experiences') }}" class="bk-back">&larr; Back to experiences</a>
            <h1 class="bk-title">Almost there</h1>
            <p class="bk-lead">Tell us who's staying and choose how you would like to pay.</p>

            @include('partials.booking-errors')

            @if (Route::has('login'))
                <div class="bk-signin">
                    <span>Already have an account? Sign in to fill in your details.</span>
                    <a href="{{ route('login') }}" class="bk-btn bk-btn-outline">Sign in</a>
                </div>
            @endif

            <section class="bk-card">
                <h2 class="bk-section-title">Guest details</h2>
                <div class="bk-form-grid">
                    <div class="bk-form-field">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" maxlength="50" required>
                    </div>
                    <div class="bk-form-field">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" maxlength="50" required>
                    </div>
                    <div class="bk-form-field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="100" required>
                    </div>
                    <div class="bk-form-field">
                        <label for="mobile_number">Mobile number</label>
                        <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', '+63') }}" maxlength="20" required>
                    </div>
                    <div class="bk-form-field bk-form-wide">
                        <label for="special_requests">Special requests (optional)</label>
                        <textarea id="special_requests" name="special_requests" rows="4" maxlength="500"
                                  placeholder="Arrival time, celebrations, dietary needs...">{{ old('special_requests') }}</textarea>
                    </div>
                </div>
                <label class="bk-check">
                    <input type="checkbox" name="create_account" value="1" {{ old('create_account') ? 'checked' : '' }}>
                    <span>Create an account with these details for faster booking next time.</span>
                </label>
            </section>

            <section class="bk-card">
                <h2 class="bk-section-title">Payment method</h2>
                <div class="bk-payments">
                    @foreach ($paymentMethods as $value => [$label, $hint])
                        <label class="bk-payment">
                            <input type="radio" name="payment_method" value="{{ $value }}" {{ $selectedPayment === $value ? 'checked' : '' }}>
                            <span class="bk-payment-box" aria-hidden="true"></span>
                            <span>
                                <span class="bk-payment-label">{{ $label }}</span>
                                <span class="bk-payment-hint">{{ $hint }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <p class="bk-note">You'll be taken to a secure page to finish paying after you confirm.</p>
            </section>

            <label class="bk-check bk-terms">
                <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                <span>I agree to Casa de Luna's <a href="#">booking terms</a> and <a href="#">cancellation policy</a>.</span>
            </label>
        </div>

        <aside class="bk-summary bk-summary-light">
            <p class="bk-eyebrow">Your reservation</p>
            <div class="bk-summary-villa">
                <div class="bk-summary-thumb bk-photo" style="background-image: url('{{ asset($villa->image_path) }}');"></div>
                <div>
                    <p class="bk-summary-villa-name">{{ $villa->accommodation_name }}</p>
                    <p class="bk-eyebrow">{{ $villa->villa_type }}</p>
                </div>
            </div>

            <div class="bk-summary-dates">
                <div><span class="bk-eyebrow">Check-in</span>{{ \Carbon\Carbon::parse($booking['check_in_date'])->format('D, M j') }}</div>
                <div><span class="bk-eyebrow">Check-out</span>{{ \Carbon\Carbon::parse($booking['check_out_date'])->format('D, M j') }}</div>
                <div><span class="bk-eyebrow">Guests</span>{{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</div>
            </div>

            <div class="bk-summary-totals">
                <div class="bk-summary-line"><span>Villa</span><span>&#8369;{{ number_format($summary['villaTotal']) }}</span></div>
                <div class="bk-summary-line"><span>Package</span><span>&#8369;{{ number_format($summary['packageTotal']) }}</span></div>
                <div class="bk-summary-line"><span>Experiences</span><span>&#8369;{{ number_format($summary['experiencesTotal']) }}</span></div>
            </div>

            <div class="bk-summary-grand">
                <div>
                    <span class="bk-summary-grand-label">Total</span>
                    <span class="bk-note">Taxes &amp; fees at checkout</span>
                </div>
                <span class="bk-price">&#8369;{{ number_format($summary['total']) }}</span>
            </div>

            <button type="submit" class="bk-btn bk-btn-dark bk-btn-block bk-summary-cta">Confirm reservation</button>
            <p class="bk-note bk-center">Secure checkout</p>
        </aside>
    </form>

    @include('partials.site-footer')
</body>
</html>
