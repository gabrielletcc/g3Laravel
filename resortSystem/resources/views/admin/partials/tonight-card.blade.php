{{--
    "Tonight" card: six states. The moon fills as the resort gets busier.
    Expects: $arrivals, $departures, $pending, $occupied, $total
--}}
@php
    $isNight = now()->hour >= 18 || now()->hour < 5;
    $plural = fn ($n, $word) => $n . ' ' . $word . ($n === 1 ? '' : 's');

    $counts = [];
    if ($arrivals) $counts[] = $plural($arrivals, 'arrival');
    if ($departures) $counts[] = $plural($departures, 'departure');

    $lines = [];
    $goldLine = null;
    $link = null;

    if ($total > 0 && $occupied >= $total) {
        $state = 'full';
        $title = 'Full house';
        $lines[] = "$occupied of $total occupied tonight";
    } elseif (!$arrivals && !$departures && !$pending) {
        $state = 'quiet';
        $title = $isNight ? 'Quiet night' : 'Quiet day';
        $lines[] = 'No arrivals · all caught up';
    } elseif ($arrivals + $departures >= 4 || $pending >= 5) {
        $state = 'busy';
        $title = $isNight ? 'Busy night' : 'Busy day';
        $lines[] = implode(' · ', $counts) ?: 'No arrivals';
        if ($pending) $goldLine = "$pending pending approval";
    } elseif ($pending && !$arrivals && !$departures) {
        $state = 'needs';
        $title = 'Needs you';
        $lines[] = "$pending pending approval";
        $goldLine = 'Review now →';
    } else {
        $state = $isNight ? 'normal' : 'day';
        $title = $isNight ? 'Tonight' : 'Today';
        if ($pending) $counts[] = "$pending pending";
        $lines[] = implode(' · ', $counts);
    }

    // When anything is pending, the card links to Reservations filtered to Pending.
    if ($pending) $link = route('admin.reservations', ['status' => 'pending']);
    $tag = $link ? 'a' : 'div';
@endphp

<{{ $tag }} class="ad-tonight ad-tonight-{{ $state }}" @if ($link) href="{{ $link }}" @endif>
    <svg class="ad-moon" viewBox="0 0 28 28" aria-hidden="true">
        @switch($state)
            @case('quiet')
                <circle cx="14" cy="14" r="11" class="ad-moon-ring"/>
                @break
            @case('day')
                <circle cx="14" cy="14" r="11" class="ad-moon-ring"/>
                <path d="M14 3a11 11 0 0 1 0 22a6 11 0 0 0 0-22z" class="ad-moon-fill"/>
                @break
            @case('busy')
                <circle cx="14" cy="14" r="11" class="ad-moon-fill"/>
                @break
            @case('full')
                <circle cx="14" cy="14" r="11" class="ad-moon-fill ad-moon-glow"/>
                <circle cx="14" cy="14" r="12" class="ad-moon-ring"/>
                @break
            @default
                <circle cx="14" cy="14" r="11" class="ad-moon-ring"/>
                <path d="M14 3a11 11 0 0 1 0 22z" class="ad-moon-fill"/>
                @if ($state === 'needs')
                    <circle cx="22" cy="6" r="3" class="ad-moon-fill ad-moon-dot"/>
                @endif
        @endswitch
    </svg>
    <span class="ad-tonight-text">
        <strong>{{ $title }}</strong>
        @foreach ($lines as $line)
            <span>{{ $line }}</span>
        @endforeach
        @if ($goldLine)
            <span class="ad-tonight-gold">{{ $goldLine }}</span>
        @endif
    </span>
</{{ $tag }}>
