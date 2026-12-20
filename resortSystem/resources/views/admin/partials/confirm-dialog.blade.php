{{-- "Are you sure?" dialog, opened by askConfirm() in admin.js. --}}
<dialog class="ad-modal ad-modal-sm" id="dlg-confirm" aria-labelledby="dlg-confirm-title" aria-describedby="dlg-confirm-text">
    <div class="ad-modal-body">
        <h2 class="ad-modal-title" id="dlg-confirm-title" data-confirm-title></h2>
        <p class="ad-muted" id="dlg-confirm-text" data-confirm-text></p>
        <div class="ad-modal-actions">
            <button type="button" class="ad-btn" data-confirm-cancel>Cancel</button>
            <button type="button" class="ad-btn ad-btn-dark" data-confirm-ok>Confirm</button>
        </div>
    </div>
</dialog>
