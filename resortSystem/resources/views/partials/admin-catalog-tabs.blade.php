<nav class="ad-tabs" aria-label="Catalog">
    <a href="{{ route('admin.villas.index') }}" class="{{ request()->routeIs('admin.villas.*') ? 'is-active' : '' }}">Villas</a>
    <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'is-active' : '' }}">Packages</a>
    <a href="{{ route('admin.experiences.index') }}" class="{{ request()->routeIs('admin.experiences.*') ? 'is-active' : '' }}">Experiences</a>
</nav>
