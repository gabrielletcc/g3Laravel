<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>{{ $villa->exists ? 'Edit '.$villa->accommodation_name : 'Add villa' }} | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow"><a href="{{ route('admin.villas.index') }}">Villas</a> / {{ $villa->exists ? 'Edit' : 'New' }}</p>
                    <h1 class="ad-title">{{ $villa->exists ? 'Edit '.$villa->accommodation_name : 'Add a villa' }}</h1>
                </div>
            </div>

            @include('partials.admin-alerts')

            <section class="ad-card">
                <form method="POST" action="{{ $villa->exists ? route('admin.villas.update', $villa->accommodation_id) : route('admin.villas.store') }}" class="ad-form" novalidate>
                    @csrf
                    @if ($villa->exists)
                        @method('PUT')
                    @endif

                    <div class="ad-form-grid">
                        <div class="ad-field">
                            <label for="accommodation_name">Villa name</label>
                            <input id="accommodation_name" type="text" name="accommodation_name" value="{{ old('accommodation_name', $villa->accommodation_name) }}" class="{{ $errors->has('accommodation_name') ? 'is-invalid' : '' }}">
                            @error('accommodation_name')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="category">Category</label>
                            <input id="category" type="text" name="category" value="{{ old('category', $villa->category) }}" placeholder="Couples Sanctuary">
                            @error('category')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="villa_type">Villa type</label>
                            <input id="villa_type" type="text" name="villa_type" value="{{ old('villa_type', $villa->villa_type) }}">
                            @error('villa_type')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="bed_setup">Bed setup</label>
                            <input id="bed_setup" type="text" name="bed_setup" value="{{ old('bed_setup', $villa->bed_setup) }}" placeholder="1 King Bed">
                            @error('bed_setup')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ad-form-grid ad-form-grid-3">
                        <div class="ad-field">
                            <label for="size_sqm">Size (sqm)</label>
                            <input id="size_sqm" type="number" name="size_sqm" min="1" value="{{ old('size_sqm', $villa->size_sqm) }}" class="{{ $errors->has('size_sqm') ? 'is-invalid' : '' }}">
                            @error('size_sqm')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="min_guests">Minimum guests</label>
                            <input id="min_guests" type="number" name="min_guests" min="1" value="{{ old('min_guests', $villa->min_guests) }}" class="{{ $errors->has('min_guests') ? 'is-invalid' : '' }}">
                            @error('min_guests')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="capacity">Max guests</label>
                            <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $villa->capacity) }}" class="{{ $errors->has('capacity') ? 'is-invalid' : '' }}">
                            @error('capacity')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="price_per_night">Rate per night (&#8369;)</label>
                            <input id="price_per_night" type="number" name="price_per_night" min="0" step="0.01" value="{{ old('price_per_night', $villa->price_per_night) }}" class="{{ $errors->has('price_per_night') ? 'is-invalid' : '' }}">
                            @error('price_per_night')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="availability_status">Status</label>
                            <select id="availability_status" name="availability_status">
                                <option value="available" @selected(old('availability_status', $villa->availability_status) === 'available')>Available</option>
                                <option value="unavailable" @selected(old('availability_status', $villa->availability_status) === 'unavailable')>Unavailable</option>
                            </select>
                            @error('availability_status')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="image_path">Image path</label>
                            <input id="image_path" type="text" name="image_path" value="{{ old('image_path', $villa->image_path) }}" placeholder="images/villas/name.jpg">
                            @error('image_path')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ad-field">
                        <label for="description">Short description</label>
                        <textarea id="description" name="description" rows="2" class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $villa->description) }}</textarea>
                        @error('description')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="overview">Overview</label>
                        <textarea id="overview" name="overview" rows="5">{{ old('overview', $villa->overview) }}</textarea>
                        @error('overview')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="highlights">Highlights</label>
                        <textarea id="highlights" name="highlights" rows="2">{{ old('highlights', $villa->highlights) }}</textarea>
                        <span class="ad-hint">Separate highlights with commas, for example: Private plunge pool, Daybed terrace</span>
                        @error('highlights')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="ad-form-actions">
                        <button type="submit" class="ad-btn">{{ $villa->exists ? 'Save villa' : 'Add villa' }}</button>
                        <a href="{{ route('admin.villas.index') }}" class="ad-btn ad-btn-light">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
