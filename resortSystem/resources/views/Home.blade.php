<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa de Luna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bookwithus.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
</head>
<body class="bk-page pg-page">
    @include('partials.site-header')

    <section class="pg-hero pg-hero-home">
        <h1>Rest, Restore, and Reconnect</h1>
        @include('partials.search-card')
    </section>

    <section class="pg-intro">
        <div class="pg-intro-logo">
            <span class="site-footer-mark">C</span>
            <span class="site-footer-name">Casa de Luna</span>
        </div>
        <p>Welcome to Casa de Luna, a serene sanctuary designed for those seeking comfort, quiet luxury, and a soft reset from the everyday. Nestled in a peaceful setting, our resort draws inspiration from the natural rhythm and calm of the night sky&mdash;offering a haven where time slows down and genuine relaxation takes center stage.</p>
        <p>Founded on the idea of simple elegance, Casa de Luna blends thoughtful architectural details with warm, attentive hospitality. Whether you are unwinding by the pool under a blanket of stars, sharing a quiet evening on your private terrace, or simply listening to the gentle hum of nature, every corner of the property is crafted to make you feel completely at home.</p>
        <p class="pg-intro-close">Step into a space where modern comfort meets timeless tranquility. Your moonlit escape awaits.</p>
    </section>

    <section class="pg-carousel-section" aria-roledescription="carousel" aria-label="Villas">
        <h2 class="pg-section-title">Villas</h2>
        <div class="pg-carousel" id="villa-carousel">
            @foreach ($villas as $villa)
                <article class="pg-slide {{ $loop->first ? 'is-active' : '' }}" aria-roledescription="slide"
                         aria-label="{{ $loop->iteration }} of {{ $villas->count() }}" @unless ($loop->first) hidden @endunless>
                    <div class="pg-slide-text">
                        <h3>{{ $villa->accommodation_name }}</h3>
                        <p class="pg-slide-category">{{ $villa->category }}</p>
                        <p class="pg-slide-facts">{{ $villa->bed_setup }} | {{ $villa->capacity }} Guests</p>
                        <p class="pg-slide-desc">{{ $villa->overview }}</p>
                        <div class="pg-slide-actions">
                            <a href="{{ route('villas.index') }}#villa-{{ $villa->accommodation_id }}" class="bk-btn bk-btn-outline">View villa</a>
                            <a href="{{ route('booking.search', ['villa' => $villa->accommodation_id]) }}" class="bk-btn bk-btn-teal">Book now</a>
                        </div>
                    </div>
                    <div class="pg-slide-photo bk-photo" style="background-image: url('{{ asset($villa->image_path) }}');"></div>
                </article>
            @endforeach
        </div>
        <div class="pg-dots" role="tablist">
            @foreach ($villas as $villa)
                <button type="button" class="pg-dot {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}"
                        role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        aria-label="Show {{ $villa->accommodation_name }}"></button>
            @endforeach
        </div>
    </section>

    <section class="pg-glance">
        <h2 class="pg-glance-title">At a Glance</h2>
        <div class="pg-glance-grid">
            <div>
                <h3>{{ $villas->count() }} Sanctuary Villa Types</h3>
                <p>Private pools, garden sun terraces, and expansive suites</p>
            </div>
            <div>
                <h3>2.5 Hours from Manila</h3>
                <p>Nestled along the quiet coast of Nasugbu, Batangas</p>
            </div>
            <div>
                <h3>24/7 Dedicated Butler Service</h3>
                <p>Tailored hospitality and personalized concierges</p>
            </div>
            <div>
                <h3>100% Eco-Conscious Sanctuary</h3>
                <p>Sustainably built, solar-assisted, and single-use plastic-free</p>
            </div>
        </div>
    </section>

    <section class="pg-contact">
        <iframe class="pg-map" title="Map to Casa de Luna in Nasugbu, Batangas" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=Nasugbu%2C%20Batangas&z=12&output=embed"></iframe>
        <div class="pg-contact-info">
            <h2>Get in Touch</h2>
            <address>
                Casa de Luna Resort &amp; Spa<br>
                Sitio Maligaya, Barangay Calayo, Nasugbu,<br>
                Batangas, 4231 Philippines
            </address>
            <p>
                <a href="tel:+639175552862">+63 917 555 2862</a><br>
                <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a>
            </p>
            <a href="https://www.google.com/maps/search/?api=1&query=Nasugbu%2C%20Batangas" target="_blank" rel="noopener" class="pg-map-link">Find Us on the Map &rarr;</a>
        </div>
    </section>

    @include('partials.site-footer')

    <script src="{{ asset('js/bookwithus.js') }}"></script>
    <script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
