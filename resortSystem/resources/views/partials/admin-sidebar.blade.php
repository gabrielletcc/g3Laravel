<aside class="ad-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="ad-brand">
        <img src="{{ asset('images/logo-icon.png') }}" alt="" class="ad-brand-mark">
        <span>
            <span class="ad-brand-name">Casa de Luna</span><br>
            <span class="ad-brand-role">{{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</span>
        </span>
    </a>
    <nav class="ad-nav" aria-label="Admin">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'is-active' : '' }}">Reservations</a>
        @if (auth()->user()->isAdmin())
            <p class="ad-nav-label">Catalog</p>
            <a href="{{ route('admin.villas.index') }}" class="{{ request()->routeIs('admin.villas.*') ? 'is-active' : '' }}">Villas</a>
            <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'is-active' : '' }}">Packages</a>
            <a href="{{ route('admin.experiences.index') }}" class="{{ request()->routeIs('admin.experiences.*') ? 'is-active' : '' }}">Experiences</a>
        @endif
        <p class="ad-nav-label">Site</p>
        <a href="{{ route('home') }}">View guest site</a>
    </nav>
    <div class="ad-user">
        <span>{{ auth()->user()->name }}<br><small>{{ auth()->user()->role }}</small></span>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="ad-link-button">Sign out</button>
        </form>
    </div>
</aside>
