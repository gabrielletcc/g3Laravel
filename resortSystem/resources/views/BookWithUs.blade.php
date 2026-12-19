<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book With Us</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bookwithus.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body>
    @include('partials.site-header')

    <section class="bwu-hero">
        <h1 style="margin-top: 5%;">Book With Us</h1>
        <p style="margin-top: 3%;">Your moonlit escape begins here. Reserve your sanctuary.</p>
    </section>

    <main class="bwu-main">
        <form class="bwu-card" action="{{ route('booking.villas') }}" method="GET">
            @include('partials.booking-errors')
            <div class="bwu-fields">
                <div class="bwu-field">
                    <label for="check_in_date">Date</label>
                    <div class="bwu-range">
                        <input type="date" id="check_in_date" name="check_in_date"
                               value="{{ old('check_in_date', $booking['check_in_date'] ?? '') }}"
                               aria-label="Check-in date" required>
                        <span class="bwu-range-arrow">&rarr;</span>
                        <input type="date" id="check_out_date" name="check_out_date"
                               value="{{ old('check_out_date', $booking['check_out_date'] ?? '') }}"
                               aria-label="Check-out date" required>
                    </div>
                </div>
                <div class="bwu-field bwu-guests">
                    <label for="guests-toggle">Guests</label>
                    <button type="button" id="guests-toggle" class="bwu-guests-toggle"
                            aria-expanded="false" aria-controls="guests-panel">
                        <span id="guests-summary">1 Room, 2 Adults, 0 Children</span>
                        <span class="bwu-caret">&#9662;</span>
                    </button>

                    <div id="guests-panel" class="bwu-guests-panel" hidden>
                        <div class="bwu-counter" data-name="rooms" data-min="1" data-max="10">
                            <span class="bwu-counter-label">Rooms</span>
                            <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer rooms">&minus;</button>
                            <input type="number" name="rooms" value="{{ old('rooms', $booking['rooms'] ?? 1) }}" readonly>
                            <button type="button" class="bwu-step" data-step="1" aria-label="More rooms">+</button>
                        </div>

                        <div class="bwu-counter" data-name="adults" data-min="1" data-max="20">
                            <span class="bwu-counter-label">Adults</span>
                            <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer adults">&minus;</button>
                            <input type="number" name="adults" value="{{ old('adults', $booking['adults'] ?? 2) }}" readonly>
                            <button type="button" class="bwu-step" data-step="1" aria-label="More adults">+</button>
                        </div>

                        <div class="bwu-counter" data-name="children" data-min="0" data-max="10">
                            <span class="bwu-counter-label">Children</span>
                            <button type="button" class="bwu-step" data-step="-1" aria-label="Fewer children">&minus;</button>
                            <input type="number" name="children" value="{{ old('children', $booking['children'] ?? 0) }}" readonly>
                            <button type="button" class="bwu-step" data-step="1" aria-label="More children">+</button>
                        </div>

                        <button type="button" class="bwu-done" id="guests-done">Done</button>
                    </div>
                </div>
            </div>

            <div class="bwu-actions">
                <button type="submit" class="bwu-btn">Find Villa</button>
            </div>
        </form>
    </main>

    @include('partials.site-footer')

    <script src="{{ asset('js/bookwithus.js') }}"></script>
</body>
</html>
