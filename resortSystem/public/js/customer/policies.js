/*
 * Policy pop-ups (partials/policy-dialogs.blade.php).
 * Links with data-policy="booking-terms" open <dialog id="policy-booking-terms">.
 * Closes with the × or Close button, the Escape key, or a click outside the box.
 * "I agree" ticks the checkbox named in data-dialog-agree, then closes.
 */
document.addEventListener('DOMContentLoaded', function () {
    var lastTrigger = null;

    function close(dialog) {
        if (!dialog.open) return;
        dialog.close();
    }

    document.querySelectorAll('[data-policy]').forEach(function (link) {
        var dialog = document.getElementById('policy-' + link.dataset.policy);
        if (!dialog || typeof dialog.showModal !== 'function') return;

        link.setAttribute('aria-haspopup', 'dialog');
        link.addEventListener('click', function (e) {
            // The link sits inside the checkbox label: don't let the click tick the box.
            e.preventDefault();
            e.stopPropagation();
            lastTrigger = link;
            dialog.showModal();
            dialog.querySelector('.cl-dialog-body').scrollTop = 0;
        });
    });

    document.querySelectorAll('.cl-dialog').forEach(function (dialog) {
        dialog.querySelectorAll('[data-dialog-close]').forEach(function (btn) {
            btn.addEventListener('click', function () { close(dialog); });
        });

        dialog.querySelectorAll('[data-dialog-agree]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var box = document.querySelector('input[type="checkbox"][name="' + btn.dataset.dialogAgree + '"]');
                if (box) {
                    box.checked = true;
                    box.dispatchEvent(new Event('change', { bubbles: true }));
                }
                close(dialog);
            });
        });

        // A click on the backdrop lands on the <dialog> element itself.
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) close(dialog);
        });

        dialog.addEventListener('close', function () {
            if (lastTrigger) lastTrigger.focus();
        });
    });
});
