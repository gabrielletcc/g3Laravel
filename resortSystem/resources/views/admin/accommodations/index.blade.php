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

    <div class="ad-split" data-crud="accommodation" data-noun="accommodation"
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

        {{-- Add and Edit share this panel: empty for Add, filled in for Edit. --}}
        <aside class="ad-card ad-panel" aria-labelledby="acc-form-title">
            <form data-form="accommodation" action="{{ route('admin.accommodations.store') }}" novalidate>
                <h2 class="ad-h3" id="acc-form-title" data-form-title>Add accommodation</h2>
                <p class="ad-muted ad-small ad-mt-0" data-form-sub
                   data-add-text="Fill in the details to list a new villa or room."
                   data-edit-text="Changes show on the customer’s Villas page.">Fill in the details to list a new villa or room.</p>

                <label class="ad-field">
                    <span class="ad-label">Accommodation name</span>
                    <input type="text" name="accommodation_name" placeholder="e.g. Luna Suite" maxlength="100">
                    <span class="ad-error" data-error="accommodation_name"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Description</span>
                    <textarea name="description" rows="3" placeholder="What guests should know about it" maxlength="1000"></textarea>
                    <span class="ad-error" data-error="description"></span>
                </label>
                <div class="ad-field-row">
                    <label class="ad-field">
                        <span class="ad-label">Capacity</span>
                        <input type="number" name="capacity" min="1" max="50" step="1" placeholder="e.g. 4">
                        <span class="ad-error" data-error="capacity"></span>
                    </label>
                    <label class="ad-field">
                        <span class="ad-label">Price per night (₱)</span>
                        <input type="number" name="price_per_night" min="0" step="1" placeholder="e.g. 8500">
                        <span class="ad-error" data-error="price_per_night"></span>
                    </label>
                </div>
                <label class="ad-field">
                    <span class="ad-label">Availability status</span>
                    <select name="availability_status">
                        @foreach (\App\Models\Accommodation::STATUSES as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="ad-error" data-error="availability_status"></span>
                </label>
                <div class="ad-modal-actions">
                    <button type="button" class="ad-btn" data-crud-cancel>Cancel</button>
                    <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Add accommodation</button>
                </div>
            </form>
        </aside>
    </div>
@endsection

@section('dialogs')
    @include('admin.partials.delete-dialogs')
@endsection
