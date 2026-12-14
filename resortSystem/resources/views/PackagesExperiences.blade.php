@php
    $villa = $summary['villa'];
    $guests = $summary['guests'];
    $nights = $summary['nights'];
    $selectedPackage = $booking['package_id'] ?? null;
    $chosen = $booking['experiences'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages &amp; Experiences</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body class="bk-page">
    @include('partials.site-header')
    @include('partials.booking-steps', ['step' => 3])

    <form id="experiences-form" class="bk-layout" action="{{ route('booking.save-experiences') }}" method="POST"
          data-guests="{{ $guests }}">
        @csrf
        <input type="hidden" name="package_id" id="package_id" value="{{ $selectedPackage }}">

        <div class="bk-content">
            <a href="{{ route('booking.villas') }}" class="bk-back">&larr; Back to villas</a>
            <h1 class="bk-title">Make it yours</h1>
            <p class="bk-lead">Add a package or pick individual experiences for your stay. Everything here is optional &mdash; you can also book experiences at the resort.</p>

            @include('partials.booking-errors')

            <div class="bk-section-head">
                <h2 class="bk-section-title">Packages</h2>
                <span class="bk-note">Choose one &middot; price per stay</span>
            </div>

            <div class="bk-packages">
                @foreach ($packages as $package)
                    @php
                        $isAdded = (int) $selectedPackage === $package->package_id;
                        $inclusions = array_filter(array_map('trim', explode("\n", $package->inclusions_details)));
                    @endphp
                    <div class="bk-package {{ $isAdded ? 'is-added' : '' }}"
                         data-package-id="{{ $package->package_id }}"
                         data-name="{{ $package->package_name }}"
                         data-price="{{ (float) $package->price }}"
                         data-max-guests="{{ $package->max_guests }}"
                         data-inclusions="{{ implode('|', $inclusions) }}">
                        <div class="bk-package-photo bk-photo" style="background-image: url('{{ asset($package->image_path) }}');"></div>
                        <div class="bk-package-body">
                            <h3 class="bk-package-name">{{ $package->package_name }}</h3>
                            <p class="bk-package-desc">{{ $package->description }}</p>
                            <p class="bk-eyebrow">Inclusions</p>
                            <ul class="bk-checklist">
                                @foreach ($inclusions as $inclusion)
                                    <li>{{ $inclusion }}</li>
                                @endforeach
                            </ul>
                            <p class="bk-package-price">&#8369;{{ number_format($package->price) }}</p>
                            <button type="button" class="bk-btn bk-btn-outline bk-btn-block bk-package-toggle">
                                {!! $isAdded ? 'Added &#10003;' : 'Add package' !!}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bk-section-head">
                <h2 class="bk-section-title">Experiences</h2>
                <span class="bk-note">Priced per guest or per item &middot; your group: {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</span>
            </div>

            <div class="bk-experiences">
                @foreach ($experiences as $experience)
                    @php
                        $quantity = $chosen[$experience->amenity_id] ?? 0;
                        $suggested = (int) ceil($guests / max(1, $experience->guests_per_unit));
                        if ($experience->unit_label === 'session') {
                            $hint = '1 person per session';
                        } elseif ($experience->unit_label === 'couple') {
                            $hint = '1 couple = 2 guests';
                        } elseif ($experience->guests_per_unit > 1) {
                            $hint = $experience->guests_per_unit . ' guests per ' . $experience->unit_label;
                        } else {
                            $hint = 'Whole group (' . $guests . ')';
                        }
                    @endphp
                    <div class="bk-experience"
                         data-amenity-id="{{ $experience->amenity_id }}"
                         data-name="{{ $experience->amenity_name }}"
                         data-price="{{ (float) $experience->price_per_use }}">
                        <div class="bk-experience-photo bk-photo" style="background-image: url('{{ asset($experience->image_path) }}');"></div>
                        <div class="bk-experience-info">
                            <h3 class="bk-experience-name">{{ $experience->amenity_name }}</h3>
                            <p class="bk-experience-desc">{{ $experience->description }}</p>
                            <p class="bk-experience-price">&#8369;{{ number_format($experience->price_per_use) }} <span>/ {{ $experience->unit_label }}</span></p>
                        </div>
                        <div class="bk-experience-qty">
                            <label class="bk-eyebrow" for="experience-{{ $experience->amenity_id }}">{{ $experience->counter_label }}</label>
                            <div class="bk-stepper">
                                <button type="button" class="bk-stepper-btn" data-step="-1" aria-label="Fewer">&minus;</button>
                                <input type="number" id="experience-{{ $experience->amenity_id }}"
                                       name="experiences[{{ $experience->amenity_id }}]"
                                       value="{{ $quantity }}" min="0" max="50" readonly>
                                <button type="button" class="bk-stepper-btn" data-step="1" aria-label="More">+</button>
                            </div>
                            <button type="button" class="bk-hint" data-suggested="{{ $suggested }}">{{ $hint }}</button>
                        </div>
                        <div class="bk-experience-subtotal">&mdash;</div>
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="bk-summary">
            <div class="bk-summary-head">
                <h2>Your Reservation</h2>
                <span id="summary-count">1 item</span>
            </div>

            <div class="bk-summary-dates">
                <div><span class="bk-eyebrow">Check-in</span>{{ \Carbon\Carbon::parse($booking['check_in_date'])->format('D, M j') }}</div>
                <div><span class="bk-eyebrow">Check-out</span>{{ \Carbon\Carbon::parse($booking['check_out_date'])->format('D, M j') }}</div>
                <div><span class="bk-eyebrow">Guests</span>{{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</div>
            </div>

            <div class="bk-summary-block">
                <div class="bk-summary-label">
                    <span>01 | Villa</span>
                    <a href="{{ route('booking.villas') }}">Change</a>
                </div>
                <div class="bk-summary-villa">
                    <div class="bk-summary-thumb bk-photo" style="background-image: url('{{ asset($villa->image_path) }}');"></div>
                    <div>
                        <p class="bk-summary-villa-name">{{ $villa->accommodation_name }}</p>
                        <p class="bk-eyebrow">{{ $villa->villa_type }}</p>
                    </div>
                </div>
                <div class="bk-summary-line">
                    <span>&#8369;{{ number_format($villa->price_per_night) }} x {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                    <span>&#8369;{{ number_format($summary['villaTotal']) }}</span>
                </div>
            </div>

            <div class="bk-summary-block" id="summary-package" hidden></div>
            <div class="bk-summary-block" id="summary-experiences" hidden></div>

            <div class="bk-summary-totals">
                <div class="bk-summary-line"><span>Villa</span><span>&#8369;{{ number_format($summary['villaTotal']) }}</span></div>
                <div class="bk-summary-line"><span>Package</span><span id="total-package">&#8369;0</span></div>
                <div class="bk-summary-line"><span>Experiences</span><span id="total-experiences">&#8369;0</span></div>
            </div>

            <div class="bk-summary-grand" data-villa-total="{{ $summary['villaTotal'] }}">
                <div>
                    <span class="bk-summary-grand-label">Total</span>
                    <span class="bk-note">Taxes &amp; fees at checkout</span>
                </div>
                <span class="bk-price" id="total-grand">&#8369;{{ number_format($summary['villaTotal']) }}</span>
            </div>

            <button type="submit" class="bk-btn bk-btn-dark bk-btn-block bk-summary-cta">Continue to guest details &rarr;</button>
        </aside>
    </form>

    @include('partials.site-footer')

    <script src="{{ asset('js/experiences.js') }}"></script>
</body>
</html>
