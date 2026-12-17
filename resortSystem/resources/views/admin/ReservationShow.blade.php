<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }} | Casa de Luna Admin</title>
</head>
<body>
    @php($code = 'CDL-'.str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT))
    @php($checkIn = \Illuminate\Support\Carbon::parse($reservation->check_in_date))
    @php($checkOut = \Illuminate\Support\Carbon::parse($reservation->check_out_date))
    @php($nights = $checkIn->diffInDays($checkOut))
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow"><a href="{{ route('admin.reservations.index') }}">Reservations</a> / {{ $code }}</p>
                    <h1 class="ad-title">{{ trim($reservation->first_name.' '.$reservation->last_name) ?: $code }}</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('admin.reservations.edit', $reservation->reservation_id) }}" class="ad-btn">Edit reservation</a>
                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('admin.reservations.destroy', $reservation->reservation_id) }}" onsubmit="return confirm('Delete {{ $code }}? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ad-btn ad-btn-danger">Delete</button>
                        </form>
                    @endif
                </div>
            </div>

            @include('partials.admin-alerts')

            <div class="ad-row">
                <section class="ad-card ad-wide">
                    <div class="ad-card-band">
                        <h2>{{ $code }}</h2>
                        <span class="ad-chip ad-chip-{{ $reservation->status }}">{{ $statuses[$reservation->status] }}</span>
                    </div>
                    <dl class="ad-details">
                        <div><dt>Villa</dt><dd>{{ $reservation->accommodation_name }}</dd></div>
                        <div><dt>Package</dt><dd>{{ $reservation->package_name ?? 'No package' }}</dd></div>
                        <div><dt>Check-in</dt><dd>{{ $checkIn->format('D, M j, Y') }} · 2:00 PM</dd></div>
                        <div><dt>Check-out</dt><dd>{{ $checkOut->format('D, M j, Y') }} · 12:00 PM</dd></div>
                        <div><dt>Guests</dt><dd>{{ $reservation->adults }} {{ \Illuminate\Support\Str::plural('adult', $reservation->adults) }}, {{ $reservation->children }} {{ \Illuminate\Support\Str::plural('child', $reservation->children) }}</dd></div>
                        <div><dt>Payment method</dt><dd>{{ \App\Http\Controllers\BookingController::PAYMENT_METHODS[$reservation->payment_method][0] ?? 'Not set' }}</dd></div>
                        <div><dt>Email</dt><dd><a href="mailto:{{ $reservation->email }}">{{ $reservation->email }}</a></dd></div>
                        <div><dt>Mobile</dt><dd>{{ $reservation->mobile_number }}</dd></div>
                        <div style="grid-column: 1 / -1"><dt>Special requests</dt><dd>{{ $reservation->special_requests ?: 'None' }}</dd></div>
                        <div><dt>Booked on</dt><dd>{{ \Illuminate\Support\Carbon::parse($reservation->created_at)->format('M j, Y g:i A') }}</dd></div>
                        <div><dt>Last updated</dt><dd>{{ \Illuminate\Support\Carbon::parse($reservation->updated_at)->format('M j, Y g:i A') }}</dd></div>
                    </dl>
                </section>

                <div class="ad-narrow" style="display: flex; flex-direction: column; gap: 20px">
                    <section class="ad-card ad-card-pad">
                        <h2 class="ad-card-title" style="margin-bottom: 14px">Bill</h2>
                        <div class="ad-summary">
                            <div><span>{{ $reservation->accommodation_name }} · {{ $nights }} {{ \Illuminate\Support\Str::plural('night', $nights) }}</span><span>&#8369;{{ number_format($reservation->villa_total) }}</span></div>
                            @if ($reservation->package_name)
                                <div><span>{{ $reservation->package_name }}</span><span>&#8369;{{ number_format($reservation->package_price) }}</span></div>
                            @endif
                            @foreach ($experiences as $experience)
                                <div><span>{{ $experience->amenity_name }} × {{ $experience->quantity }}</span><span>&#8369;{{ number_format($experience->subtotal) }}</span></div>
                            @endforeach
                            <div class="ad-summary-total"><span>Total</span><span>&#8369;{{ number_format($reservation->total_price) }}</span></div>
                        </div>
                    </section>

                    <section class="ad-card ad-card-pad">
                        <h2 class="ad-card-title" style="margin-bottom: 14px">Quick status</h2>
                        <form method="POST" action="{{ route('admin.reservations.status', $reservation->reservation_id) }}" class="ad-form" style="padding: 0">
                            @csrf
                            @method('PATCH')
                            <div class="ad-field">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    @foreach ($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected($reservation->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="ad-btn ad-btn-teal">Update status</button>
                        </form>
                    </section>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
