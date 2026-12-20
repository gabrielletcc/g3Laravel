{{-- Booking step 2: choose a villa. --}}
@extends('customer.layouts.app')

@section('title', 'Choose Your Villa')

@php
    $checkIn = \Carbon\Carbon::parse($booking['check_in_date']);
    $checkOut = \Carbon\Carbon::parse($booking['check_out_date']);
    $stayLabel = $checkIn->format('M j') . ' – ' . $checkOut->format('M j, Y');
    $nightsLabel = $nights . ' ' . ($nights === 1 ? 'night' : 'nights');
    $guestsLabel = $guests . ' ' . ($guests === 1 ? 'guest' : 'guests');
@endphp

@section('content')
    @include('customer.partials.booking-steps', ['step' => 2])

    <div class="cl-searchbar">
        <form class="cl-container cl-searchbar-form" action="{{ route('booking.villas') }}" method="GET">
            <div class="cl-field">
                <label for="check_in_date" class="cl-label">Check-in &mdash; Check-out</label>
                <div class="cl-input cl-range">
                    <input type="date" id="check_in_date" name="check_in_date"
                           value="{{ $booking['check_in_date'] }}" aria-label="Check-in date" required>
                    <span class="cl-range-arrow" aria-hidden="true">&rarr;</span>
                    <input type="date" id="check_out_date" name="check_out_date"
                           value="{{ $booking['check_out_date'] }}" aria-label="Check-out date" required>
                </div>
            </div>

            @include('customer.partials.guest-picker', [
                'rooms' => $booking['rooms'],
                'adults' => $booking['adults'],
                'children' => $booking['children'],
            ])

            <input type="hidden" name="sort" value="{{ $sort }}">
            <button type="submit" class="cl-btn cl-btn--sand">Update search</button>
        </form>
    </div>

    <div class="cl-booking-body">
        <div class="cl-container">
            @include('customer.partials.booking-errors')

            <div class="cl-heading-row">
                <div>
                    <h1 class="cl-page-title">Choose your villa</h1>
                    <p class="cl-muted">
                        {{ $villas->count() }} of {{ $totalVillas }} villas available for {{ $guestsLabel }}
                        &middot; {{ $stayLabel }} &middot; {{ $nightsLabel }}
                    </p>
                </div>

                <div class="cl-segmented" role="group" aria-label="Sort villas">
                    @foreach (['recommended' => 'Recommended', 'price' => 'Price', 'capacity' => 'Capacity'] as $key => $label)
                        <a href="{{ route('booking.villas', ['sort' => $key]) }}"
                           class="{{ $sort === $key ? 'is-active' : '' }}"
                           @if ($sort === $key) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="cl-villa-cards">
                @forelse ($villas as $villa)
                    @php
                        $isSelected = $selected && $selected->accommodation_id === $villa->accommodation_id;
                    @endphp
                    <article class="cl-villa-card {{ $isSelected ? 'is-selected' : '' }}">
                        <div class="cl-villa-card-media">
                            @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa->accommodation_name) . '.jpg', 'alt' => $villa->accommodation_name])
                            <span class="cl-index">{{ str_pad($villa->accommodation_id, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="cl-villa-card-info">
                            <p class="cl-eyebrow">{{ $villa->category }}</p>
                            <h2 class="cl-villa-name">{{ $villa->accommodation_name }}</h2>
                            <p class="cl-body-text">{{ $villa->description }}</p>
                            <ul class="cl-inline-facts">
                                <li>{{ $villa->size_sqm }} sqm</li>
                                <li>{{ $villa->bed_setup }}</li>
                                <li>
                                    @if ($villa->min_guests < $villa->capacity)
                                        {{ $villa->min_guests }}&ndash;{{ $villa->capacity }} guests
                                    @else
                                        {{ $villa->capacity }} guests
                                    @endif
                                </li>
                            </ul>
                            <details class="cl-details">
                                <summary>Villa details</summary>
                                <p class="cl-muted">{{ $villa->villa_type }}</p>
                                <ul class="cl-checklist">
                                    @foreach (explode(',', (string) $villa->highlights) as $highlight)
                                        @if (trim($highlight) !== '')
                                            <li>{{ trim($highlight) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </details>
                        </div>

                        <div class="cl-villa-card-price">
                            <p class="cl-eyebrow">&#8369;{{ number_format($villa->price_per_night) }} / night</p>
                            <p class="cl-price">&#8369;{{ number_format($villa->price_per_night * $nights) }}</p>
                            <p class="cl-note">Total for {{ $nightsLabel }} &middot; taxes &amp; fees at checkout</p>

                            <form action="{{ route('booking.select-villa') }}" method="POST"
                                  data-confirm="Choose {{ $villa->accommodation_name }}?"
                                  data-confirm-text="₱{{ number_format($villa->price_per_night * $nights) }} for {{ $nightsLabel }}.{{ $selected ? ' This replaces ' . $selected->accommodation_name . ' in your booking.' : '' }}"
                                  data-confirm-ok="Choose villa">
                                @csrf
                                <input type="hidden" name="accommodation_id" value="{{ $villa->accommodation_id }}">
                                <input type="hidden" name="sort" value="{{ $sort }}">
                                @if ($isSelected)
                                    <button type="submit" class="cl-btn cl-btn--ink cl-btn--block" disabled>Selected &#10003;</button>
                                @else
                                    <button type="submit" class="cl-btn cl-btn--sea cl-btn--block">Select villa</button>
                                @endif
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="cl-empty">
                        @if ($fitting > 0)
                            <p class="cl-display cl-display--sm">Every villa for {{ $guestsLabel }} is booked on these dates.</p>
                            <p class="cl-muted">Try other dates, or contact us at <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a> and we’ll help you find a stay.</p>
                        @else
                            <p class="cl-display cl-display--sm">No single villa fits {{ $guestsLabel }}.</p>
                            <p class="cl-muted">Try fewer guests, or contact us at <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a> for a group booking.</p>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @if ($selected)
        <div class="cl-selection-bar">
            <div class="cl-container cl-selection-inner">
                <div class="cl-selection-info">
                    <span class="cl-selection-name">{{ $selected->accommodation_name }}</span>
                    <span>{{ $stayLabel }} &middot; {{ $nightsLabel }} &middot; {{ $guestsLabel }}</span>
                </div>
                <div class="cl-selection-total">
                    <span class="cl-eyebrow cl-eyebrow--light">Villa total</span>
                    <span class="cl-selection-price">&#8369;{{ number_format($selected->price_per_night * $nights) }}</span>
                </div>
                <a href="{{ route('booking.experiences') }}" class="cl-btn cl-btn--sand">Continue to experiences &rarr;</a>
            </div>
        </div>
    @elseif ($recommended)
        @php
            $pickLabel = [
                'recommended' => 'Recommended for',
                'price' => 'Best price for',
                'capacity' => 'Most space for',
            ][$sort] . ' ' . $guestsLabel;
        @endphp
        <div class="cl-selection-bar cl-selection-bar--suggest" aria-label="{{ $pickLabel }}">
            <div class="cl-container cl-selection-inner">
                <div class="cl-selection-info">
                    <span class="cl-eyebrow cl-eyebrow--light">{{ $pickLabel }}</span>
                    <span class="cl-selection-name">{{ $recommended->accommodation_name }}</span>
                    <span>Sleeps {{ $recommended->capacity }} &middot; &#8369;{{ number_format($recommended->price_per_night) }} / night &middot; {{ $nightsLabel }}</span>
                </div>
                <div class="cl-selection-total">
                    <span class="cl-eyebrow cl-eyebrow--light">Villa total</span>
                    <span class="cl-selection-price">&#8369;{{ number_format($recommended->price_per_night * $nights) }}</span>
                </div>
                <form action="{{ route('booking.select-villa') }}" method="POST">
                    @csrf
                    <input type="hidden" name="accommodation_id" value="{{ $recommended->accommodation_id }}">
                    <input type="hidden" name="sort" value="{{ $sort }}">
                    <button type="submit" class="cl-btn cl-btn--sand">Select this villa</button>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/search.js') }}"></script>
@endpush
