{{-- Menu links (header + footer). --}}
@php
    $links = [
        'home' => ['Home', route('home')],
        'villas' => ['Villas', route('villas.index')],
        'experiences' => ['Experiences', route('experiences.index')],
        'booking' => ['Book with us', route('booking.search')],
    ];
    $current = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('villas.*') => 'villas',
        request()->routeIs('experiences.*') => 'experiences',
        request()->routeIs('booking.*') => 'booking',
        default => null,
    };
@endphp
@foreach ($links as $key => [$label, $url])
    <a href="{{ $url }}" @if ($current === $key) class="is-current" aria-current="page" @endif>{{ $label }}</a>
@endforeach
