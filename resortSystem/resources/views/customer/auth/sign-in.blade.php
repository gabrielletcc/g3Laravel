@extends('customer.layouts.app')

@section('title', 'Sign In')

@section('content')
    <section class="cl-auth-band">
        <div class="cl-container cl-center">
            @include('customer.partials.logo', ['class' => 'cl-logo-mark--xl cl-auth-mark'])
            <h1 class="cl-auth-title">Sign In</h1>
            <p class="cl-auth-sub">Welcome back. Your sanctuary is waiting.</p>
        </div>
    </section>

    <div class="cl-container cl-auth-wrap">
        <form class="cl-auth-card" action="{{ route('login.attempt') }}" method="POST">
            @csrf
            @if (session('status'))
                <p class="cl-notice" role="status">{{ session('status') }}</p>
            @endif
            @include('customer.partials.booking-errors')

            <div class="cl-field">
                <label for="login" class="cl-label">Email or username</label>
                <input class="cl-input" type="text" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required>
            </div>

            <div class="cl-field">
                <label for="password" class="cl-label">Password</label>
                <input class="cl-input" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <div class="cl-auth-row">
                <label class="cl-check cl-check--sm">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Keep me signed in</span>
                </label>
                <a href="{{ route('password.request') }}" class="cl-link">Forgot password?</a>
            </div>

            <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Sign in</button>

            <p class="cl-divider"><span>New to Casa de Luna?</span></p>

            <a href="{{ route('register') }}" class="cl-btn cl-btn--outline cl-btn--block">Create an account</a>
        </form>
    </div>

    @include('customer.partials.account-perks')
@endsection
