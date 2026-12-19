{{-- Guests dropdown, driven by js/customer/search.js. Expects $rooms, $adults, $children. --}}
<div class="cl-field cl-guests">
    <label for="guests-toggle" class="cl-label">Guests</label>
    <button type="button" id="guests-toggle" class="cl-input cl-guests-toggle"
            aria-expanded="false" aria-controls="guests-panel">
        <span id="guests-summary">{{ $rooms }} Room, {{ $adults }} Adults, {{ $children }} Children</span>
        <svg class="cl-caret" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4"/></svg>
    </button>

    <div id="guests-panel" class="cl-guests-panel" hidden>
        @foreach ([
            ['rooms', 'Rooms', 1, 10, $rooms, 'rooms'],
            ['adults', 'Adults', 1, 20, $adults, 'adults'],
            ['children', 'Children', 0, 10, $children, 'children'],
        ] as [$name, $label, $min, $max, $value, $noun])
            <div class="cl-counter" data-name="{{ $name }}" data-min="{{ $min }}" data-max="{{ $max }}">
                <span class="cl-counter-label">{{ $label }}</span>
                <button type="button" class="cl-counter-btn" data-step="-1" aria-label="Fewer {{ $noun }}">&minus;</button>
                <input type="number" name="{{ $name }}" value="{{ $value }}" readonly aria-label="{{ $label }}">
                <button type="button" class="cl-counter-btn" data-step="1" aria-label="More {{ $noun }}">+</button>
            </div>
        @endforeach

        <button type="button" class="cl-btn cl-btn--ink cl-btn--sm cl-btn--block" id="guests-done">Done</button>
    </div>
</div>
