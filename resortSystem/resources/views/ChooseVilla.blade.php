@php
    $checkIn = \Carbon\Carbon::parse($booking['check_in_date']);
    $checkOut = \Carbon\Carbon::parse($booking['check_out_date']);
    $stayLabel = $checkIn->format('M j') . ' - ' . $checkOut->format('M j, Y');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Your Villa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bookwithus.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body class="bk-page">
    @include('partials.site-header')
    @include('partials.booking-steps', ['step' => 2])

    <form class="bk-search" action="{{ route('booking.villas') }}" method="GET">
        <div class="bwu-field bk-search-field">
            <label for="check_in_date">Date</label>
            <div class="bwu-range">
                <input type="date" id="check_in_date" name="check_in_date"
                       value="{{ $booking['check_in_date'] }}" aria-label="Check-in date" required>
                <span class="bwu-range-arrow">&rarr;</span>
                <input type="date" id="check_out_date" name="check_out_date"
                       value="{{ $booking['check_out_date'] }}" aria-label="Check-out date" required>
            </div>
        </div>

        <div class="bwu-field bwu-guests bk-search-field">
            <label for="guests-toggle">Guests</label>
            <button type="button" id="guests-toggle" class="bwu-guests-toggle"
                    aria-expanded="false" aria-controls="guests-panel">
                <span id="guests-summary"></span>
                <span class="bwu-caret">&#9662;</span>
            </button>

            <div id="guests-panel" class="bwu-guests-panel" hidden>
                <div class="bwu-counter" data-name="rooms" data-min="1" data-max="10">
                    <span class="bwu-counter-label">Rooms</span>
                    <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer rooms">&minus;</button>
                    <input type="number" name="rooms" value="{{ $booking['rooms'] }}" readonly>
                    <button type="button" class="bwu-step" data-step="1" aria-label="More rooms">+</button>
                </div>

                <div class="bwu-counter" data-name="adults" data-min="1" data-max="20">
                    <span class="bwu-counter-label">Adults</span>
                    <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer adults">&minus;</button>
                    <input type="number" name="adults" value="{{ $booking['adults'] }}" readonly>
                    <button type="button" class="bwu-step" data-step="1" aria-label="More adults">+</button>
                </div>

                <div class="bwu-counter" data-name="children" data-min="0" data-max="10">
                    <span class="bwu-counter-label">Children</span>
                    <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer children">&minus;</button>
                    <input type="number" name="children" value="{{ $booking['children'] }}" readonly>
                    <button type="button" class="bwu-step" data-step="1" aria-label="More children">+</button>
                </div>

                <button type="button" class="bwu-done" id="guests-done">Done</button>
            </div>
        </div>

        <input type="hidden" name="sort" value="{{ $sort }}">
        <button type="submit" class="bk-btn bk-btn-gold">Update search</button>
    </form>

    <main class="bk-main">
        @include('partials.booking-errors')

        <div class="bk-heading-row">
            <div>
                <h1 class="bk-title">Choose your villa</h1>
                <p class="bk-subtitle">
                    {{ $villas->count() }} of {{ $totalVillas }} villas fit {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}
                    &middot; {{ $stayLabel }} &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}
                </p>
            </div>

            <div class="bk-sort" role="group" aria-label="Sort villas">
                @foreach (['recommended' => 'Recommended', 'price' => 'Price', 'capacity' => 'Capacity'] as $key => $label)
                    <a href="{{ route('booking.villas', ['sort' => $key]) }}"
                       class="{{ $sort === $key ? 'is-active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        @forelse ($villas as $villa)
            @php
                $isSelected = $selected && $selected->accommodation_id === $villa->accommodation_id;
            @endphp
            <article class="bk-villa {{ $isSelected ? 'is-selected' : '' }}">
                <div class="bk-villa-photo bk-photo" style="background-image: url('{{ asset($villa->image_path) }}');">
                    <span class="bk-villa-number">{{ str_pad($villa->accommodation_id, 2, '0', STR_PAD_LEFT) }}</span>
                    <a href="{{ asset($villa->image_path) }}" target="_blank" rel="noopener" class="bk-photo-btn">
                        <span aria-hidden="true">&#9638;</span> View photos
                    </a>
                </div>

                <div class="bk-villa-info">
                    <p class="bk-eyebrow">{{ $villa->category }}</p>
                    <h2 class="bk-villa-name">{{ $villa->accommodation_name }}</h2>
                    <p class="bk-villa-desc">{{ $villa->description }}</p>
                    <ul class="bk-villa-facts">
                        <li>{{ $villa->size_sqm }}sqm</li>
                        <li>{{ $villa->bed_setup }}</li>
                        <li>
                            @if ($villa->min_guests < $villa->capacity)
                                {{ $villa->min_guests }}-{{ $villa->capacity }} guests
                            @else
                                {{ $villa->capacity }} guests
                            @endif
                        </li>
                    </ul>
                    <details class="bk-villa-details">
                        <summary>Villa details &rarr;</summary>
                        <p>{{ $villa->villa_type }}</p>
                        <ul>
                            @foreach (explode(',', $villa->highlights) as $highlight)
                                <li>{{ trim($highlight) }}</li>
                            @endforeach
                        </ul>
                    </details>
                </div>

                <div class="bk-villa-price">
                    <p class="bk-eyebrow">&#8369;{{ number_format($villa->price_per_night) }}/night</p>
                    <p class="bk-price">&#8369;{{ number_format($villa->price_per_night * $nights) }}</p>
                    <p class="bk-note">Total for {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }} &middot; taxes &amp; fees at checkout</p>

                    <form action="{{ route('booking.select-villa') }}" method="POST">
                        @csrf
                        <input type="hidden" name="accommodation_id" value="{{ $villa->accommodation_id }}">
                        <input type="hidden" name="sort" value="{{ $sort }}">
                        @if ($isSelected)
                            <button type="submit" class="bk-btn bk-btn-dark bk-btn-block" disabled>Selected &#10003;</button>
                        @else
                            <button type="submit" class="bk-btn bk-btn-teal bk-btn-block">Select villa</button>
                        @endif
                    </form>
                </div>
            </article>
        @empty
            <div class="bk-empty">
                <p>No villa fits {{ $guests }} guests on its own. Try fewer guests, or contact us for a group booking.</p>
            </div>
        @endforelse
    </main>

    @if ($selected)
        <div class="bk-selection-bar">
            <div class="bk-selection-info">
                <span class="bk-selection-name">{{ $selected->accommodation_name }}</span>
                <span>{{ $stayLabel }} &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }} &middot; {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</span>
            </div>
            <div class="bk-selection-total">
                <span class="bk-eyebrow">Villa total</span>
                <span class="bk-selection-price">&#8369;{{ number_format($selected->price_per_night * $nights) }}</span>
            </div>
            <a href="{{ route('booking.experiences') }}" class="bk-btn bk-btn-gold">Continue to experiences &rarr;</a>
        </div>
    @endif

    @include('partials.site-footer')

    <script src="{{ asset('js/bookwithus.js') }}"></script>
</body>
</html>
