<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Experiences | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow">Add-ons guests can book</p>
                    <h1 class="ad-title">Experiences</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('admin.experiences.create') }}" class="ad-btn">+ Add experience</a>
                </div>
            </div>

            @include('partials.admin-catalog-tabs')
            @include('partials.admin-alerts')

            <section class="ad-card">
                @if ($experiences->isEmpty())
                    <p class="ad-empty">No experiences yet. Add the first one.</p>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr>
                                    <th scope="col">Experience</th>
                                    <th scope="col">Priced</th>
                                    <th scope="col">Guests per booking</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($experiences as $experience)
                                    <tr>
                                        <td><div class="ad-name">{{ $experience->amenity_name }}</div><div class="ad-sub">{{ $experience->description }}</div></td>
                                        <td>Per {{ $experience->unit_label }}</td>
                                        <td>{{ $experience->guests_per_unit }}</td>
                                        <td>&#8369;{{ number_format($experience->price_per_use) }}</td>
                                        <td>
                                            <div class="ad-row-actions">
                                                <a href="{{ route('admin.experiences.edit', $experience->amenity_id) }}" class="ad-text-link">Edit</a>
                                                <form method="POST" action="{{ route('admin.experiences.destroy', $experience->amenity_id) }}" onsubmit="return confirm('Delete {{ $experience->amenity_name }}?')">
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
