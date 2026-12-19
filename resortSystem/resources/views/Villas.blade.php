<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
</head>
<body class="bk-page pg-page">
    @include('partials.site-header')

    <section class="pg-hero pg-hero-villas">
        <h1>Villas</h1>
        <p>Designed as private sanctuaries of space and light, our villas combine sleek modern aesthetics with natural textures to create an atmosphere of understated luxury. Each villa features open-concept living areas, private outdoor terraces, and floor-to-ceiling windows that capture the changing light from dawn to dusk.</p>
    </section>

    <main class="pg-villas">
        @foreach ($villas as $villa)
            <article class="pg-villa" id="villa-{{ $villa->accommodation_id }}">
                <div class="pg-villa-text">
                    <p class="bk-eyebrow">{{ $villa->category }}</p>
                    <h2 class="pg-villa-name">{{ $villa->accommodation_name }}</h2>
                    <p class="pg-villa-desc">{{ $villa->overview }}</p>

                    <dl class="pg-villa-facts">
                        <div>
                            <dt class="bk-eyebrow">Room size</dt>
                            <dd>{{ $villa->size_sqm }} sqm</dd>
                        </div>
                        <div>
                            <dt class="bk-eyebrow">Bed</dt>
                            <dd>{{ $villa->bed_setup }}</dd>
                        </div>
                        <div>
                            <dt class="bk-eyebrow">Capacity</dt>
                            <dd>
                                @if ($villa->min_guests < $villa->capacity)
                                    {{ $villa->min_guests }}-{{ $villa->capacity }} Guests
                                @else
                                    {{ $villa->capacity }} Guests
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <p class="bk-eyebrow">Starting rate</p>
                    <p class="pg-villa-rate">&#8369;{{ number_format($villa->price_per_night) }} <span>/ night</span></p>

                    <div class="pg-slide-actions">
                        <a href="{{ asset($villa->image_path) }}" target="_blank" rel="noopener" class="bk-btn bk-btn-outline">
                            <span aria-hidden="true">&#9638;</span> View photos
                        </a>
                        <a href="{{ route('booking.search', ['villa' => $villa->accommodation_id]) }}" class="bk-btn bk-btn-teal">Select villa</a>
                    </div>
                </div>
                <div class="pg-villa-photo bk-photo" style="background-image: url('{{ asset($villa->image_path) }}');"></div>
            </article>
        @endforeach
    </main>

    @include('partials.site-footer')
</body>
</html>
