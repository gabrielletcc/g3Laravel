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
                <div class="cl-password">
                    <input class="cl-input" type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="cl-password-toggle" id="togglePassword" aria-label="Show password">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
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

    <style>
        .cl-password {
            position: relative;
        }
        .cl-password .cl-input {
            padding-right: 46px;
        }
        .cl-password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            background: none;
            border: 0;
            padding: 0;
            cursor: pointer;
            color: #6b6b6b;
            display: flex;
            align-items: center;
        }
        .cl-password-toggle:hover {
            color: #1a1a1a;
        }
    </style>

    <script>
        (function () {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePassword');
            const icon = document.getElementById('eyeIcon');

            const eyeOpen = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            const eyeOff = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

            btn.addEventListener('click', function () {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.innerHTML = show ? eyeOff : eyeOpen;
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        })();
    </script>
@endsection