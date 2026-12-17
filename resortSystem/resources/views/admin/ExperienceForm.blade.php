<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.admin-head')
    <title>{{ $experience->exists ? 'Edit '.$experience->amenity_name : 'Add experience' }} | Casa de Luna Admin</title>
</head>
<body>
    <div class="ad-shell">
        @include('partials.admin-sidebar')

        <main class="ad-main">
            <div class="ad-head">
                <div>
                    <p class="ad-eyebrow"><a href="{{ route('admin.experiences.index') }}">Experiences</a> / {{ $experience->exists ? 'Edit' : 'New' }}</p>
                    <h1 class="ad-title">{{ $experience->exists ? 'Edit '.$experience->amenity_name : 'Add an experience' }}</h1>
                </div>
            </div>

            @include('partials.admin-alerts')

            <section class="ad-card">
                <form method="POST" action="{{ $experience->exists ? route('admin.experiences.update', $experience->amenity_id) : route('admin.experiences.store') }}" class="ad-form" novalidate>
                    @csrf
                    @if ($experience->exists)
                        @method('PUT')
                    @endif

                    <div class="ad-form-grid">
                        <div class="ad-field">
                            <label for="amenity_name">Experience name</label>
                            <input id="amenity_name" type="text" name="amenity_name" value="{{ old('amenity_name', $experience->amenity_name) }}" class="{{ $errors->has('amenity_name') ? 'is-invalid' : '' }}">
                            @error('amenity_name')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="image_path">Image path</label>
                            <input id="image_path" type="text" name="image_path" value="{{ old('image_path', $experience->image_path) }}" placeholder="images/experiences/name.jpg">
                            @error('image_path')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ad-form-grid ad-form-grid-3">
                        <div class="ad-field">
                            <label for="price_per_use">Price (&#8369;)</label>
                            <input id="price_per_use" type="number" name="price_per_use" min="0" step="0.01" value="{{ old('price_per_use', $experience->price_per_use) }}" class="{{ $errors->has('price_per_use') ? 'is-invalid' : '' }}">
                            @error('price_per_use')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="unit_label">Priced per</label>
                            <input id="unit_label" type="text" name="unit_label" value="{{ old('unit_label', $experience->unit_label) }}" placeholder="guest" class="{{ $errors->has('unit_label') ? 'is-invalid' : '' }}">
                            @error('unit_label')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="ad-field">
                            <label for="guests_per_unit">Guests per booking</label>
                            <input id="guests_per_unit" type="number" name="guests_per_unit" min="1" value="{{ old('guests_per_unit', $experience->guests_per_unit) }}" class="{{ $errors->has('guests_per_unit') ? 'is-invalid' : '' }}">
                            @error('guests_per_unit')<span class="ad-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ad-field">
                        <label for="counter_label">Counter label</label>
                        <input id="counter_label" type="text" name="counter_label" value="{{ old('counter_label', $experience->counter_label) }}" class="{{ $errors->has('counter_label') ? 'is-invalid' : '' }}">
                        <span class="ad-hint">Shown beside the + and − buttons on the booking page, for example "No. of guests".</span>
                        @error('counter_label')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="description">Short description</label>
                        <textarea id="description" name="description" rows="2" class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $experience->description) }}</textarea>
                        @error('description')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="ad-field">
                        <label for="overview">Overview</label>
                        <textarea id="overview" name="overview" rows="5">{{ old('overview', $experience->overview) }}</textarea>
                        @error('overview')<span class="ad-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="ad-form-actions">
                        <button type="submit" class="ad-btn">{{ $experience->exists ? 'Save experience' : 'Add experience' }}</button>
                        <a href="{{ route('admin.experiences.index') }}" class="ad-btn ad-btn-light">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
