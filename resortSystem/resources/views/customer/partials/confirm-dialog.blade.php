{{--
    Shared "Are you sure?" dialog. Any form with data-confirm="<question>" shows it
    before sending (see public/js/customer/confirm.js). Optional attributes:
      data-confirm-text   a sentence under the question
      data-confirm-ok     label of the confirm button (default "Confirm")
      data-confirm-cancel label of the cancel button (default "Go back")
      data-confirm-danger present = red confirm button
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
