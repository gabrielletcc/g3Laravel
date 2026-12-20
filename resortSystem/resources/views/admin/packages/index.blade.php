{{-- Admin > Packages. --}}
@extends('admin.layouts.app')

@section('title', 'Packages')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Manage</p>
            <h1 class="ad-title">Packages</h1>
            <p class="ad-lead">Bundled stays and tours customers can pick on the Book With Us page.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#package-table', 'placeholder' => 'Search packages'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-crud-add>+ Add package</button>
        </div>
    </header>

    <div data-crud="package" data-noun="package"
         data-consequence="It will be removed from the Book With Us page and can’t be picked for new bookings.">
        <div class="ad-card ad-table-wrap">
            <table class="ad-table" id="package-table" data-noun="packages">
                <thead>
                    <tr><th>Package</th><th>Inclusion details</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @each('admin.packages._row', $packages, 'package')
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('dialogs')
    {{-- Inclusions are typed one at a time, shown as tags, and stored one per line in inclusions_details. --}}
    <dialog class="ad-modal" id="dlg-form" aria-labelledby="package-form-title">
        <form class="ad-modal-body" data-form="package" action="{{ route('admin.packages.store') }}" novalidate>
            <h2 class="ad-modal-title" id="package-form-title" data-form-title>Add package</h2>
            <label class="ad-field">
                <span class="ad-label">Package name</span>
                <input type="text" name="package_name" placeholder="e.g. Romance Package" maxlength="100">
                <span class="ad-error" data-error="package_name"></span>
            </label>
            <label class="ad-field">
                <span class="ad-label">Description</span>
                <input type="text" name="description" placeholder="e.g. An intimate escape for couples" maxlength="500">
                <span class="ad-error" data-error="description"></span>
            </label>
            <div class="ad-field">
                <label class="ad-label" for="tag-input">Inclusion details</label>
                <div class="ad-tag-input" data-tag-input>
                    <input type="text" id="tag-input" placeholder="Type and press Enter…" autocomplete="off" maxlength="100">
                </div>
                <span class="ad-hint">Press Enter after each inclusion.</span>
                <span class="ad-error" data-error="inclusions"></span>
            </div>
            <label class="ad-field">
                <span class="ad-label">Price (₱)</span>
                <input type="number" name="price" min="0" step="1" placeholder="e.g. 11000">
                <span class="ad-error" data-error="price"></span>
            </label>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Add package</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-dialogs')
@endsection
