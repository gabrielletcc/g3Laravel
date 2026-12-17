<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Dashboard | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow">{{ $today->format('l, F j, Y') }}</p>
                    <h1 class="ad-title">Dashboard</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}" class="ad-btn ad-btn-light">Review pending</a>
                    <a href="{{ route('admin.reservations.index') }}" class="ad-btn">All reservations</a>
                </div>
            </div>

            @include('partials.admin-alerts')

            <section class="ad-stats" aria-label="Today at a glance">
                <div class="ad-stat">
                    <p class="ad-eyebrow">Arrivals today</p>
                    <p class="ad-stat-value">{{ $stats['arrivals'] }}</p>
                    <p class="ad-stat-note">Check-in from 2:00 PM</p>
                </div>
                <div class="ad-stat">
                    <p class="ad-eyebrow">Departures today</p>
                    <p class="ad-stat-value">{{ $stats['departures'] }}</p>
                    <p class="ad-stat-note">Check-out by 12:00 PM</p>
                </div>
                <div class="ad-stat">
                    <p class="ad-eyebrow">Villas occupied</p>
                    <p class="ad-stat-value">{{ $stats['villas_occupied'] }} <span>/ {{ $stats['villas_total'] }}</span></p>
                    <div class="ad-meter"><div style="width: {{ $stats['villas_total'] ? round($stats['villas_occupied'] / $stats['villas_total'] * 100) : 0 }}%"></div></div>
                </div>
                <div class="ad-stat ad-stat-dark">
                    <p class="ad-eyebrow">Pending payment</p>
                    <p class="ad-stat-value">{{ $stats['pending'] }}</p>
                    <p class="ad-stat-note">&#8369;{{ number_format($stats['pending_total']) }} awaiting confirmation</p>
                </div>
            </section>

            <div class="ad-row">
                <section class="ad-card ad-wide">
                    <div class="ad-card-head">
                        <h2 class="ad-card-title">Upcoming arrivals</h2>
                        <a href="{{ route('admin.reservations.index') }}" class="ad-sub">All reservations &rarr;</a>
                    </div>
                    @if ($upcoming->isEmpty())
                        <p class="ad-empty">No upcoming arrivals yet.</p>
                    @else
                        <div class="ad-table-wrap">
                            <table class="ad-table">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Guest</th>
                                        <th scope="col">Villa</th>
                                        <th scope="col">Check-in</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($upcoming as $reservation)
                                        @php($nights = \Illuminate\Support\Carbon::parse($reservation->check_in_date)->diffInDays(\Illuminate\Support\Carbon::parse($reservation->check_out_date)))
                                        <tr>
                                            <td><a href="{{ route('admin.reservations.show', $reservation->reservation_id) }}">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</a></td>
                                            <td>{{ $reservation->first_name }} {{ $reservation->last_name }}</td>
                                            <td>{{ $reservation->accommodation_name }}</td>
                                            <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j') }} · {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}</td>
                                            <td>&#8369;{{ number_format($reservation->total_price) }}</td>
                                            <td><span class="ad-chip ad-chip-{{ $reservation->status }}">{{ \App\Http\Controllers\Admin\ReservationController::STATUSES[$reservation->status] }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="ad-card ad-card-pad ad-narrow">
                    <h2 class="ad-card-title">Villa status today</h2>
                    <div class="ad-list">
                        @foreach ($villas as $villa)
                            <div class="ad-list-item">
                                <span>{{ $villa->accommodation_name }}</span>
                                <span class="ad-chip ad-chip-{{ strtolower($villa->today_status) }}">{{ $villa->today_status }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <div class="ad-row">
                <section class="ad-card ad-card-pad ad-wide">
                    <h2 class="ad-card-title">Occupancy, next 7 days</h2>
                    <p class="ad-sub">Villas booked out of {{ $stats['villas_total'] }}</p>
                    <div class="ad-bars">
                        @foreach ($week as $day)
                            <div class="ad-bar">
                                <small>{{ $day['booked'] }}</small>
                                <div class="ad-bar-fill {{ $day['percent'] >= 100 ? 'is-full' : '' }}" style="height: {{ max($day['percent'], 2) }}%"></div>
                                <span>{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="ad-card ad-card-pad ad-narrow ad-activity">
                    <h2 class="ad-card-title" style="margin-bottom: 14px">Recent activity</h2>
                    @forelse ($activity as $entry)
                        <p>{{ $entry->action }} <span class="ad-sub">· {{ $entry->name ?? 'System' }}, {{ \Illuminate\Support\Carbon::parse($entry->dateTime)->diffForHumans() }}</span></p>
                    @empty
                        <p class="ad-sub">Nothing yet. Changes made here will show up in this list.</p>
                    @endforelse
                </section>
            </div>
        </main>
    </div>
</body>
</html>
