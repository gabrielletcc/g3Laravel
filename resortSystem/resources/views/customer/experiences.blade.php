{{-- Experiences page. --}}
@extends('customer.layouts.app')

@section('title', 'Experiences')

@php
    // Icon files live in public/images/customer/facilities/<slug>.png
    $facilities = ['Spa', 'Bar', 'Venues', 'Game Room', 'Playground', 'Sun Lounge', 'Swimming Pool'];
@endphp

@section('content')
    <section class="cl-hero" id="expHero">
        @include('customer.partials.photo', ['src' => 'hero/experiences.jpg', 'alt' => '', 'class' => 'cl-hero-media', 'dark' => true, 'eager' => true])
        <div class="cl-hero-content">
            <p class="cl-eyebrow cl-eyebrow--light">Days &amp; nights</p>
            <h1 class="cl-hero-title">Experiences</h1>
            <p class="cl-hero-sub">Crafted around the restorative rhythm of nature and the quiet charm of the night sky.</p>
        </div>
    </section>

    <section class="cl-section cl-exp-intro">
        <div class="cl-container cl-narrow cl-center">
            <p class="cl-lead">From invigorating morning ocean breezes to tranquil evening rituals under the stars, each activity is designed to help you slow down, re-center, and create lasting memories along the Batangas coast.</p>
            <div class="cl-ornament" aria-hidden="true"></div>
            <h2 class="cl-eyebrow" id="facilities-title">On the property</h2>
        </div>

        <div class="cl-container">
            <ul class="cl-facilities" aria-labelledby="facilities-title">
                @foreach ($facilities as $name)
                    <li class="cl-facility" data-reveal="repeat" style="--reveal-delay: {{ number_format($loop->index * 0.08, 2) }}s">
                        <span class="cl-facility-ring">
                            <span class="cl-facility-icon" style="--icon: url('{{ asset('images/customer/facilities/' . Str::slug($name) . '.png') }}')" aria-hidden="true"></span>
                        </span>
                        <span class="cl-facility-name">{{ $name }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="cl-section cl-section--cream">
        <div class="cl-container">
            <div class="cl-section-head cl-section-head--center">
                <p class="cl-eyebrow">Curated for you</p>
                <h2 class="cl-display">Signature experiences</h2>
            </div>

            <div class="cl-exp-grid">
                @foreach ($experiences as $experience)
                    <article class="cl-exp-card" data-reveal="repeat" style="--reveal-delay: {{ $loop->index % 2 ? '.15s' : '0s' }}">                           @include('customer.partials.photo', ['src' => 'experiences/' . Str::slug($experience->amenity_name) . '.jpg', 'alt' => $experience->amenity_name, 'class' => 'cl-exp-card-media'])
                        <div class="cl-exp-card-body">
                            <div class="cl-exp-card-head">
                                <span class="cl-exp-card-num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="cl-card-title">{{ $experience->amenity_name }}</h3>
                            </div>
                            <p class="cl-body-text">{{ $experience->overview }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="cl-cta-band" id="expCta">
                <p class="cl-display cl-display--sm">Add experiences when you reserve your villa.</p>
                <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--ink">Book with us</a>
            </div>
        </div>
    </section>

    <a href="{{ route('booking.search') }}" class="cl-btn cl-btn--ink cl-float-book" id="floatBook">Book with us</a>
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/reveal.js') }}"></script>
    <script>
        (function () {
            var hero = document.getElementById('expHero');
            var btn = document.getElementById('floatBook');
            var cta = document.getElementById('expCta');

            // Floating button: show after the hero, hide once the CTA band is on screen
            if (hero && btn && cta && 'IntersectionObserver' in window) {
                var pastHero = false, ctaVisible = false;
                var toggle = function () { btn.classList.toggle('is-visible', pastHero && !ctaVisible); };

                new IntersectionObserver(function (e) { pastHero = !e[0].isIntersecting; toggle(); }).observe(hero);
                new IntersectionObserver(function (e) { ctaVisible = e[0].isIntersecting; toggle(); }).observe(cta);
            }
        })();
    </script>
@endpush