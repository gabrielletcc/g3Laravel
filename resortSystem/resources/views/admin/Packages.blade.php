<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>Packages | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow">Bundled stays</p>
                    <h1 class="ad-title">Packages</h1>
                </div>
                <div class="ad-actions">
                    <a href="{{ route('admin.packages.create') }}" class="ad-btn">+ Add package</a>
                </div>
            </div>

            @include('partials.admin-catalog-tabs')
            @include('partials.admin-alerts')

            <section class="ad-card">
                @if ($packages->isEmpty())
                    <p class="ad-empty">No packages yet. Add the first one.</p>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr>
                                    <th scope="col">Package</th>
                                    <th scope="col">Inclusions</th>
                                    <th scope="col">Guests</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($packages as $package)
                                    <tr>
                                        <td><div class="ad-name">{{ $package->package_name }}</div><div class="ad-sub">{{ $package->description }}</div></td>
                                        <td class="ad-sub">{!! nl2br(e($package->inclusions_details)) !!}</td>
                                        <td>Up to {{ $package->max_guests }}</td>
                                        <td>&#8369;{{ number_format($package->price) }}</td>
                                        <td>
                                            <div class="ad-row-actions">
                                                <a href="{{ route('admin.packages.edit', $package->package_id) }}" class="ad-text-link">Edit</a>
                                                <form method="POST" action="{{ route('admin.packages.destroy', $package->package_id) }}" onsubmit="return confirm('Delete {{ $package->package_name }}?')">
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
