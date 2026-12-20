{{-- Villas page. --}}
@extends('customer.layouts.app')

@section('title', 'Villas')

@section('content')
    <section class="cl-hero">
        @include('customer.partials.photo', ['src' => 'hero/villas.jpg', 'alt' => '', 'class' => 'cl-hero-media', 'dark' => true, 'eager' => true])
        <div class="cl-hero-content">
            <p class="cl-eyebrow cl-eyebrow--light">Stay</p>
            <h1 class="cl-hero-title">Villas</h1>
            <p class="cl-hero-sub">Private sanctuaries of space and light, where sleek modern lines meet natural textures.</p>
        </div>
    </section>

    <section class="cl-section cl-section--tight">
        <div class="cl-container cl-narrow">
            <p class="cl-lead cl-center">Each villa features open-concept living areas, private outdoor terraces, and floor-to-ceiling windows that capture the changing light from dawn to dusk.</p>
        </div>
    </section>

    <section class="cl-section cl-section--cream cl-section--flush-top">
        <div class="cl-container cl-villa-list">
            @foreach ($villas as $villa)
                <article class="cl-villa-row {{ $loop->even ? 'is-reversed' : '' }}" id="villa-{{ $villa->accommodation_id }}" data-reveal>
                    <div class="cl-villa-row-media">
                        @include('customer.partials.photo', ['src' => 'villas/' . Str::slug($villa->accommodation_name) . '.jpg', 'alt' => $villa->accommodation_name, 'eager' => $loop->first])
                        <span class="cl-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <div class="cl-villa-row-text">
                        <p class="cl-eyebrow">{{ $villa->category }}</p>
                        <h2 class="cl-villa-name">{{ $villa->accommodation_name }}</h2>
                        <p class="cl-body-text">{{ $villa->overview }}</p>

                        <dl class="cl-facts">
                            <div>
                                <dt>Room size</dt>
                                <dd>{{ $villa->size_sqm }} sqm</dd>
                            </div>
                            <div>
                                <dt>Bed</dt>
                                <dd>{{ $villa->bed_setup }}</dd>
                            </div>
                            <div>
                                <dt>Capacity</dt>
                                <dd>
                                    @if ($villa->min_guests < $villa->capacity)
                                        {{ $villa->min_guests }}&ndash;{{ $villa->capacity }} guests
                                    @else
                                        {{ $villa->capacity }} guests
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        <div class="cl-villa-row-foot">
                            <div>
                                <p class="cl-eyebrow">Starting rate</p>
                                <p class="cl-rate">&#8369;{{ number_format($villa->price_per_night) }} <span>/ night</span></p>
                            </div>
                            <a href="{{ route('booking.search', ['villa' => $villa->accommodation_id]) }}" class="cl-btn cl-btn--ink">Select villa</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/reveal.js') }}"></script>
@endpush
