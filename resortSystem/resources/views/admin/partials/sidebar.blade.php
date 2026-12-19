{{-- $me and $tonight come from App\View\Composers\AdminSidebarComposer. --}}
@php
    $nav = [
        'Overview' => [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
        ],
        'The resort' => [
            ['route' => 'admin.reservations', 'label' => 'Reservations', 'badge' => $tonight['pending']],
            ['route' => 'admin.accommodations', 'label' => 'Accommodations'],
            ['route' => 'admin.amenities', 'label' => 'Amenities'],
            ['route' => 'admin.packages', 'label' => 'Packages'],
        ],
    ];

    // Employees don't see the Back office group.
    if ($me->isAdmin()) {
        $nav['Back office'] = [
            ['route' => 'admin.users', 'label' => 'Users'],
            ['route' => 'admin.logs', 'label' => 'Logs'],
        ];
    }
@endphp

<aside class="ad-sidebar" data-sidebar>
    <div class="ad-brand">
        <svg class="ad-brand-moon" viewBox="0 0 40 40" aria-hidden="true">
            <path d="M26 4a16 16 0 1 0 10 28A13 13 0 0 1 26 4z" fill="currentColor"/>
        </svg>
        <span class="ad-stars" aria-hidden="true"></span>
        <a href="{{ route('admin.dashboard') }}" class="ad-brand-name">Casa de Luna</a>
        <span class="ad-role-badge">{{ $me->role_label }}</span>
        {{-- Phones and small tablets: the sidebar collapses into a top bar with this toggle. --}}
        <button type="button" class="ad-menu-btn" aria-expanded="false" aria-controls="ad-sidebar-body" data-menu-toggle>
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span data-menu-label>Menu</span>
        </button>
    </div>

    <div class="ad-sidebar-body" id="ad-sidebar-body">
        @include('admin.partials.tonight-card', $tonight)

        <nav class="ad-nav" aria-label="Admin">
            @foreach ($nav as $group => $links)
                <p class="ad-nav-group">{{ $group }}</p>
                @foreach ($links as $link)
                    @php($active = request()->routeIs($link['route']))
                    <a href="{{ route($link['route']) }}" class="ad-nav-link {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="page" @endif>
                        <span class="ad-nav-dot" aria-hidden="true"></span>
                        <span class="ad-nav-label">{{ $link['label'] }}</span>
                        @isset($link['badge'])
                            <span class="ad-nav-badge" data-pending-badge @if (! $link['badge']) hidden @endif>{{ $link['badge'] }}</span>
                        @endisset
                    </a>
                @endforeach
            @endforeach
        </nav>

        <a href="{{ route('home') }}" class="ad-guest-link" target="_blank" rel="noopener">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M8 4H4v12h12v-4M11 3h6v6M17 3l-8 8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>View guest site</span>
        </a>

        <div class="ad-user">
            <div class="ad-logout-pop" id="ad-logout-pop" hidden>
                <p>Log out of Casa de Luna?</p>
                <form method="POST" action="{{ route('admin.logout') }}" class="ad-logout-actions">
                    @csrf
                    <button type="button" class="ad-btn ad-btn-sm" data-logout-cancel>Stay</button>
                    <button type="submit" class="ad-btn ad-btn-sm ad-btn-dark">Log out</button>
                </form>
            </div>
            <span class="ad-avatar ad-avatar-sidebar">{{ $me->initials }}</span>
            <span class="ad-user-text">
                <strong>{{ $me->name }}</strong>
                <small>{{ $me->role_label }}</small>
            </span>
            <button type="button" class="ad-logout-btn" aria-label="Log out" aria-expanded="false" aria-controls="ad-logout-pop" data-logout-toggle>
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M12 4h3v12h-3M9 6l-4 4 4 4M5 10h8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>
    </div>
</aside>
