{{--
    "Are you sure?" dialog. Add data-confirm="Question?" to a form.
    Optional: data-confirm-text, data-confirm-ok, data-confirm-cancel, data-confirm-danger
--}}
<dialog class="cl-dialog cl-dialog--sm cl-confirm" id="cl-confirm" aria-labelledby="cl-confirm-title" aria-describedby="cl-confirm-text">
    <div class="cl-dialog-inner">
        <header class="cl-dialog-head">
            <div>
                <p class="cl-eyebrow">Please confirm</p>
                <h2 class="cl-dialog-title" id="cl-confirm-title" data-confirm-title></h2>
            </div>
            <button type="button" class="cl-dialog-close" data-confirm-dismiss aria-label="Close">&times;</button>
        </header>
        <div class="cl-dialog-body">
            <p id="cl-confirm-text" data-confirm-body></p>
        </div>
        <footer class="cl-dialog-foot">
            <button type="button" class="cl-btn cl-btn--outline" data-confirm-dismiss data-confirm-cancel-label>Go back</button>
            <button type="button" class="cl-btn cl-btn--ink" data-confirm-accept>Confirm</button>
        </footer>
    </div>
</dialog>
