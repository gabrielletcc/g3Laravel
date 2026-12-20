{{-- Layout for staff login / reset / change password pages. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Casa de Luna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="ad-body ad-login-body">
    <div class="ad-login">
        <section class="ad-login-art" aria-label="Casa de Luna">
            <div class="ad-login-logo">
                <span class="ad-logo-full" role="img" aria-label="Casa de Luna"></span>
            </div>
            <div class="ad-login-foot">
                <p class="ad-login-tagline">Your nights under the moon begin here.</p>
                <p class="ad-login-contact">
                    Front desk
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', config('resort.phone')) }}">{{ config('resort.phone') }}</a>
                </p>
            </div>
        </section>

        <section class="ad-login-panel">
            <a href="{{ route('home') }}" class="ad-back-link">‹ Back to website</a>

            <div class="ad-login-form-wrap">
                <span class="ad-login-mark" aria-hidden="true"><span class="ad-logo-mark"></span></span>

                @if (session('status'))
                    <p class="ad-login-status" role="status">{{ session('status') }}</p>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    @yield('dialogs')
    @include('admin.partials.confirm-dialog')

    <div class="ad-toasts" id="ad-toasts" aria-live="polite"></div>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
