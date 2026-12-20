{{--
    Shared "Are you sure?" dialog for the admin side (askConfirm() in public/js/admin.js).
    Page forms can use it with data-confirm="<question>" plus optional
    data-confirm-text, data-confirm-ok and data-confirm-danger.
--}}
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
