{{-- Staff login page. --}}
@extends('admin.layouts.auth')

@section('title', 'Staff sign in')

@section('content')
    <h1 class="ad-title">Welcome back</h1>
    <p class="ad-lead">Staff portal for admins and employees. Sign in with the username your admin gave you.</p>

    <form class="ad-login-form" method="POST" action="{{ route('admin.login.store') }}" data-login novalidate>
        @csrf

        @error('login')
            <p class="ad-login-error" role="alert">{{ $message }}</p>
        @enderror

        <label class="ad-field">
            <span class="ad-label">Username or email</span>
            <input type="text" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus>
            <span class="ad-error" data-error="login"></span>
        </label>

        <div class="ad-field @error('password') has-error @enderror">
            <span class="ad-label-row">
                <label class="ad-label" for="password">Password</label>
                <button type="button" class="ad-text-btn" data-forgot-open>Forgot password?</button>
            </span>
            <span class="ad-password">
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="button" class="ad-eye" data-toggle-password aria-label="Show password" aria-pressed="false">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M2 10s3-5.5 8-5.5S18 10 18 10s-3 5.5-8 5.5S2 10 2 10z" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
                </button>
            </span>
            <span class="ad-error" data-error="password">@error('password'){{ $message }}@enderror</span>
        </div>

        <label class="ad-check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me signed in</label>

        <button type="submit" class="ad-btn ad-btn-dark ad-btn-block" data-login-submit>
            <span class="ad-spinner" aria-hidden="true"></span>
            <span data-login-label>Sign in</span>
        </button>
    </form>

    <p class="ad-login-help">
        Forgot your password? Ask an admin to reset it from the Users page. Guests booking a stay should use the
        <a href="{{ route('login') }}">guest sign-in</a>.
    </p>
@endsection

@section('dialogs')
    {{-- Forgot password: the confirmation is the same whether or not the account exists. --}}
    <dialog class="ad-modal" id="dlg-forgot" aria-labelledby="forgot-title">
        <form class="ad-modal-body" method="POST" action="{{ route('password.email') }}" data-forgot-form novalidate>
            @csrf
            <div data-forgot-step="1">
                <h2 class="ad-modal-title" id="forgot-title">Reset your password</h2>
                <p class="ad-muted">Enter your username or email and we’ll send you a reset link.</p>
                <label class="ad-field">
                    <span class="ad-label">Username or email</span>
                    <input type="text" name="identity" autocomplete="username">
                    <span class="ad-error" data-error="identity"></span>
                </label>
                <div class="ad-modal-actions">
                    <button type="button" class="ad-btn" data-close>Back to sign in</button>
                    <button type="submit" class="ad-btn ad-btn-dark">Send reset link</button>
                </div>
            </div>
            <div class="ad-center" data-forgot-step="2" hidden>
                <span class="ad-login-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40"><path d="M26 4a16 16 0 1 0 10 28A13 13 0 0 1 26 4z" fill="currentColor"/></svg>
                </span>
                <h2 class="ad-modal-title">Check your email</h2>
                <p class="ad-muted" data-forgot-message>If an account matches, a link is on its way.</p>
                <div class="ad-modal-actions ad-center-actions">
                    <button type="button" class="ad-btn ad-btn-dark" data-close>Back to sign in</button>
                </div>
            </div>
        </form>
    </dialog>
@endsection
