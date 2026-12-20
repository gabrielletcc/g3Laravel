{{-- Admin > Accommodations. --}}
@extends('admin.layouts.app')

@section('title', 'Accommodations')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Manage</p>
            <h1 class="ad-title">Accommodations</h1>
            <p class="ad-lead">Villas and rooms shown on the customer’s Villas page.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#acc-table', 'placeholder' => 'Search accommodations'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-crud-add>+ Add accommodation</button>
        </div>
    </header>

    <div data-crud="accommodation" data-noun="accommodation"
         data-consequence="It will be removed from the Villas page and can’t be booked.">
        <div class="ad-card ad-table-wrap">
            <table class="ad-table" id="acc-table" data-noun="accommodations">
                <thead>
                    <tr><th>Accommodation</th><th>Capacity</th><th>Price / night</th><th>Availability</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @each('admin.accommodations._row', $accommodations, 'accommodation')
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('dialogs')
    {{-- Add and Edit share this form: empty for Add, filled in for Edit. --}}
    <dialog class="ad-modal ad-modal-lg" id="dlg-form" aria-labelledby="acc-form-title">
        <form class="ad-modal-body" data-form="accommodation" action="{{ route('admin.accommodations.store') }}" novalidate>
            <h2 class="ad-modal-title" id="acc-form-title" data-form-title>Add accommodation</h2>
            <p class="ad-muted ad-small ad-mt-0" data-form-sub
               data-add-text="Fill in the details to list a new villa or room."
               data-edit-text="Changes show on the customer’s Villas page.">Fill in the details to list a new villa or room.</p>

            <label class="ad-field">
                <span class="ad-label">Accommodation name</span>
                <input type="text" name="accommodation_name" placeholder="e.g. Luna Suite" maxlength="100">
                <span class="ad-error" data-error="accommodation_name"></span>
            </label>
            <div class="ad-field-row">
                <label class="ad-field">
                    <span class="ad-label">Category</span>
                    <input type="text" name="category" placeholder="e.g. Couples Sanctuary" maxlength="100">
                    <span class="ad-error" data-error="category"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Villa type</span>
                    <input type="text" name="villa_type" placeholder="e.g. Private Pool Villa" maxlength="100">
                    <span class="ad-error" data-error="villa_type"></span>
                </label>
            </div>
            <label class="ad-field">
                <span class="ad-label">Short description</span>
                <textarea name="description" rows="2" placeholder="One or two lines, shown when guests choose a villa" maxlength="1000"></textarea>
                <span class="ad-error" data-error="description"></span>
            </label>
            <label class="ad-field">
                <span class="ad-label">Overview</span>
                <textarea name="overview" rows="4" placeholder="The full write-up shown on the Villas page" maxlength="2000"></textarea>
                <span class="ad-error" data-error="overview"></span>
            </label>
            <div class="ad-field-row">
                <label class="ad-field">
                    <span class="ad-label">Minimum guests</span>
                    <input type="number" name="min_guests" min="1" max="50" step="1" placeholder="e.g. 2">
                    <span class="ad-error" data-error="min_guests"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Capacity</span>
                    <input type="number" name="capacity" min="1" max="50" step="1" placeholder="e.g. 4">
                    <span class="ad-error" data-error="capacity"></span>
                </label>
            </div>
            <div class="ad-field-row">
                <label class="ad-field">
                    <span class="ad-label">Size (sqm)</span>
                    <input type="number" name="size_sqm" min="1" max="10000" step="1" placeholder="e.g. 75">
                    <span class="ad-error" data-error="size_sqm"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Bed setup</span>
                    <input type="text" name="bed_setup" placeholder="e.g. 1 King Bed" maxlength="100">
                    <span class="ad-error" data-error="bed_setup"></span>
                </label>
            </div>
            <label class="ad-field">
                <span class="ad-label">Highlights <span class="ad-muted">(optional, separate with commas)</span></span>
                <input type="text" name="highlights" placeholder="e.g. Private plunge pool, Daybed terrace, Soaking tub" maxlength="500">
                <span class="ad-error" data-error="highlights"></span>
            </label>
            <div class="ad-field-row">
                <label class="ad-field">
                    <span class="ad-label">Price per night (₱)</span>
                    <input type="number" name="price_per_night" min="0" step="1" placeholder="e.g. 8500">
                    <span class="ad-error" data-error="price_per_night"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Availability status</span>
                    <select name="availability_status">
                        @foreach (\App\Models\Accommodation::STATUSES as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="ad-error" data-error="availability_status"></span>
                </label>
            </div>
            <p class="ad-muted ad-small">Photo: save it as <code>public/images/customer/villas/</code> followed by the name in lowercase with dashes, e.g. <code>luna-suite.jpg</code>. Until then guests see a placeholder.</p>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Add accommodation</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-dialogs')
@endsection
