{{-- Admin layout. Sections: title, content, dialogs. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Casa de Luna Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="{{ asset('images/customer/brand/logo-mark.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="ad-body">
    <div class="ad-shell">
        @include('admin.partials.sidebar')

        <main class="ad-main">
            @if ($errors->any())
                <div class="ad-alert" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('dialogs')
    @include('admin.partials.confirm-dialog')

    <div class="ad-toasts" id="ad-toasts" aria-live="polite"></div>

    @php($adFlash = ['toast' => session('toast')])
    <script>window.AD_FLASH = @json($adFlash);</script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
