{{-- Home page. --}}
@extends('customer.layouts.app')

@section('body-class', 'cl-page-home')

@section('content')
    <section class="cl-hero cl-hero--tall cl-hero--has-card">
        @include('customer.partials.photo', ['src' => 'hero/home.jpg', 'alt' => '', 'class' => 'cl-hero-media', 'dark' => true, 'eager' => true])
        <div class="cl-hero-content">
            <p class="cl-eyebrow cl-eyebrow--light">Nasugbu, Batangas</p>
            <h1 class="cl-hero-title">Rest, Restore,<br>and Reconnect</h1>
            <p class="cl-hero-sub">A quiet sanctuary on the Batangas coast, where every evening ends under the moon.</p>
        </div>
    </section>

    <div class="cl-container cl-hero-overlap">
        @include('customer.partials.search-card')
    </div>

    <section class="cl-section cl-intro">
        <div class="cl-container cl-narrow">
            @include('customer.partials.logo', ['full' => true, 'class' => 'cl-intro-mark'])
            <p class="cl-eyebrow">Welcome to Casa de Luna</p>
            <h2 class="cl-display">A soft reset from the everyday</h2>
            <div class="cl-ornament" aria-hidden="true"></div>
            <p class="cl-lead">Casa de Luna is a serene sanctuary designed for those seeking comfort, quiet luxury, and a soft reset from the everyday. Nestled in a peaceful setting, our resort draws inspiration from the natural rhythm and calm of the night sky&mdash;a haven where time slows down and genuine relaxation takes center stage.</p>
            <p class="cl-lead">Founded on the idea of simple elegance, Casa de Luna blends thoughtful architectural details with warm, attentive hospitality. Whether you are unwinding by the pool under a blanket of stars, sharing a quiet evening on your private terrace, or simply listening to the gentle hum of nature, every corner is crafted to make you feel completely at home.</p>
            <p class="cl-signoff">Your moonlit escape awaits.</p>
        </div>
    </section>

    @if ($villas->isNotEmpty())
        <section class="cl-section cl-section--sea" aria-roledescription="carousel" aria-label="Villas">
            <div class="cl-container">
                <div class="cl-section-head cl-section-head--center">
                    <p class="cl-eyebrow cl-eyebrow--ink">The collection</p>
                    <h2 class="cl-display">Villas</h2>
                </div>

                <div class="cl-carousel" id="villa-carousel">
                    @foreach ($villas as $villa)
                        <article class="cl-slide {{ $loop->first ? 'is-active' : '' }}" aria-roledescription="slide"
                                 aria-label="{{ $loop->iteration }} of {{ $villas->count() }}" @unless ($loop->first) hidden @endunless>
                            <div class="cl-slide-text">
                                <p class="cl-eyebrow">{{ $villa->category }}</p>
                                <h3 class="cl-slide-name">{{ $villa->accommodation_name }}</h3>
                                <p class="cl-slide-facts">{{ $villa->bed_setup }} <span aria-hidden="true">&middot;</span> {{ $villa->capacity }} Guests <span aria-hidden="true">&middot;</span> {{ $villa->size_sqm }} sqm</p>
                                <p class="cl-slide-desc">{{ $villa->overview }}</p>
                                <div class="cl-actions">
                                    <a href="{{ route('villas.index') }}#villa-{{ $villa->accommodation_id }}" class="cl-btn cl-btn--outline">View villa</a>
                                    <a href="{{ route('booking.search', ['villa' => $villa->accommodation_id]) }}" class="cl-btn cl-btn--ink">Book now</a>
                                </div>
                            </div>
                            @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa->accommodation_name) . '.jpg', 'alt' => $villa->accommodation_name, 'class' => 'cl-slide-media'])
                        </article>
                    @endforeach
                    <div class="cl-carousel-progress" aria-hidden="true"><span></span></div>
                </div>

                <div class="cl-dots" role="tablist" aria-label="Choose a villa">
                    @foreach ($villas as $villa)
                        <button type="button" class="cl-dot {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}"
                                role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Show {{ $villa->accommodation_name }}"></button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="cl-section">
        <div class="cl-container">
            <div class="cl-section-head cl-section-head--center">
                <p class="cl-eyebrow">At a glance</p>
                <h2 class="cl-display">Made for slow days</h2>
            </div>
            <div class="cl-glance">
                <div class="cl-glance-item">
                    <span class="cl-glance-num">{{ str_pad($villas->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>Sanctuary villa types</h3>
                    <p>Private pools, garden sun terraces, and expansive suites.</p>
                </div>
                <div class="cl-glance-item">
                    <span class="cl-glance-num">2.5h</span>
                    <h3>From Manila</h3>
                    <p>Nestled along the quiet coast of Nasugbu, Batangas.</p>
                </div>
                <div class="cl-glance-item">
                    <span class="cl-glance-num">24/7</span>
                    <h3>Dedicated butler service</h3>
                    <p>Tailored hospitality and personalized concierges.</p>
                </div>
                <div class="cl-glance-item">
                    <span class="cl-glance-num">100%</span>
                    <h3>Eco-conscious sanctuary</h3>
                    <p>Sustainably built, solar-assisted, and single-use plastic-free.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cl-contact">
        <iframe class="cl-contact-map" title="Map to Casa de Luna in Nasugbu, Batangas" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=Nasugbu%2C%20Batangas&z=12&output=embed"></iframe>
        <div class="cl-contact-info">
            <p class="cl-eyebrow cl-eyebrow--light">Find us</p>
            <h2 class="cl-display cl-display--light">Get in touch</h2>
            <address>
                Casa de Luna Resort &amp; Spa<br>
                Sitio Maligaya, Barangay Calayo, Nasugbu,<br>
                Batangas, 4231 Philippines
            </address>
            <p class="cl-contact-lines">
                <a href="tel:+639175552862">+63 917 555 2862</a><br>
                <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a>
            </p>
            <a href="https://www.google.com/maps/search/?api=1&query=Nasugbu%2C%20Batangas" target="_blank" rel="noopener" class="cl-link cl-link--light">Find us on the map &rarr;</a>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/search.js') }}"></script>
    <script src="{{ asset('js/customer/home.js') }}"></script>
@endpush
