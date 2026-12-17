<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Admin Sign In | Casa de Luna</title>
</head>
<body>
    <main class="ad-login">
        <section class="ad-login-art" aria-label="Casa de Luna">
            <img src="{{ asset('images/logo-full.png') }}" alt="Casa de Luna" class="ad-login-logo">
            <div class="ad-login-quote">
                <p>Your nights under the moon<br>begin here.</p>
                <div class="ad-login-info">
                    <div><strong>Check-in</strong>2:00 PM</div>
                    <div><strong>Check-out</strong>12:00 PM</div>
                    <div><strong>Front desk</strong>+63 917 555 2862</div>
                </div>
            </div>
        </section>

        <section class="ad-login-panel">
            <a href="{{ route('home') }}" class="ad-login-back">&lsaquo;&nbsp; Back to Casa de Luna</a>
            <div class="ad-login-box">
                <div class="ad-login-badge"><img src="{{ asset('images/logo-icon.png') }}" alt=""></div>
                <div>
                    <h1>Welcome Back</h1>
                    <p>Staff and admin sign in. Guests book from the main site.</p>
                </div>

                @if (session('success'))
                    <div class="ad-alert ad-alert-success" role="status">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="ad-form" novalidate>
                    @csrf
                    <div class="ad-field">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                        @error('email')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" autocomplete="current-password" required class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                        @error('password')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <label class="ad-check"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Keep me signed in on this device</label>
                    <button type="submit" class="ad-btn">Sign in</button>
                </form>

                <div class="ad-note">Five wrong passwords lock the account for 15 minutes.</div>
            </div>
        </section>
    </main>
</body>
</html>
