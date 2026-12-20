{{-- Delete dialogs (normal + blocked) for accommodations/amenities/packages. --}}
{{-- Delete · confirm --}}
<dialog class="ad-modal ad-modal-sm" id="dlg-delete" aria-labelledby="dlg-delete-title">
    <div class="ad-modal-body">
        <h2 class="ad-modal-title" id="dlg-delete-title">Delete “<span data-fill="name"></span>”?</h2>
        <p class="ad-muted"><span data-fill="consequence"></span> This can’t be undone.</p>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Cancel</button>
            <button type="button" class="ad-btn ad-btn-danger" data-confirm-delete>Delete <span data-fill="noun"></span></button>
        </div>
    </div>
</dialog>

{{-- Delete · blocked (accommodation still has bookings) --}}
<dialog class="ad-modal ad-modal-sm" id="dlg-delete-blocked" aria-labelledby="dlg-blocked-title">
    <div class="ad-modal-body">
        <h2 class="ad-modal-title" id="dlg-blocked-title"><span data-fill="name"></span> can’t be deleted</h2>
        <p class="ad-notice ad-notice-warn">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3l8 14H2L10 3zM10 8v4M10 14.5v.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span data-fill-html="blockedText"></span>
        </p>
        <p class="ad-muted">To stop new bookings, set its availability to Maintenance instead.</p>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-close>Close</button>
            <button type="button" class="ad-btn ad-btn-dark" data-set-maintenance>Set to Maintenance</button>
        </div>
    </div>
</dialog>
