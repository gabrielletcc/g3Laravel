{{-- Date + guests search. Needs js/customer/search.js on the page. --}}
<form class="cl-search-card {{ $class ?? '' }}" action="{{ route('booking.villas') }}" method="GET">
    @include('customer.partials.booking-errors')

    <div class="cl-search-fields">
        <div class="cl-field">
            <label for="check_in_date" class="cl-label">Check-in &mdash; Check-out</label>
            <div class="cl-input cl-range">
                <input type="date" id="check_in_date" name="check_in_date"
                       value="{{ old('check_in_date', $booking['check_in_date'] ?? '') }}"
                       aria-label="Check-in date" required>
                <span class="cl-range-arrow" aria-hidden="true">&rarr;</span>
                <input type="date" id="check_out_date" name="check_out_date"
                       value="{{ old('check_out_date', $booking['check_out_date'] ?? '') }}"
                       aria-label="Check-out date" required>
            </div>
        </div>

        @include('customer.partials.guest-picker', [
            'rooms' => old('rooms', $booking['rooms'] ?? 1),
            'adults' => old('adults', $booking['adults'] ?? 2),
            'children' => old('children', $booking['children'] ?? 0),
        ])
    </div>

    <div class="cl-search-actions">
        <button type="submit" class="cl-btn cl-btn--ink">Find your villa</button>
    </div>
</form>
