{{-- Booking step 3: package and add-ons. --}}
@extends('customer.layouts.app')

@section('title', 'Packages & Experiences')

@php
    $villa = $summary['villa'];
    $guests = $summary['guests'];
    $nights = $summary['nights'];
    $selectedPackage = $booking['package_id'] ?? null;
    $chosen = $booking['experiences'] ?? [];
@endphp

@section('content')
    @include('customer.partials.booking-steps', ['step' => 3])

    <div class="cl-booking-body">
        <form id="experiences-form" class="cl-container cl-checkout" action="{{ route('booking.save-experiences') }}" method="POST"
              data-confirm="Continue to guest details?"
              data-confirm-text="Your package and experience choices will be saved to this booking. You can still come back and change them."
              data-confirm-ok="Continue">
            @csrf
            <input type="hidden" name="package_id" id="package_id" value="{{ $selectedPackage }}">

            <div class="cl-checkout-main">
                <a href="{{ route('booking.villas') }}" class="cl-back">&larr; Back to villas</a>
                <h1 class="cl-page-title">Make it yours</h1>
                <p class="cl-muted cl-page-lead">Add a package or pick individual experiences for your stay. Everything here is optional &mdash; you can also book experiences at the resort.</p>

                @include('customer.partials.booking-errors')

                <div class="cl-subhead">
                    <h2 class="cl-subhead-title">Packages</h2>
                    <span class="cl-note">Choose one &middot; price per stay</span>
                </div>

                <div class="cl-packages">
                    @foreach ($packages as $package)
                        @php
                            $isAdded = (int) $selectedPackage === $package->package_id;
                            $inclusions = array_filter(array_map('trim', explode("\n", (string) $package->inclusions_details)));
                        @endphp
                        <div class="cl-package {{ $isAdded ? 'is-added' : '' }}"
                             data-package-id="{{ $package->package_id }}"
                             data-name="{{ $package->package_name }}"
                             data-price="{{ (float) $package->price }}"
                             data-max-guests="{{ $package->max_guests }}"
                             data-inclusions="{{ implode('|', $inclusions) }}">
                            @include('customer.partials.photo', ['src' => 'packages/' . Str::slug($package->package_name) . '.jpg', 'alt' => $package->package_name, 'class' => 'cl-package-media'])
                            <div class="cl-package-body">
                                <h3 class="cl-card-title">{{ $package->package_name }}</h3>
                                <p class="cl-body-text cl-body-text--sm">{{ $package->description }}</p>
                                <p class="cl-eyebrow">Inclusions</p>
                                <ul class="cl-checklist">
                                    @foreach ($inclusions as $inclusion)
                                        <li>{{ $inclusion }}</li>
                                    @endforeach
                                </ul>
                                <p class="cl-package-price">&#8369;{{ number_format($package->price) }}</p>
                                <button type="button" class="cl-btn cl-btn--outline cl-btn--block cl-package-toggle" aria-pressed="{{ $isAdded ? 'true' : 'false' }}">
                                    {!! $isAdded ? 'Added &#10003;' : 'Add package' !!}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="cl-subhead">
                    <h2 class="cl-subhead-title">Experiences</h2>
                    <span class="cl-note">Priced per guest or per item &middot; your group: {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</span>
                </div>

                <div class="cl-exp-list">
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
                        <div class="cl-exp"
                             data-amenity-id="{{ $experience->amenity_id }}"
                             data-name="{{ $experience->amenity_name }}"
                             data-price="{{ (float) $experience->price_per_use }}">
                            @include('customer.partials.photo', ['src' => 'experiences/' . Str::slug($experience->amenity_name) . '.jpg', 'alt' => '', 'class' => 'cl-exp-media'])
                            <div class="cl-exp-info">
                                <h3 class="cl-exp-name">{{ $experience->amenity_name }}</h3>
                                <p class="cl-muted cl-body-text--sm">{{ $experience->description }}</p>
                                <p class="cl-exp-price">&#8369;{{ number_format($experience->price_per_use) }} <span>/ {{ $experience->unit_label }}</span></p>
                            </div>
                            <div class="cl-exp-qty">
                                <label class="cl-eyebrow" for="experience-{{ $experience->amenity_id }}">{{ $experience->counter_label }}</label>
                                <div class="cl-stepper">
                                    <button type="button" class="cl-stepper-btn" data-step="-1" aria-label="Fewer {{ $experience->amenity_name }}">&minus;</button>
                                    <input type="number" id="experience-{{ $experience->amenity_id }}"
                                           name="experiences[{{ $experience->amenity_id }}]"
                                           value="{{ $quantity }}" min="0" max="50" readonly>
                                    <button type="button" class="cl-stepper-btn" data-step="1" aria-label="More {{ $experience->amenity_name }}">+</button>
                                </div>
                                <button type="button" class="cl-hint" data-suggested="{{ $suggested }}">{{ $hint }}</button>
                            </div>
                            <div class="cl-exp-subtotal" aria-live="polite">&mdash;</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="cl-summary" aria-label="Your reservation">
                <div class="cl-summary-head">
                    <h2>Your Reservation</h2>
                    <span id="summary-count">1 item</span>
                </div>

                <dl class="cl-summary-dates">
                    <div><dt>Check-in</dt><dd>{{ \Carbon\Carbon::parse($booking['check_in_date'])->format('D, M j') }}</dd></div>
                    <div><dt>Check-out</dt><dd>{{ \Carbon\Carbon::parse($booking['check_out_date'])->format('D, M j') }}</dd></div>
                    <div><dt>Guests</dt><dd>{{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</dd></div>
                </dl>

                <div class="cl-summary-block">
                    <div class="cl-summary-label">
                        <span>01 | Villa</span>
                        <a href="{{ route('booking.villas') }}">Change</a>
                    </div>
                    <div class="cl-summary-villa">
                        @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa->accommodation_name) . '.jpg', 'alt' => '', 'class' => 'cl-summary-thumb'])
                        <div>
                            <p class="cl-summary-villa-name">{{ $villa->accommodation_name }}</p>
                            <p class="cl-eyebrow">{{ $villa->villa_type }}</p>
                        </div>
                    </div>
                    <div class="cl-summary-line">
                        <span>&#8369;{{ number_format($villa->price_per_night) }} &times; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                        <span>&#8369;{{ number_format($summary['villaTotal']) }}</span>
                    </div>
                </div>

                <div class="cl-summary-block" id="summary-package" hidden></div>
                <div class="cl-summary-block" id="summary-experiences" hidden></div>

                <div class="cl-summary-totals">
                    <div class="cl-summary-line"><span>Villa</span><span>&#8369;{{ number_format($summary['villaTotal']) }}</span></div>
                    <div class="cl-summary-line"><span>Package</span><span id="total-package">&#8369;0</span></div>
                    <div class="cl-summary-line"><span>Experiences</span><span id="total-experiences">&#8369;0</span></div>
                </div>

                <div class="cl-summary-grand" data-villa-total="{{ $summary['villaTotal'] }}">
                    <div>
                        <span class="cl-summary-grand-label">Total</span>
                        <span class="cl-note">Taxes &amp; fees at checkout</span>
                    </div>
                    <span class="cl-price" id="total-grand">&#8369;{{ number_format($summary['villaTotal']) }}</span>
                </div>

                <div class="cl-summary-cta">
                    <button type="submit" class="cl-btn cl-btn--ink cl-btn--block">Continue to guest details &rarr;</button>
                </div>
            </aside>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/experiences.js') }}"></script>
@endpush
