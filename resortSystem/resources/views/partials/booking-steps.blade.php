@php
    $steps = [
        1 => ['Search', route('booking.search')],
        2 => ['Choose villa', route('booking.villas')],
        3 => ['Packages & Experiences', route('booking.experiences')],
        4 => ['Guest details & payment', route('booking.guest-details')],
    ];
@endphp
<nav class="bk-steps" aria-label="Booking progress">
    @foreach ($steps as $number => [$label, $link])
        @if ($number < $step)
            <a href="{{ $link }}" class="bk-step is-done">
                <span class="bk-step-box">&#10003;</span>
                <span>{{ $label }}</span>
            </a>
        @else
            <div class="bk-step {{ $number === $step ? 'is-current' : '' }}" @if ($number === $step) aria-current="step" @endif>
                <span class="bk-step-box">{{ $number }}</span>
                <span>{{ $label }}</span>
            </div>
        @endif
    @endforeach
</nav>
