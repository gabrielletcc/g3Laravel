{{-- Guest reset password page. --}}
@extends('customer.layouts.app')

@section('title', 'Reset Password')

@section('content')
    <section class="cl-auth-band">
        <div class="cl-container cl-center">
            @include('customer.partials.logo', ['class' => 'cl-logo-mark--xl cl-auth-mark'])
            <h1 class="cl-auth-title">Reset Password</h1>
            <p class="cl-auth-sub">Choose a new password to get back to your stays.</p>
        </div>
    </section>

    <div class="cl-container cl-auth-wrap">
        <form class="cl-auth-card" action="{{ route('password.store') }}" method="POST"
              data-confirm="Save your new password?" data-confirm-text="Your old password will stop working right away." data-confirm-ok="Save password">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @include('customer.partials.booking-errors')

            <div class="cl-field">
                <label for="email" class="cl-label">Email address</label>
                <input class="cl-input" type="email" id="email" name="email" value="{{ old('email', $email) }}" maxlength="100" autocomplete="email" required>
            </div>

            <div class="cl-field">
                <label for="password" class="cl-label">New password</label>
                <input class="cl-input" type="password" id="password" name="password" autocomplete="new-password" required autofocus>
                <span class="cl-note">At least 8 characters, with letters and numbers.</span>
            </div>

            <div class="cl-field">
                <label for="password_confirmation" class="cl-label">Confirm new password</label>
                <input class="cl-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>

            <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Save password</button>

            <p class="cl-center"><a href="{{ route('password.request') }}" class="cl-link">Need a new link?</a></p>
        </form>
    </div>
@endsection
