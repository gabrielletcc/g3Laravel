{{-- Split layout for the staff login, password reset and "choose a new password" pages. --}}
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
        <section class="ad-login-art" aria-hidden="true">
            <div class="ad-login-logo">
                <svg viewBox="0 0 40 40"><path d="M26 4a16 16 0 1 0 10 28A13 13 0 0 1 26 4z" fill="currentColor"/></svg>
                <span>Casa de Luna</span>
            </div>
            <div class="ad-login-foot">
                <p class="ad-login-tagline">Your nights under the moon begin here.</p>
                <div class="ad-login-pills">
                    <span>Private villas</span><span>Spa &amp; experiences</span><span>Stay packages</span>
                </div>
                <dl class="ad-login-facts">
                    <div><dt>Check-in</dt><dd>2:00 PM</dd></div>
                    <div><dt>Check-out</dt><dd>12:00 PM</dd></div>
                    {{-- TODO: replace with the resort's front desk number --}}
                    <div><dt>Front desk</dt><dd>+63 000 000 0000</dd></div>
                </dl>
            </div>
        </section>

        <section class="ad-login-panel">
            <a href="{{ route('home') }}" class="ad-back-link">‹ Back to website</a>

            <div class="ad-login-form-wrap">
                <span class="ad-login-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40"><path d="M26 4a16 16 0 1 0 10 28A13 13 0 0 1 26 4z" fill="currentColor"/></svg>
                </span>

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
