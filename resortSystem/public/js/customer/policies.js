// Policy popups (data-policy links).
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
            // don't tick the checkbox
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

        // backdrop click
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) close(dialog);
        });

        dialog.addEventListener('close', function () {
            if (lastTrigger) lastTrigger.focus();
        });
    });
});
