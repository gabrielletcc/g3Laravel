{{-- Booking step 1: dates and guests. --}}
@extends('customer.layouts.app')

@section('title', 'Book With Us')

@section('content')
    <section class="cl-hero cl-hero--has-card">
        @include('customer.partials.photo', ['src' => 'hero/book-with-us.jpg', 'alt' => '', 'class' => 'cl-hero-media', 'dark' => true, 'eager' => true])
        <div class="cl-hero-content">
            <p class="cl-eyebrow cl-eyebrow--light">Reservations</p>
            <h1 class="cl-hero-title">Book With Us</h1>
            <p class="cl-hero-sub">Your moonlit escape begins here. Reserve your sanctuary.</p>
        </div>
    </section>

    <div class="cl-container cl-hero-overlap">
        @include('customer.partials.search-card')
    </div>

    <section class="cl-section">
        <div class="cl-container">
            <ol class="cl-how">
                <li>
                    <span class="cl-glance-num">01</span>
                    <h3>Choose your dates</h3>
                    <p>Tell us when you arrive and who is coming along.</p>
                </li>
                <li>
                    <span class="cl-glance-num">02</span>
                    <h3>Pick a villa</h3>
                    <p>We only show the villas that fit your whole group.</p>
                </li>
                <li>
                    <span class="cl-glance-num">03</span>
                    <h3>Make it yours</h3>
                    <p>Add a package or individual experiences, then confirm.</p>
                </li>
            </ol>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/customer/search.js') }}"></script>
@endpush
