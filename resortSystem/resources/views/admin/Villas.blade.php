<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Villas | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow">Rooms &amp; rates</p>
                    <h1 class="ad-title">Villas</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('admin.villas.create') }}" class="ad-btn">+ Add villa</a>
                </div>
            </div>

            @include('partials.admin-catalog-tabs')
            @include('partials.admin-alerts')

            <section class="ad-card">
                @if ($villas->isEmpty())
                    <p class="ad-empty">No villas yet. Add the first one.</p>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Villa</th>
                                    <th scope="col">Size</th>
                                    <th scope="col">Beds</th>
                                    <th scope="col">Guests</th>
                                    <th scope="col">Rate / night</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($villas as $villa)
                                    <tr>
                                        <td>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td><div class="ad-name">{{ $villa->accommodation_name }}</div><div class="ad-sub">{{ $villa->category ?? 'Villa' }}</div></td>
                                        <td>{{ $villa->size_sqm ? $villa->size_sqm.' sqm' : '—' }}</td>
                                        <td>{{ $villa->bed_setup ?? '—' }}</td>
                                        <td>{{ $villa->min_guests && $villa->min_guests < $villa->capacity ? $villa->min_guests.'–'.$villa->capacity : $villa->capacity }}</td>
                                        <td>&#8369;{{ number_format($villa->price_per_night) }}</td>
                                        <td><span class="ad-chip ad-chip-{{ $villa->availability_status }}">{{ ucfirst($villa->availability_status) }}</span></td>
                                        <td>
                                            <div class="ad-row-actions">
                                                <a href="{{ route('admin.villas.edit', $villa->accommodation_id) }}" class="ad-text-link">Edit</a>
                                                <form method="POST" action="{{ route('admin.villas.destroy', $villa->accommodation_id) }}" onsubmit="return confirm('Delete {{ $villa->accommodation_name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ad-text-link ad-text-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
