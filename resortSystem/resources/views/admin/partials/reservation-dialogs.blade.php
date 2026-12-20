{{-- Reservation dialogs + walk-in form. Filled in by admin.js. --}}

{{-- Approve --}}
<dialog class="ad-modal" id="dlg-approve" aria-labelledby="dlg-approve-title">
    <form class="ad-modal-body" data-form="approve" novalidate>
        <span class="ad-error ad-form-error" data-error="status"></span>
        <h2 class="ad-modal-title" id="dlg-approve-title">Approve reservation <span data-fill="code"></span>?</h2>
        <dl class="ad-summary">
            <div><dt>Guest</dt><dd data-fill="guest"></dd></div>
            <div><dt>Accommodation</dt><dd data-fill="accommodation"></dd></div>
            <div><dt>Dates</dt><dd data-fill="datesNights"></dd></div>
            <div><dt>Total price</dt><dd class="ad-strong" data-fill="total"></dd></div>
        </dl>
        <p class="ad-notice ad-notice-ok">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M5 10.5l3 3 7-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span><span data-fill="accommodation"></span> is free for these dates.</span>
        </p>
        <label class="ad-field">
            <span class="ad-label">Note to guest <small>(optional)</small></span>
            <textarea name="note" rows="2" placeholder="e.g. Early check-in is available."></textarea>
        </label>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Cancel</button>
            <button type="submit" class="ad-btn ad-btn-dark">Approve</button>
        </div>
    </form>
</dialog>

{{-- Approve · date conflict --}}
<dialog class="ad-modal" id="dlg-conflict" aria-labelledby="dlg-conflict-title">
    <div class="ad-modal-body">
        <h2 class="ad-modal-title" id="dlg-conflict-title">Can’t approve <span data-fill="code"></span></h2>
        <p class="ad-notice ad-notice-warn">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3l8 14H2L10 3zM10 8v4M10 14.5v.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span data-fill="conflictText"></span>
        </p>
        <p class="ad-muted">You can decline it, or ask the guest to change dates or move to another accommodation.</p>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Close</button>
            <button type="button" class="ad-btn ad-btn-danger" data-conflict-decline>Decline instead</button>
            <button type="button" class="ad-btn ad-btn-dark" disabled>Approve</button>
        </div>
    </div>
</dialog>

{{-- Decline --}}
<dialog class="ad-modal" id="dlg-decline" aria-labelledby="dlg-decline-title">
    <form class="ad-modal-body" data-form="decline" novalidate>
        <span class="ad-error ad-form-error" data-error="status"></span>
        <h2 class="ad-modal-title" id="dlg-decline-title">Decline reservation <span data-fill="code"></span>?</h2>
        <p class="ad-muted ad-mt-0" data-fill="oneLine"></p>
        <label class="ad-field">
            <span class="ad-label">Reason</span>
            <select name="reason" required>
                <option value="">Choose a reason…</option>
                @foreach (\App\Models\Reservation::DECLINE_REASONS as $reason)
                    <option>{{ $reason }}</option>
                @endforeach
            </select>
            <span class="ad-error" data-error="reason"></span>
        </label>
        <label class="ad-field">
            <span class="ad-label">Message to guest</span>
            <textarea name="message" rows="3" placeholder="Let the guest know what they can do next."></textarea>
        </label>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Keep pending</button>
            <button type="submit" class="ad-btn ad-btn-danger">Decline reservation</button>
        </div>
    </form>
</dialog>

{{-- Check in --}}
<dialog class="ad-modal" id="dlg-checkin" aria-labelledby="dlg-checkin-title">
    <form class="ad-modal-body" data-form="checkin" novalidate>
        <span class="ad-error ad-form-error" data-error="status"></span>
        <h2 class="ad-modal-title" id="dlg-checkin-title">Check in <span data-fill="guest"></span></h2>
        <dl class="ad-summary">
            <div><dt>Accommodation</dt><dd data-fill="accommodation"></dd></div>
            <div><dt>Reservation</dt><dd data-fill="code"></dd></div>
            <div><dt>Stay</dt><dd data-fill="datesNights"></dd></div>
            <div><dt>Total price</dt><dd class="ad-strong" data-fill="total"></dd></div>
        </dl>
        <label class="ad-check"><input type="checkbox" name="id_checked" value="1"> Guest’s ID checked at the front desk</label>
        <label class="ad-check"><input type="checkbox" name="paid" value="1"> Payment received in full</label>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Cancel</button>
            <button type="submit" class="ad-btn ad-btn-dark">Check in</button>
        </div>
    </form>
</dialog>

{{-- Check out --}}
<dialog class="ad-modal" id="dlg-checkout" aria-labelledby="dlg-checkout-title">
    <form class="ad-modal-body" data-form="checkout" novalidate>
        <span class="ad-error ad-form-error" data-error="status"></span>
        <h2 class="ad-modal-title" id="dlg-checkout-title">Check out <span data-fill="guest"></span></h2>
        <dl class="ad-summary">
            <div><dt>Accommodation</dt><dd data-fill="accommodation"></dd></div>
            <div><dt>Reservation</dt><dd data-fill="code"></dd></div>
            <div><dt>Stayed</dt><dd data-fill="datesNights"></dd></div>
            <div><dt>Total price</dt><dd class="ad-strong" data-fill="total"></dd></div>
        </dl>
        <label class="ad-field">
            <span class="ad-label">After check-out, set <span data-fill="accommodation"></span> to</span>
            <select name="after">
                <option value="available">Available</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </label>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Cancel</button>
            <button type="submit" class="ad-btn ad-btn-dark">Check out</button>
        </div>
    </form>
</dialog>

{{-- View: reservation details drawer --}}
<dialog class="ad-drawer" id="dlg-view" aria-labelledby="dlg-view-title">
    <div class="ad-drawer-body">
        <div class="ad-drawer-head">
            <div>
                <p class="ad-muted ad-small ad-mt-0" data-fill="code"></p>
                <h2 class="ad-drawer-title" id="dlg-view-title" data-fill="guest"></h2>
            </div>
            <button type="button" class="ad-icon-btn" data-close aria-label="Close">✕</button>
        </div>
        <div data-fill-html="chip"></div>
        <dl class="ad-summary ad-summary-stack">
            <div><dt>Accommodation</dt><dd data-fill="accommodationCap"></dd></div>
            <div><dt>Dates</dt><dd data-fill="datesRate"></dd></div>
            <div><dt>Amenities</dt><dd data-fill="amenityList"></dd></div>
            <div><dt>Total price</dt><dd class="ad-strong" data-fill="total"></dd></div>
            <div><dt>Contact</dt><dd data-fill="email"></dd></div>
        </dl>
        <h3 class="ad-subhead">History</h3>
        <ul class="ad-history" data-fill-html="history"></ul>
        <div class="ad-modal-actions" data-fill-html="drawerActions"></div>
    </div>
</dialog>

{{-- + Walk-in reservation (only on the Reservations page, which passes $customers) --}}
@isset($customers)
<dialog class="ad-drawer" id="dlg-walkin" aria-labelledby="dlg-walkin-title">
    <form class="ad-drawer-body" data-form="walkin" action="{{ route('admin.reservations.store') }}"
          data-availability-url="{{ route('admin.reservations.availability') }}" data-today="{{ $today }}" novalidate>
        <div class="ad-drawer-head">
            <h2 class="ad-drawer-title ad-drawer-title-sm" id="dlg-walkin-title">New walk-in reservation</h2>
            <button type="button" class="ad-icon-btn" data-close aria-label="Close">✕</button>
        </div>
        <label class="ad-field">
            <span class="ad-label">Guest</span>
            <input type="text" name="guest_name" list="ad-customer-list" placeholder="Search customers or add new…" autocomplete="off">
            <input type="hidden" name="user_id">
            <datalist id="ad-customer-list">
                @foreach ($customers as $customer)
                    <option value="{{ $customer->name }}" data-id="{{ $customer->user_id }}">{{ $customer->email }}</option>
                @endforeach
            </datalist>
            <span class="ad-hint" data-walkin-guest-hint>New guests are saved on the reservation only.</span>
            <span class="ad-error" data-error="guest_name"></span>
        </label>
        <div class="ad-field-row">
            <label class="ad-field">
                <span class="ad-label">Check-in</span>
                <input type="date" name="check_in_date" min="{{ $today }}">
                <span class="ad-error" data-error="check_in_date"></span>
            </label>
            <label class="ad-field">
                <span class="ad-label">Check-out</span>
                <input type="date" name="check_out_date" min="{{ $today }}">
                <span class="ad-error" data-error="check_out_date"></span>
            </label>
        </div>
        <label class="ad-field">
            <span class="ad-label">Accommodation</span>
            <select name="accommodation_id"></select>
            <span class="ad-hint">Only accommodations free for these dates are listed.</span>
            <span class="ad-error" data-error="accommodation_id"></span>
        </label>
        @if (! empty($amenities) && count($amenities))
            <fieldset class="ad-field ad-addons">
                <legend class="ad-label">Amenities <span class="ad-muted">(optional)</span></legend>
                @foreach ($amenities as $amenity)
                    <label class="ad-addon">
                        <span>
                            {{ $amenity->amenity_name }}
                            <small class="ad-muted">₱{{ number_format($amenity->price_per_use) }} / {{ $amenity->unit_label ?: 'use' }}</small>
                        </span>
                        <input type="number" name="amenities[{{ $amenity->amenity_id }}]" value="0" min="0" max="50" step="1" inputmode="numeric"
                               data-walkin-amenity data-id="{{ $amenity->amenity_id }}" data-name="{{ $amenity->amenity_name }}" data-price="{{ (float) $amenity->price_per_use }}"
                               aria-label="Quantity of {{ $amenity->amenity_name }}">
                    </label>
                @endforeach
                <span class="ad-error" data-error="amenities"></span>
            </fieldset>
        @endif
        <div class="ad-total-line">
            <span data-walkin-calc>—</span>
            <strong data-walkin-total>₱0</strong>
        </div>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Cancel</button>
            <button type="submit" class="ad-btn ad-btn-dark">Save reservation</button>
        </div>
    </form>
</dialog>
@endisset
