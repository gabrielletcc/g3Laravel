/*
 * Confirmation before sending a form.
 * A form with data-confirm="<question>" opens #cl-confirm first (markup in
 * customer/partials/confirm-dialog.blade.php) and is only sent after "Confirm".
 * The browser's own field checks run before the dialog, so it never asks about
 * a form that can't be sent anyway.
 */
(function () {
    var dialog = document.getElementById('cl-confirm');
    if (!dialog || typeof dialog.showModal !== 'function') return; // no dialog support: forms send as usual

    var title = dialog.querySelector('[data-confirm-title]');
    var body = dialog.querySelector('[data-confirm-body]');
    var accept = dialog.querySelector('[data-confirm-accept]');
    var cancelLabel = dialog.querySelector('[data-confirm-cancel-label]');
    var pending = null; // { form, submitter, opener }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches || !form.matches('form[data-confirm]')) return;
        if (form.dataset.confirmed === '1') return; // already confirmed: let it through

        e.preventDefault();
        var d = form.dataset;
        title.textContent = d.confirm;
        body.textContent = d.confirmText || '';
        body.parentNode.hidden = !d.confirmText;
        accept.textContent = d.confirmOk || 'Confirm';
        cancelLabel.textContent = d.confirmCancel || 'Go back';
        accept.classList.toggle('cl-btn--danger', 'confirmDanger' in d);
        accept.classList.toggle('cl-btn--ink', !('confirmDanger' in d));

        pending = { form: form, submitter: e.submitter || null, opener: document.activeElement };
        dialog.returnValue = '';
        dialog.showModal();
        accept.focus();
    });

    accept.addEventListener('click', function () { dialog.close('ok'); });

    dialog.addEventListener('click', function (e) {
        // × and "Go back", or a click on the backdrop (the <dialog> element itself).
        if (e.target === dialog || e.target.closest('[data-confirm-dismiss]')) dialog.close();
    });

    dialog.addEventListener('close', function () {
        var p = pending;
        pending = null;
        if (!p) return;

        if (dialog.returnValue !== 'ok') {
            if (p.opener && p.opener.focus) p.opener.focus();
            return;
        }

        p.form.dataset.confirmed = '1';
        if (p.submitter) {
            p.submitter.disabled = true;
            p.submitter.classList.add('is-busy');
        }
        // A disabled button isn't sent with the form, so copy its name/value if it has one.
        if (p.submitter && p.submitter.name) {
            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = p.submitter.name;
            hidden.value = p.submitter.value;
            p.form.appendChild(hidden);
        }
        HTMLFormElement.prototype.submit.call(p.form);
    });

    // Coming back with the browser's Back button can restore the page as it was left.
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-confirmed]').forEach(function (form) {
            delete form.dataset.confirmed;
            form.querySelectorAll('.is-busy').forEach(function (b) { b.disabled = false; b.classList.remove('is-busy'); });
        });
    });
})();
