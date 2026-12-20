{{-- Guest site header. --}}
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
            @endif

            <div class="cl-account" id="clAccount">
                <button type="button" class="cl-account-btn" id="clAccountBtn"
                        aria-haspopup="true" aria-expanded="false" aria-controls="clAccountMenu">
                    <span class="cl-account-avatar {{ request()->routeIs('account.*') ? 'is-current' : '' }}">{{ auth()->user()->initials }}</span>
                    <span class="cl-account-first">{{ auth()->user()->first_name }}</span>
                    <svg class="cl-account-caret" width="10" height="10" viewBox="0 0 12 12" fill="none"
                         stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M2 4.5 6 8.5 10 4.5"/>
                    </svg>
                </button>

                <div class="cl-account-menu" id="clAccountMenu" role="menu" hidden>
                    <div class="cl-account-head">
                        <p class="cl-account-eyebrow">Signed in as</p>
                        <p class="cl-account-name">{{ auth()->user()->name }}</p>
                        <p class="cl-account-email">{{ auth()->user()->email }}</p>
                    </div>

                    @unless (auth()->user()->isStaff())
                        <a href="{{ route('account.reservations.index') }}" class="cl-account-item" role="menuitem">My reservations</a>
                    @endunless

                    <form action="{{ route('logout') }}" method="POST"
                          data-confirm="Sign out?" data-confirm-text="You'll need your password to see your reservations again." data-confirm-ok="Sign out" data-confirm-cancel="Stay signed in">
                        @csrf
                        <button type="submit" class="cl-account-item cl-account-item--out" role="menuitem">Sign out</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="cl-header-link {{ request()->routeIs('login', 'register') ? 'is-current' : '' }}">Sign in</a>
        @endauth
        <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--sand cl-btn--sm">Reserve</a>
    </div>
</header>

<style>
    .cl-account { position: relative; }
    .cl-account-btn {
        display: inline-flex; align-items: center; gap: 10px;
        margin: 0; padding: 0;
        font: inherit; color: var(--cream);
        background: none; border: 0; border-radius: 0;
        cursor: pointer; -webkit-appearance: none; appearance: none;
    }
    .cl-account-avatar {
        display: grid; place-items: center; flex: none;
        width: 38px; height: 38px; border-radius: 50%;
        font-family: var(--serif); font-size: 17px; letter-spacing: 0.06em; line-height: 1;
        color: var(--sand);
        background: rgba(193, 173, 142, 0.08);
        border: 1px solid rgba(193, 173, 142, 0.55);
        transition: background-color .3s var(--ease), color .3s var(--ease), border-color .3s var(--ease);
    }
    .cl-account-avatar.is-current { background: rgba(193, 173, 142, 0.22); border-color: var(--sand); }
    .cl-account-first {
        font-size: 12px; letter-spacing: 0.16em; text-transform: uppercase;
        color: rgba(247, 244, 239, 0.85);
        max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        transition: color .2s;
    }
    .cl-account-caret { color: rgba(247, 244, 239, 0.7); transition: transform .3s var(--ease); }
    .cl-account-btn:hover .cl-account-avatar,
    .cl-account-btn[aria-expanded="true"] .cl-account-avatar {
        background: var(--sand); color: var(--ink); border-color: var(--sand);
    }
    .cl-account-btn:hover .cl-account-first,
    .cl-account-btn[aria-expanded="true"] .cl-account-first { color: var(--cream); }
    .cl-account-btn[aria-expanded="true"] .cl-account-caret { transform: rotate(180deg); }

    .cl-account-menu {
        position: absolute; top: calc(100% + 16px); right: 0; z-index: 60;
        width: 264px; max-width: calc(100vw - 32px);
        color: var(--ink); background: var(--paper);
        border-top: 2px solid var(--sand);
        box-shadow: var(--shadow);
        opacity: 0; transform: translateY(-6px);
        transition: opacity .25s var(--ease), transform .25s var(--ease);
    }
    .cl-account-menu[hidden] { display: none; }
    .cl-account-menu.is-open { opacity: 1; transform: none; }
    .cl-account-menu::before {
        content: ''; position: absolute; top: -8px; right: 14px;
        width: 12px; height: 12px; background: var(--sand);
        transform: rotate(45deg); z-index: -1;
    }

    .cl-account-head { padding: 22px 24px 18px; border-bottom: 1px solid var(--line); }
    .cl-account-eyebrow { margin: 0 0 8px; font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--taupe); }
    .cl-account-name { margin: 0; font-family: var(--serif); font-size: 24px; font-weight: 500; line-height: 1.1; }
    .cl-account-email { margin: 4px 0 0; font-size: 12.5px; color: var(--muted); overflow-wrap: anywhere; }

    .cl-account-item {
        display: flex; align-items: center; justify-content: space-between;
        width: 100%; margin: 0; padding: 15px 24px;
        font-family: var(--sans); font-size: 11.5px; letter-spacing: 0.16em; text-transform: uppercase;
        text-decoration: none; text-align: left; color: var(--ink);
        background: none; border: 0; border-radius: 0; cursor: pointer;
        -webkit-appearance: none; appearance: none;
        transition: background-color .2s, padding-left .25s var(--ease);
    }
    .cl-account-item::after { content: '→'; opacity: 0; transform: translateX(-6px); transition: opacity .25s, transform .25s var(--ease); }
    .cl-account-item:hover, .cl-account-item:focus-visible { background: var(--sand-tint); padding-left: 28px; outline: none; }
    .cl-account-item:hover::after, .cl-account-item:focus-visible::after { opacity: 1; transform: none; }
    .cl-account-item--out { color: #8a3a25; border-top: 1px solid var(--line); }

    @media (max-width: 600px) {
        .cl-account-first { display: none; }
        .cl-account-menu { top: calc(100% + 10px); }
    }
</style>

<script>
    (function () {
        var btn = document.getElementById('clAccountBtn');
        var menu = document.getElementById('clAccountMenu');
        if (!btn || !menu) return;

        function open() {
            menu.hidden = false;
            requestAnimationFrame(function () { menu.classList.add('is-open'); });
            btn.setAttribute('aria-expanded', 'true');
        }
        function close() {
            menu.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            setTimeout(function () { if (!menu.classList.contains('is-open')) menu.hidden = true; }, 250);
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            btn.getAttribute('aria-expanded') === 'true' ? close() : open();
        });
        document.addEventListener('click', function (e) {
            if (!menu.contains(e.target)) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') { close(); btn.focus(); }
        });
    })();
</script>