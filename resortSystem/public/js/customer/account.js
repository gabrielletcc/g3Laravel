/*
 * "My reservations": buttons with data-open-dialog="<id>" open that <dialog>.
 * Closing (×, Escape, backdrop, data-dialog-close) is handled by policies.js.
 * The confirm button shows it's working so the form isn't sent twice.
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-open-dialog]').forEach(function (btn) {
        var dialog = document.getElementById(btn.dataset.openDialog);
        if (!dialog || typeof dialog.showModal !== 'function') return;
        btn.addEventListener('click', function () { dialog.showModal(); });
    });

    document.querySelectorAll('.cl-dialog form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var submit = form.querySelector('[type="submit"]');
            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Cancelling…';
            }
        });
    });
});
