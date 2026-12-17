<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Reservations | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow">{{ $allCount }} {{ \Illuminate\Support\Str::plural('reservation', $allCount) }}</p>
                    <h1 class="ad-title">Reservations</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('booking.search') }}" class="ad-btn" target="_blank" rel="noopener">+ New booking</a>
                </div>
            </div>

            @include('partials.admin-alerts')

            <div class="ad-toolbar">
                <nav class="ad-tabs" aria-label="Filter by status">
                    <a href="{{ route('admin.reservations.index', array_filter(['search' => $search])) }}" class="{{ $status ? '' : 'is-active' }}">All ({{ $allCount }})</a>
                    @foreach ($statuses as $key => $label)
                        <a href="{{ route('admin.reservations.index', array_filter(['status' => $key, 'search' => $search])) }}" class="{{ $status === $key ? 'is-active' : '' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
                    @endforeach
                </nav>
                <form method="GET" action="{{ route('admin.reservations.index') }}" class="ad-search" role="search">
                    @if ($status)
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <label for="search" class="ad-sub" style="position: absolute; left: -9999px">Search reservations</label>
                    <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Search ID, guest, email or villa">
                    <button type="submit" class="ad-btn ad-btn-teal">Search</button>
                </form>
            </div>

            <section class="ad-card">
                @if ($reservations->isEmpty())
                    <p class="ad-empty">No reservations match{{ $search !== '' ? ' "'.$search.'"' : '' }}.</p>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Guest</th>
                                    <th scope="col">Villa</th>
                                    <th scope="col">Stay</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $reservation)
                                    @php($guests = $reservation->adults + $reservation->children)
                                    <tr>
                                        <td><strong>CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                                        <td>{{ trim($reservation->first_name.' '.$reservation->last_name) ?: 'No guest name' }}<div class="ad-sub">{{ $reservation->email }}</div></td>
                                        <td>{{ $reservation->accommodation_name }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('M j') }} – {{ \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('M j, Y') }}<div class="ad-sub">{{ $guests }} {{ \Illuminate\Support\Str::plural('guest', $guests) }}</div></td>
                                        <td>&#8369;{{ number_format($reservation->total_price) }}</td>
                                        <td><span class="ad-chip ad-chip-{{ $reservation->status }}">{{ $statuses[$reservation->status] }}</span></td>
                                        <td>
                                            <div class="ad-row-actions">
                                                <a href="{{ route('admin.reservations.show', $reservation->reservation_id) }}" class="ad-text-link">View</a>
                                                <a href="{{ route('admin.reservations.edit', $reservation->reservation_id) }}" class="ad-text-link">Edit</a>
                                                @if (auth()->user()->isAdmin())
                                                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation->reservation_id) }}" onsubmit="return confirm('Delete this reservation? This cannot be undone.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="ad-text-link ad-text-danger">Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @include('partials.admin-pagination', ['paginator' => $reservations])
            </section>
        </main>
    </div>
</body>
</html>
