{{-- Booking step indicator. 'step' => 1-4 --}}
@php
    $steps = [
        1 => ['Search', route('booking.search')],
        2 => ['Choose villa', route('booking.villas')],
        3 => ['Packages & Experiences', route('booking.experiences')],
        4 => ['Guest details & payment', route('booking.guest-details')],
    ];
@endphp
<nav class="cl-steps" aria-label="Booking progress">
    <ol class="cl-steps-list">
        @foreach ($steps as $number => [$label, $link])
            @if ($number < $step)
                <li class="cl-step is-done">
                    <a href="{{ $link }}">
                        <span class="cl-step-box" aria-hidden="true">&#10003;</span>
                        <span class="cl-step-label">{{ $label }}</span>
                    </a>
                </li>
            @else
                <li class="cl-step {{ $number === $step ? 'is-current' : '' }}" @if ($number === $step) aria-current="step" @endif>
                    <span class="cl-step-box">{{ $number }}</span>
                    <span class="cl-step-label">{{ $label }}</span>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
