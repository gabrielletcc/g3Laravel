{{-- Admin > Reservations. --}}
@extends('admin.layouts.app')

@section('title', 'Reservations')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Manage</p>
            <h1 class="ad-title">Reservations</h1>
            <p class="ad-lead">Approve or decline bookings made by customers, and track check-in and check-out.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#res-table', 'placeholder' => 'Search guest or ID'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-open-walkin>+ Walk-in reservation</button>
        </div>
    </header>

    <div class="ad-chips" role="group" aria-label="Filter by status" data-chips-for="#res-table">
        <button type="button" class="ad-filter is-active" data-chip="all" aria-pressed="true">All · <span data-count>{{ $reservations->count() }}</span></button>
        @foreach (\App\Models\Reservation::STATUSES as $key => $label)
            <button type="button" class="ad-filter" data-chip="{{ $key }}" aria-pressed="false">{{ $label }} · <span data-count>{{ $counts[$key] ?? 0 }}</span></button>
        @endforeach
    </div>

    <div class="ad-card ad-table-wrap">
        <table class="ad-table" id="res-table" data-noun="reservations">
            <thead>
                <tr>
                    <th>Reservation</th><th>Guest</th><th>Accommodation</th><th>Check-in</th><th>Check-out</th>
                    <th>Total price</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @each('admin.reservations._row', $reservations, 'reservation')
            </tbody>
        </table>
    </div>

    <p class="ad-footnote" data-showing="#res-table">Showing {{ $reservations->count() }} of {{ $reservations->count() }} reservations</p>
@endsection

@section('dialogs')
    @include('admin.partials.reservation-dialogs')
@endsection
