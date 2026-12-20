{{-- Forgot password. --}}
@extends('customer.layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <section class="cl-auth-band">
        <div class="cl-container cl-center">
            @include('customer.partials.logo', ['class' => 'cl-logo-mark--xl cl-auth-mark'])
            <h1 class="cl-auth-title">Forgot Password</h1>
            <p class="cl-auth-sub">We'll email you a link to choose a new one.</p>
        </div>
    </section>

    <div class="cl-container cl-auth-wrap">
        <form class="cl-auth-card" action="{{ route('password.email') }}" method="POST">
            @csrf
            @if (session('status'))
                <p class="cl-notice" role="status">{{ session('status') }}</p>
            @endif
            @include('customer.partials.booking-errors')

            <div class="cl-field">
                <label for="identity" class="cl-label">Email or username</label>
                <input class="cl-input" type="text" id="identity" name="identity" value="{{ old('identity') }}" maxlength="100" autocomplete="username" required autofocus>
            </div>

            <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Send reset link</button>

            <p class="cl-center"><a href="{{ route('login') }}" class="cl-link">Back to sign in</a></p>
        </form>
    </div>
@endsection
