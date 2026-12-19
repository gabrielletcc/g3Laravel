<header class="cl-header">
    <a href="{{ route('home') }}" class="cl-brand" aria-label="Casa de Luna home">
        @include('customer.partials.logo')
        <span class="cl-brand-name">Casa de Luna</span>
    </a>

    <nav class="cl-nav" aria-label="Main">
        @include('customer.partials.nav-links')
    </nav>

    <div class="cl-header-actions">
        <a href="{{ route('login') }}" class="cl-header-link {{ request()->routeIs('login', 'register') ? 'is-current' : '' }}">Sign in</a>
        <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--sand cl-btn--sm">Reserve</a>
    </div>
</header>
