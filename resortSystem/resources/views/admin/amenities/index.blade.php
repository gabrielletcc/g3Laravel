{{-- Admin > Amenities. --}}
@extends('admin.layouts.app')

@section('title', 'Amenities')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Manage</p>
            <h1 class="ad-title">Amenities</h1>
            <p class="ad-lead">Add-ons guests can use during their stay, shown on the Experiences page.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#amenity-table', 'placeholder' => 'Search amenities'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-crud-add>+ Add amenity</button>
        </div>
    </header>

    <div data-crud="amenity" data-noun="amenity"
         data-consequence="It will be removed from the Experiences page and can’t be added to new bookings.">
        <div class="ad-card ad-table-wrap">
            <table class="ad-table" id="amenity-table" data-noun="amenities">
                <thead>
                    <tr><th>ID</th><th>Amenity</th><th>Description</th><th>Price per use</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @each('admin.amenities._row', $amenities, 'amenity')
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('dialogs')
    {{-- Add and Edit share this form. amenity_id is set by the database, so it isn't shown. --}}
    <dialog class="ad-modal" id="dlg-form" aria-labelledby="amenity-form-title">
        <form class="ad-modal-body" data-form="amenity" action="{{ route('admin.amenities.store') }}" novalidate>
            <h2 class="ad-modal-title" id="amenity-form-title" data-form-title>Add amenity</h2>
            <label class="ad-field">
                <span class="ad-label">Amenity name</span>
                <input type="text" name="amenity_name" placeholder="e.g. Sunset cruise" maxlength="100">
                <span class="ad-error" data-error="amenity_name"></span>
            </label>
            <label class="ad-field">
                <span class="ad-label">Description</span>
                <textarea name="description" rows="2" placeholder="e.g. 90-minute boat ride around the bay" maxlength="500"></textarea>
                <span class="ad-error" data-error="description"></span>
            </label>
            <label class="ad-field">
                <span class="ad-label">Price per use (₱)</span>
                <input type="number" name="price_per_use" min="0" step="1" placeholder="e.g. 2500">
                <span class="ad-error" data-error="price_per_use"></span>
            </label>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Add amenity</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-dialogs')
@endsection
