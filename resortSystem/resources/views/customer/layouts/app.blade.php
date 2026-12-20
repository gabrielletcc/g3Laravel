{{-- Guest site layout. Sections: title, content, body-class. Scripts: @push('scripts'). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') &middot; @endif Casa de Luna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/customer/brand/logo-mark.png') }}">
    <script>document.documentElement.classList.add('cl-js');</script>
</head>
<body class="cl-body @yield('body-class')">
    <a href="#main" class="cl-skip">Skip to content</a>

    @include('customer.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('customer.partials.footer')

    @include('customer.partials.confirm-dialog')

    <script src="{{ asset('js/customer/confirm.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
