{{-- Admin dashboard. --}}
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $toneFor = fn (string $action) => match (true) {
        str_contains($action, 'Approved'), str_contains($action, 'Checked in') => 'green',
        str_contains($action, 'Declined'), str_contains($action, 'Deleted'), str_contains($action, 'Cancelled') => 'brown',
        str_contains($action, 'Maintenance') => 'tan',
        default => 'taupe',
    };
@endphp

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Overview</p>
            <h1 class="ad-title">{{ $greeting }}, {{ auth()->user()->first_name }}</h1>
            <p class="ad-lead">Here’s what needs your attention at the resort today.</p>
        </div>
        <div class="ad-page-actions">
            <a href="{{ route('admin.reservations', ['status' => 'pending']) }}" class="ad-btn ad-btn-dark ad-btn-lg">Review reservations</a>
        </div>
    </header>

    <section class="ad-stats" aria-label="Today at a glance">
        <article class="ad-stat">
            <p class="ad-stat-label">Pending approval</p>
            <p class="ad-stat-value" data-pending-count>{{ $stats['pending'] }}</p>
            <p class="ad-stat-note ad-stat-note-gold">Waiting for staff action</p>
        </article>
        <article class="ad-stat">
            <p class="ad-stat-label">Check-ins today</p>
            <p class="ad-stat-value">{{ $stats['checkInsToday']->count() }}</p>
            <p class="ad-stat-note">
                {{ $stats['checkInsToday']->map(fn ($r) => $r->accommodation?->accommodation_name)->filter()->implode(', ') ?: 'No arrivals' }}
                @if ($stats['checkOutsTomorrow']) · {{ $stats['checkOutsTomorrow'] }} check-out tomorrow @endif
            </p>
        </article>
        <article class="ad-stat">
            <p class="ad-stat-label">Available accommodations</p>
            <p class="ad-stat-value">{{ $stats['available'] }} <span class="ad-stat-of">/ {{ $stats['accommodations'] }}</span></p>
            <p class="ad-stat-note">{{ $stats['maintenance'] }} under maintenance</p>
        </article>
        <article class="ad-stat">
            <p class="ad-stat-label">Reservations this month</p>
            <p class="ad-stat-value">{{ $stats['thisMonth'] }}</p>
            <p class="ad-stat-note">{{ now()->format('F') }} · {{ $stats['cancelledThisMonth'] }} cancelled</p>
        </article>
    </section>

    <div class="ad-dash-grid">
        <div class="ad-dash-main">
            <section class="ad-section">
                <div class="ad-section-head">
                    <div>
                        <h2 class="ad-h2">Upcoming stays</h2>
                        <p class="ad-muted ad-small">Approved reservations, sorted by check-in date</p>
                    </div>
                    <a href="{{ route('admin.reservations', ['status' => 'approved']) }}" class="ad-link">View all</a>
                </div>
                <div class="ad-card ad-table-wrap">
                    <table class="ad-table">
                        <thead>
                            <tr><th>Check-in</th><th>Guest</th><th>Accommodation</th><th>Nights</th><th>Total</th><th><span class="ad-sr">Actions</span></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($upcoming as $reservation)
                                <tr @include('admin.partials.reservation-data')>
                                    <td class="ad-strong ad-nowrap">
                                        {{ $reservation->check_in_date->format('M j') }}
                                        @if ($reservation->check_in_date->isToday())<span class="ad-tag">Today</span>@endif
                                    </td>
                                    <td>@include('admin.partials.guest-cell', ['name' => $reservation->guest_name, 'sub' => $reservation->code])</td>
                                    <td>{{ $reservation->accommodation?->accommodation_name ?? '—' }}</td>
                                    <td>{{ $reservation->nights }}</td>
                                    <td>₱{{ number_format($reservation->total_price) }}</td>
                                    <td class="ad-actions js-actions" data-mode="view">@include('admin.partials.reservation-actions', ['mode' => 'view'])</td>
                                </tr>
                            @empty
                                <tr class="ad-empty-row"><td colspan="6">No approved stays coming up.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="ad-section">
                <div class="ad-section-head">
                    <h2 class="ad-h2">Awaiting approval</h2>
                    <a href="{{ route('admin.reservations', ['status' => 'pending']) }}" class="ad-link">View all reservations</a>
                </div>
                <div class="ad-card ad-table-wrap">
                    <table class="ad-table">
                        <thead>
                            <tr><th>Guest</th><th>Accommodation</th><th>Dates</th><th>Total</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($awaiting as $reservation)
                                <tr @include('admin.partials.reservation-data')>
                                    <td>@include('admin.partials.guest-cell', ['name' => $reservation->guest_name, 'sub' => $reservation->code])</td>
                                    <td>{{ $reservation->accommodation?->accommodation_name ?? '—' }}</td>
                                    <td class="ad-nowrap">{{ $reservation->dateRange() }}</td>
                                    <td>₱{{ number_format($reservation->total_price) }}</td>
                                    <td class="ad-actions js-actions" data-mode="approval">@include('admin.partials.reservation-actions')</td>
                                </tr>
                            @empty
                                <tr class="ad-empty-row"><td colspan="5">Nothing waiting for approval. Nice work.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside class="ad-dash-side">
            <section class="ad-card ad-side-card">
                <h2 class="ad-h3">Arrivals &amp; departures</h2>
                @foreach ($days as $day)
                    <p class="ad-day-label">{{ $day['label'] }} · {{ $day['date']->format('D, M j') }}</p>
                    @forelse ($day['items'] as $item)
                        @php($reservation = $item['reservation'])
                        <div class="ad-move" @include('admin.partials.reservation-data')>
                            <span class="ad-move-icon ad-move-{{ $item['move'] }}" aria-hidden="true">
                                @if ($item['move'] === 'in')
                                    <svg viewBox="0 0 20 20"><path d="M12 4h4v12h-4M10 6l-4 4 4 4M6 10h8" transform="translate(20 0) scale(-1 1)" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @else
                                    <svg viewBox="0 0 20 20"><path d="M8 4H4v12h4M12 6l4 4-4 4M16 10H8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <span class="ad-move-text">
                                <strong>{{ $reservation->guest_name }}</strong>
                                <small>
                                    {{ $reservation->accommodation?->accommodation_name ?? '—' }} · {{ $reservation->code }} ·
                                    {{ $item['move'] === 'in' ? $reservation->nights.' '.Str::plural('night', $reservation->nights) : 'check-out by 12 PM' }}
                                </small>
                            </span>
                            <span class="js-actions" data-mode="arrival">@include('admin.partials.reservation-actions', ['mode' => 'arrival'])</span>
                        </div>
                    @empty
                        <p class="ad-muted ad-small">No arrivals or departures.</p>
                    @endforelse
                @endforeach
            </section>

            <section class="ad-card ad-side-card">
                <div class="ad-section-head ad-mb-0">
                    <h2 class="ad-h3">Recent activity</h2>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.logs') }}" class="ad-link">Open logs</a>
                    @endif
                </div>
                <ul class="ad-activity">
                    @forelse ($activity as $log)
                        <li>
                            <span class="ad-dot ad-dot-{{ $toneFor($log->action) }}" aria-hidden="true"></span>
                            <span>
                                <strong>{{ $log->user?->name ?? 'Deleted user' }} · {{ $log->action }}</strong>
                                <small>{{ $log->dateTime->isToday() ? 'Today' : ($log->dateTime->isYesterday() ? 'Yesterday' : $log->dateTime->format('M j')) }}, {{ $log->dateTime->format('g:i A') }}</small>
                            </span>
                        </li>
                    @empty
                        <li class="ad-muted ad-small">No activity yet.</li>
                    @endforelse
                </ul>
            </section>
        </aside>
    </div>
@endsection

@section('dialogs')
    @include('admin.partials.reservation-dialogs')
@endsection
