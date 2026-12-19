<header class="cl-header">
    <a href="{{ route('home') }}" class="cl-brand" aria-label="Casa de Luna home">
        @include('customer.partials.logo')
        <span class="cl-brand-name">Casa de Luna</span>
    </a>

    <nav class="cl-nav" aria-label="Main">
        @include('customer.partials.nav-links')
    </nav>

    <div class="cl-header-actions">
        @auth
            @if (auth()->user()->isStaff())
                <a href="{{ route('admin.dashboard') }}" class="cl-header-link">Admin</a>
            @else
                <a href="{{ route('account.reservations.index') }}" class="cl-header-link {{ request()->routeIs('account.*') ? 'is-current' : '' }}"
                   title="Signed in as {{ auth()->user()->name }}"><span class="cl-wide-only">My reservations</span><span class="cl-narrow-only">My stays</span></a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="cl-header-form">
                @csrf
                <button type="submit" class="cl-header-link cl-header-link--button">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="cl-header-link {{ request()->routeIs('login', 'register') ? 'is-current' : '' }}">Sign in</a>
        @endauth
        <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--sand cl-btn--sm">Reserve</a>
    </div>
</header>
