{{-- Guest sign up. --}}
@extends('customer.layouts.app')

@section('title', 'Create Account')

@section('content')
    <section class="cl-auth-band">
        <div class="cl-container cl-center">
            @include('customer.partials.logo', ['class' => 'cl-logo-mark--xl cl-auth-mark'])
            <h1 class="cl-auth-title">Create Account</h1>
            <p class="cl-auth-sub">One account for every stay under the moon.</p>
        </div>
    </section>

    <div class="cl-container cl-auth-wrap">
        <form class="cl-auth-card" action="{{ route('register.store') }}" method="POST"
              data-confirm="Create your account?" data-confirm-text="We'll set up your Casa de Luna account with the details you entered." data-confirm-ok="Create account">
            @csrf
            <div class="cl-auth-card-head">
                <h2 class="cl-subhead-title">Your details</h2>
                <p class="cl-muted cl-body-text--sm">We'll use these to fill in your bookings and send your confirmations.</p>
            </div>

            @include('customer.partials.booking-errors')

            <div class="cl-field">
                <label for="name" class="cl-label">Full name</label>
                <input class="cl-input" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Tom Blyth" autocomplete="name" required>
            </div>

            <div class="cl-field">
                <label for="username" class="cl-label">Username</label>
                <input class="cl-input" type="text" id="username" name="username" value="{{ old('username') }}" placeholder="tomblyth" autocomplete="username" required>
            </div>

            <div class="cl-field">
                <label for="email" class="cl-label">Email address</label>
                <input class="cl-input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="tomblyth@email.com" autocomplete="email" required>
            </div>

            <div class="cl-form-grid">
                <div class="cl-field">
                    <label for="password" class="cl-label">Password</label>
                    <input class="cl-input" type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="cl-field">
                    <label for="password_confirmation" class="cl-label">Confirm password</label>
                    <input class="cl-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                </div>
            </div>

            <label class="cl-check cl-check--sm">
                <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                <span>I agree to Casa de Luna's <a href="#policy-booking-terms" data-policy="booking-terms">booking terms</a> and <a href="#policy-privacy" data-policy="privacy">privacy policy</a>.</span>
            </label>

            <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Create account</button>

            <div class="cl-signin-strip cl-signin-strip--tint">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}" class="cl-btn cl-btn--outline cl-btn--sm">Sign in</a>
            </div>
        </form>
    </div>

    @include('customer.partials.account-perks')

    @include('customer.partials.policy-dialogs', ['agreeField' => 'terms'])
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/policies.js') }}"></script>
@endpush
