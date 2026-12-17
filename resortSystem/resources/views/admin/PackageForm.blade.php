<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>{{ $package->exists ? 'Edit '.$package->package_name : 'Add package' }} | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow"><a href="{{ route('admin.packages.index') }}">Packages</a> / {{ $package->exists ? 'Edit' : 'New' }}</p>
                    <h1 class="ad-title">{{ $package->exists ? 'Edit '.$package->package_name : 'Add a package' }}</h1>
                </div>
            </div>

            @include('partials.admin-alerts')

            <section class="ad-card">
                <form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package->package_id) : route('admin.packages.store') }}" class="ad-form" novalidate>
                    @csrf
                    @if ($package->exists)
                        @method('PUT')
                    @endif

                    <div class="ad-form-grid">
                        <div class="ad-field">
                            <label for="package_name">Package name</label>
                            <input id="package_name" type="text" name="package_name" value="{{ old('package_name', $package->package_name) }}" class="{{ $errors->has('package_name') ? 'is-invalid' : '' }}">
                            @error('package_name')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="image_path">Image path</label>
                            <input id="image_path" type="text" name="image_path" value="{{ old('image_path', $package->image_path) }}" placeholder="images/packages/name.jpg">
                            @error('image_path')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="price">Price (&#8369;)</label>
                            <input id="price" type="number" name="price" min="0" step="0.01" value="{{ old('price', $package->price) }}" class="{{ $errors->has('price') ? 'is-invalid' : '' }}">
                            @error('price')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="max_guests">Max guests</label>
                            <input id="max_guests" type="number" name="max_guests" min="1" value="{{ old('max_guests', $package->max_guests) }}" class="{{ $errors->has('max_guests') ? 'is-invalid' : '' }}">
                            @error('max_guests')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ad-field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="2" class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $package->description) }}</textarea>
                        @error('description')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="inclusions_details">Inclusions</label>
                        <textarea id="inclusions_details" name="inclusions_details" rows="4" class="{{ $errors->has('inclusions_details') ? 'is-invalid' : '' }}">{{ old('inclusions_details', $package->inclusions_details) }}</textarea>
                        <span class="ad-hint">One inclusion per line.</span>
                        @error('inclusions_details')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="ad-form-actions">
                        <button type="submit" class="ad-btn">{{ $package->exists ? 'Save package' : 'Add package' }}</button>
                        <a href="{{ route('admin.packages.index') }}" class="ad-btn ad-btn-light">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
