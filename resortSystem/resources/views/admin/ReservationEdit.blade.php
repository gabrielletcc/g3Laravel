<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Edit CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }} | Casa de Luna Admin</title>
</head>
<body>
    @php($code = 'CDL-'.str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT))
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow"><a href="{{ route('admin.reservations.index') }}">Reservations</a> / <a href="{{ route('admin.reservations.show', $reservation->reservation_id) }}">{{ $code }}</a> / Edit</p>
                    <h1 class="ad-title">Edit {{ $code }}</h1>
                </div>
            </div>

            @include('partials.admin-alerts')

            <div class="ad-row">
                <section class="ad-card ad-wide">
                    <div class="ad-card-band">
                        <h2>Stay and guest details</h2>
                        <span>Totals are recalculated when you save</span>
                    </div>
                    <form method="POST" action="{{ route('admin.reservations.update', $reservation->reservation_id) }}" class="ad-form" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="ad-form-grid">
                            <div class="ad-field">
                                <label for="accommodation_id">Villa</label>
                                <select id="accommodation_id" name="accommodation_id" class="{{ $errors->has('accommodation_id') ? 'is-invalid' : '' }}">
                                    @foreach ($villas as $villa)
                                        <option value="{{ $villa->accommodation_id }}" @selected(old('accommodation_id', $reservation->accommodation_id) == $villa->accommodation_id)>{{ $villa->accommodation_name }} · up to {{ $villa->capacity }} · &#8369;{{ number_format($villa->price_per_night) }}/night</option>
                                    @endforeach
                                </select>
                                @error('accommodation_id')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="package_id">Package</label>
                                <select id="package_id" name="package_id">
                                    <option value="">No package</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->package_id }}" @selected(old('package_id', $reservation->package_id) == $package->package_id)>{{ $package->package_name }} · &#8369;{{ number_format($package->price) }}</option>
                                    @endforeach
                                </select>
                                @error('package_id')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="check_in_date">Check-in</label>
                                <input id="check_in_date" type="date" name="check_in_date" value="{{ old('check_in_date', \Illuminate\Support\Carbon::parse($reservation->check_in_date)->format('Y-m-d')) }}" class="{{ $errors->has('check_in_date') ? 'is-invalid' : '' }}">
                                @error('check_in_date')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="check_out_date">Check-out</label>
                                <input id="check_out_date" type="date" name="check_out_date" value="{{ old('check_out_date', \Illuminate\Support\Carbon::parse($reservation->check_out_date)->format('Y-m-d')) }}" class="{{ $errors->has('check_out_date') ? 'is-invalid' : '' }}">
                                @error('check_out_date')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="adults">Adults</label>
                                <input id="adults" type="number" name="adults" min="1" max="20" value="{{ old('adults', $reservation->adults) }}" class="{{ $errors->has('adults') ? 'is-invalid' : '' }}">
                                @error('adults')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="children">Children</label>
                                <input id="children" type="number" name="children" min="0" max="10" value="{{ old('children', $reservation->children) }}" class="{{ $errors->has('children') ? 'is-invalid' : '' }}">
                                @error('children')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="first_name">First name</label>
                                <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $reservation->first_name) }}" class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}">
                                @error('first_name')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="last_name">Last name</label>
                                <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $reservation->last_name) }}" class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}">
                                @error('last_name')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $reservation->email) }}" class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                                @error('email')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="mobile_number">Mobile number</label>
                                <input id="mobile_number" type="tel" name="mobile_number" value="{{ old('mobile_number', $reservation->mobile_number) }}" class="{{ $errors->has('mobile_number') ? 'is-invalid' : '' }}">
                                @error('mobile_number')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ad-field">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    @foreach ($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected(old('status', $reservation->status) === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status')<span class="ad-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="ad-field">
                            <label for="special_requests">Special requests</label>
                            <textarea id="special_requests" name="special_requests" rows="3">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                            @error('special_requests')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="ad-form-actions">
                            <button type="submit" class="ad-btn">Save changes</button>
                            <a href="{{ route('admin.reservations.show', $reservation->reservation_id) }}" class="ad-btn ad-btn-light">Cancel</a>
                        </div>
                    </form>
                </section>

                <section class="ad-card ad-card-pad ad-narrow">
                    <h2 class="ad-card-title" style="margin-bottom: 14px">Current bill</h2>
                    <div class="ad-summary">
                        <div><span>Villa</span><span>&#8369;{{ number_format($reservation->villa_total) }}</span></div>
                        <div><span>{{ $reservation->package_name ?? 'No package' }}</span><span>&#8369;{{ number_format($reservation->package_price) }}</span></div>
                        @foreach ($experiences as $experience)
                            <div><span>{{ $experience->amenity_name }} × {{ $experience->quantity }}</span><span>&#8369;{{ number_format($experience->subtotal) }}</span></div>
                        @endforeach
                        <div class="ad-summary-total"><span>Total</span><span>&#8369;{{ number_format($reservation->total_price) }}</span></div>
                    </div>
                    <p class="ad-hint" style="margin: 12px 0 0">Changing the villa, dates or package updates the total. Experiences stay as booked.</p>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
