@php
    $facilities = [
        'Spa' => '<path d="M24 34c-6-4-9-9-9-15 4 2 7 5 9 9 2-4 5-7 9-9 0 6-3 11-9 15z"/><path d="M24 34c-4-6-4-13 0-20 4 7 4 14 0 20z"/><path d="M6 26c4 0 8 3 12 7M42 26c-4 0-8 3-12 7"/><path d="M8 36h32"/>',
        'Bar' => '<path d="M12 10h22L23 24z"/><path d="M23 24v14M16 40h14"/><circle cx="33" cy="8" r="3"/>',
        'Venues' => '<path d="M10 40V18l14-10 14 10v22"/><path d="M16 40V24h16v16"/><path d="M20 24v16M24 24v16M28 24v16"/><path d="M6 40h36"/>',
        'Game Room' => '<rect x="8" y="16" width="32" height="18" rx="9"/><path d="M15 25h6M18 22v6"/><circle cx="30" cy="23" r="1.5"/><circle cx="34" cy="27" r="1.5"/><path d="M24 16v-6h4"/>',
        'Playground' => '<path d="M8 40V24l6-6 6 6v16"/><path d="M20 40V30h10v10"/><path d="M30 40V22l6-6 6 6v18"/><path d="M4 40h40"/>',
        'Sun Lounge' => '<path d="M12 22c0 9 5 16 12 16s12-7 12-16z"/><path d="M12 22h24"/><path d="M24 22V8M24 8c-4 0-7 2-8 5M24 8c4 0 7 2 8 5"/><path d="M33 22l5-12"/>',
        'Swimming Pool' => '<circle cx="34" cy="14" r="3"/><path d="M10 26l10-8 6 6 6-4"/><path d="M4 34c4 0 4-3 8-3s4 3 8 3 4-3 8-3 4 3 8 3 4-3 8-3"/><path d="M4 41c4 0 4-3 8-3s4 3 8 3 4-3 8-3 4 3 8 3 4-3 8-3"/>',
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experiences</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
</head>
<body class="bk-page pg-page">
    @include('partials.site-header')

    <section class="pg-hero pg-hero-experiences">
        <h1>Experiences</h1>
    </section>

    <section class="pg-experiences-intro">
        <p>At Casa de Luna, experiences are crafted around the restorative rhythm of nature and the quiet charm of the night sky. From invigorating morning ocean breezes to tranquil evening rituals under the stars, each activity is designed to help you slow down, re-center, and create lasting memories along the Batangas coast.</p>
    </section>

    <section class="pg-facilities" aria-label="Facilities">
        @foreach ($facilities as $name => $icon)
            <div class="pg-facility">
                <svg viewBox="0 0 48 48" aria-hidden="true">{!! $icon !!}</svg>
                <span>{{ $name }}</span>
            </div>
        @endforeach
    </section>

    <main class="pg-experience-grid">
        @foreach ($experiences as $experience)
            <article class="pg-experience">
                <div class="pg-experience-photo bk-photo" style="background-image: url('{{ asset($experience->image_path) }}');"></div>
                <div class="pg-experience-body">
                    <h2>{{ $experience->amenity_name }}</h2>
                    <p>{{ $experience->overview }}</p>
                </div>
            </article>
        @endforeach
    </main>

    @include('partials.site-footer')
</body>
</html>
