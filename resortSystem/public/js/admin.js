/* Admin side JS (all admin pages).
   Buttons save with fetch() and update the page without reloading. */
(function () {
    'use strict';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const money = (n) => '₱' + Math.round(Number(n) || 0).toLocaleString('en-US');
    const plural = (n, word) => `${n} ${word}${n === 1 ? '' : 's'}`;

    /* ---------------------------------------------------------------
       Server calls (api() adds CSRF + JSON headers)
       --------------------------------------------------------------- */
    const csrf = () => $('meta[name="csrf-token"]')?.content || '';

    /**
     * @returns {Promise<{ok: boolean, status: number, body: object}>}
     */
    async function api(url, { method = 'GET', data = null } = {}) {
        const options = {
            method,
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        };
        if (data) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        try {
            const res = await fetch(url, options);
            const body = await res.json().catch(() => ({}));
            if (res.status === 419 || res.status === 401) {
                toast('Your session has expired. Reloading…', { type: 'error' });
                setTimeout(() => location.reload(), 1500);
            }
            return { ok: res.ok, status: res.status, body };
        } catch (e) {
            toast('Can’t reach the server. Check your connection and try again.', { type: 'error' });
            return { ok: false, status: 0, body: {} };
        }
    }

    // 422 errors go under the fields, anything else is a toast
    function handleFailure(res, form = null) {
        if (res.status === 422 && res.body.errors) {
            const errors = {};
            const unplaced = [];
            Object.entries(res.body.errors).forEach(([key, messages]) => {
                const field = key.split('.')[0];          // inclusions.0 → inclusions
                if (form && $(`[data-error="${field}"]`, form)) errors[field] = errors[field] || messages[0];
                else unplaced.push(messages[0]);
            });
            if (form) showErrors(form, errors);
            unplaced.forEach((msg) => toast(msg, { type: 'error' }));
            return;
        }
        if (res.status && res.status !== 419 && res.status !== 401) {
            toast(res.body.message || 'Something went wrong. Please try again.', { type: 'error' });
        }
    }

    // disable the button while saving
    async function busy(el, work) {
        const target = el?.tagName === 'FORM' ? $('[type="submit"]', el) : el;
        target?.classList.add('is-busy');
        if (target) target.disabled = true;
        try {
            return await work();
        } finally {
            target?.classList.remove('is-busy');
            if (target) target.disabled = false;
        }
    }

    function formData(form) {
        const data = {};
        new FormData(form).forEach((value, key) => { data[key] = value; });
        return data;
    }

    function htmlToRow(html) {
        const tpl = document.createElement('template');
        tpl.innerHTML = html.trim();
        // <tr> has to be parsed inside a table
        if (!tpl.content.firstElementChild) {
            const t = document.createElement('table');
            t.innerHTML = `<tbody>${html}</tbody>`;
            return t.querySelector('tr');
        }
        return tpl.content.firstElementChild;
    }

    /* ---------------------------------------------------------------
       Dialogs
       --------------------------------------------------------------- */
    function openDialog(dlg) {
        if (dlg && !dlg.open) dlg.showModal();
    }

    function closeDialog(dlg) {
        if (dlg && dlg.open) dlg.close();
    }

    document.addEventListener('click', (e) => {
        const closer = e.target.closest('[data-close]');
        if (closer) closeDialog(closer.closest('dialog'));
        // backdrop click = click on the <dialog> itself
        if (e.target.tagName === 'DIALOG') closeDialog(e.target);
    });

    function fill(root, data) {
        $$('[data-fill]', root).forEach((el) => {
            if (el.dataset.fill in data) el.textContent = data[el.dataset.fill];
        });
        $$('[data-fill-html]', root).forEach((el) => {
            if (el.dataset.fillHtml in data) el.innerHTML = data[el.dataset.fillHtml];
        });
    }

    /* ---------------------------------------------------------------
       Confirm popup: if (await askConfirm({ title, text, ok, danger })) { ... }
       --------------------------------------------------------------- */
    function askConfirm({ title, text = '', ok = 'Confirm', danger = false }) {
        const dlg = $('#dlg-confirm');
        if (!dlg) return Promise.resolve(true);
        const okBtn = $('[data-confirm-ok]', dlg);
        $('[data-confirm-title]', dlg).textContent = title;
        const body = $('[data-confirm-text]', dlg);
        body.textContent = text;
        body.hidden = !text;
        okBtn.textContent = ok;
        okBtn.classList.toggle('ad-btn-danger', danger);
        okBtn.classList.toggle('ad-btn-dark', !danger);

        const opener = document.activeElement;
        dlg.returnValue = '';
        openDialog(dlg);
        okBtn.focus();
        return new Promise((resolve) => {
            dlg.addEventListener('close', () => {
                const yes = dlg.returnValue === 'ok';
                if (!yes) opener?.focus?.();
                resolve(yes);
            }, { once: true });
        });
    }

    $('#dlg-confirm [data-confirm-ok]')?.addEventListener('click', () => $('#dlg-confirm').close('ok'));
    $('#dlg-confirm [data-confirm-cancel]')?.addEventListener('click', () => $('#dlg-confirm').close());

    // normal forms: add data-confirm="Question?"
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!form.matches('form[data-confirm]') || form.dataset.confirmed === '1') return;
        e.preventDefault();
        const d = form.dataset;
        const yes = await askConfirm({ title: d.confirm, text: d.confirmText || '', ok: d.confirmOk || 'Confirm', danger: 'confirmDanger' in d });
        if (!yes) return;
        form.dataset.confirmed = '1';
        if (e.submitter) e.submitter.classList.add('is-loading');
        HTMLFormElement.prototype.submit.call(form);
    });

    /* ---------------------------------------------------------------
       Toasts (bottom right, 5s, optional Undo)
       --------------------------------------------------------------- */
    const TOAST_ICONS = {
        ok: '<path d="M5 10.5l3 3 7-7"/>',
        error: '<path d="M6 6l8 8M14 6l-8 8"/>',
        info: '<path d="M10 4v8M6.5 9l3.5 3.5L13.5 9M5 16h10"/>',
    };

    function toast(message, { type = 'ok', undo = null, duration = 5000 } = {}) {
        const host = $('#ad-toasts');
        if (!host) return;
        const el = document.createElement('div');
        el.className = `ad-toast ad-toast-${type}`;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        el.innerHTML = `<svg class="ad-toast-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${TOAST_ICONS[type]}</svg><span>${esc(message)}</span>`;

        const dismiss = () => {
            el.classList.add('is-leaving');
            setTimeout(() => el.remove(), 200);
        };

        if (undo) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ad-toast-undo';
            btn.textContent = 'Undo';
            btn.addEventListener('click', () => { dismiss(); undo(); });
            el.appendChild(btn);
        }

        host.appendChild(el);
        setTimeout(dismiss, duration);
    }

    if (window.AD_FLASH?.toast) toast(window.AD_FLASH.toast);

    /* ---------------------------------------------------------------
       Form errors (shown on save)
       --------------------------------------------------------------- */
    function clearErrors(form) {
        $$('[data-error]', form).forEach((el) => { el.textContent = ''; });
        $$('.has-error', form).forEach((el) => el.classList.remove('has-error'));
    }

    function showErrors(form, errors) {
        clearErrors(form);
        let first = null;
        Object.entries(errors).forEach(([key, msg]) => {
            const el = $(`[data-error="${key}"]`, form);
            if (!el) return;
            el.textContent = msg;
            const field = el.closest('.ad-field');
            if (field) field.classList.add('has-error');
            first = first || field?.querySelector('input:not([type=hidden]), select, textarea');
        });
        if (first) first.focus();
        return Object.keys(errors).length === 0;
    }

    /* ---------------------------------------------------------------
       Tables: search, filter pills, empty state (client side only)
       --------------------------------------------------------------- */
    const tableState = new Map();

    function stateFor(table) {
        if (!tableState.has(table)) tableState.set(table, { q: '', chip: 'all' });
        return tableState.get(table);
    }

    function dataRows(table) {
        return $$('tbody tr', table).filter((tr) => !tr.classList.contains('ad-empty-tr') && !tr.classList.contains('ad-empty-row'));
    }

    function refreshTable(table) {
        if (!table || !table.id) return;
        const state = stateFor(table);
        const noun = table.dataset.noun || 'items';
        const q = state.q.trim().toLowerCase();
        const rows = dataRows(table);
        let shown = 0;

        rows.forEach((tr) => {
            const matchesQ = !q || tr.textContent.toLowerCase().includes(q);
            const matchesChip = state.chip === 'all' || tr.dataset.filter === state.chip;
            tr.hidden = !(matchesQ && matchesChip);
            if (!tr.hidden) shown++;
        });

        $('.ad-empty-tr', table)?.remove();
        if (shown === 0) {
            const cols = table.tHead.rows[0].cells.length;
            const chipBtn = $(`[data-chips-for="#${table.id}"] [data-chip="${state.chip}"]`);
            const chipName = chipBtn && state.chip !== 'all' ? chipBtn.firstChild.textContent.replace('·', '').trim().toLowerCase() : '';
            const title = q ? `No ${noun} match “${state.q.trim()}”` : `No ${chipName ? chipName + ' ' : ''}${noun} yet`;
            const help = q ? `Check the spelling or clear the search to see all ${noun}.` : (chipName ? 'Try another filter to see more.' : 'Use the button above to add the first one.');
            const tr = document.createElement('tr');
            tr.className = 'ad-empty-tr';
            tr.innerHTML = `<td class="ad-empty" colspan="${cols}">
                <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="9" cy="9" r="5.5" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <strong>${esc(title)}</strong><p>${esc(help)}</p>
                ${q || chipName ? `<button type="button" class="ad-btn" data-empty-reset>${q ? 'Clear search' : `Show all ${esc(noun)}`}</button>` : ''}</td>`;
            $('tbody', table).appendChild(tr);
            $('[data-empty-reset]', tr)?.addEventListener('click', () => {
                if (q) {
                    state.q = '';
                    const input = $(`[data-search="#${table.id}"]`);
                    if (input) { input.value = ''; input.focus(); }
                } else {
                    setChip(table, 'all');
                }
                refreshTable(table);
            });
        }

        const chips = $(`[data-chips-for="#${table.id}"]`);
        if (chips) {
            $$('[data-chip]', chips).forEach((btn) => {
                const key = btn.dataset.chip;
                const count = key === 'all' ? rows.length : rows.filter((tr) => tr.dataset.filter === key).length;
                const span = $('[data-count]', btn);
                if (span) span.textContent = count;
            });
        }

        const showing = $(`[data-showing="#${table.id}"]`);
        if (showing) showing.textContent = `Showing ${shown} of ${rows.length} ${noun}`;
    }

    function setChip(table, key) {
        const chips = $(`[data-chips-for="#${table.id}"]`);
        if (!chips) return;
        stateFor(table).chip = key;
        $$('[data-chip]', chips).forEach((btn) => {
            const on = btn.dataset.chip === key;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    }

    $$('[data-search]').forEach((input) => {
        const table = $(input.dataset.search);
        if (!table) return;
        input.addEventListener('input', () => {
            stateFor(table).q = input.value;
            refreshTable(table);
        });
    });

    $$('[data-chips-for]').forEach((chips) => {
        const table = $(chips.dataset.chipsFor);
        if (!table) return;
        chips.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-chip]');
            if (!btn) return;
            setChip(table, btn.dataset.chip);
            refreshTable(table);
        });

        // ?status=pending preselects a pill
        const wanted = new URLSearchParams(location.search).get('status');
        if (wanted && $(`[data-chip="${wanted}"]`, chips)) setChip(table, wanted);
    });

    $$('table[id][data-noun]').forEach(refreshTable);

    function flash(el) {
        el.classList.add('is-flash');
        setTimeout(() => el.classList.remove('is-flash'), 1200);
    }

    /* ---------------------------------------------------------------
       Sidebar: mobile menu + logout popover
       --------------------------------------------------------------- */
    const menuToggle = $('[data-menu-toggle]');
    if (menuToggle) {
        const sidebar = $('[data-sidebar]');
        menuToggle.addEventListener('click', () => {
            const open = !sidebar.classList.contains('is-open');
            sidebar.classList.toggle('is-open', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            $('[data-menu-label]', menuToggle).textContent = open ? 'Close' : 'Menu';
        });
    }

    const logoutToggle = $('[data-logout-toggle]');
    const logoutPop = $('#ad-logout-pop');
    if (logoutToggle && logoutPop) {
        const setPop = (open) => {
            logoutPop.hidden = !open;
            logoutToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        logoutToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            setPop(logoutPop.hidden);
        });
        $('[data-logout-cancel]', logoutPop).addEventListener('click', () => setPop(false));
        document.addEventListener('click', (e) => {
            if (!logoutPop.hidden && !logoutPop.contains(e.target)) setPop(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setPop(false);
        });
    }

    /* ---------------------------------------------------------------
       Reservations (dashboard + reservations page).
       Row data is in data-res (ReservationResource).
       --------------------------------------------------------------- */
    const STATUS = {
        pending: 'Pending', approved: 'Approved', checked_in: 'Checked in', checked_out: 'Checked out',
        declined: 'Declined', cancelled: 'Cancelled',
    };
    const chipHtml = (status) => `<span class="ad-chip ad-chip-${status}">${STATUS[status] || esc(status)}</span>`;
    // same labels as the Paid/Unpaid chip in admin/reservations/_row.blade.php
    const payChipHtml = (paid) => paid
        ? ' <span class="ad-chip ad-chip-paid">Paid</span>'
        : ' <span class="ad-chip ad-chip-unpaid">Unpaid</span>';
    const btn = (action, label, cls = 'ad-btn-sm') => `<button type="button" class="ad-btn ${cls}" data-action="${action}">${label}</button>`;

    const RES = new Map();
    $$('[data-res]').forEach((el) => {
        try { RES.set(el.dataset.row, JSON.parse(el.dataset.res)); } catch (e) { /* ignore malformed */ }
    });

    const toDate = (s) => new Date(s + 'T00:00:00');
    const md = (s) => toDate(s).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });

    function range(r, withYear = false) {
        const a = toDate(r.check_in);
        const b = toDate(r.check_out);
        const end = a.getMonth() === b.getMonth() ? b.getDate() : md(r.check_out);
        return `${md(r.check_in)} – ${end}${withYear ? ', ' + b.getFullYear() : ''}`;
    }

    // keep in sync with admin/partials/reservation-actions.blade.php
    function actionsHtml(r, mode) {
        if (mode === 'view') return btn('view', 'View');
        if (mode === 'arrival') {
            if (r.status === 'approved') return btn('checkin', 'Check in', 'ad-btn-dark');
            if (r.status === 'checked_in') return btn('checkout', 'Check out', '');
            return chipHtml(r.status);
        }
        if (mode === 'approval' && r.status !== 'pending') {
            const next = r.status === 'approved' ? btn('checkin', 'Check in') : btn('view', 'View');
            return chipHtml(r.status) + next;
        }
        switch (r.status) {
            case 'pending': return btn('approve', 'Approve', 'ad-btn-sm ad-btn-dark') + btn('decline', 'Decline');
            case 'approved': return btn('checkin', 'Check in') + btn('view', 'View');
            case 'checked_in': return btn('checkout', 'Check out') + btn('view', 'View');
            default: return btn('view', 'View');
        }
    }

    function details(r) {
        let drawerActions = '';
        if (r.status === 'pending') drawerActions = btn('decline', 'Decline', '') + btn('approve', 'Approve', 'ad-btn-dark');
        if (r.status === 'approved') drawerActions = btn('checkin', 'Check in', 'ad-btn-dark');
        if (r.status === 'checked_in') drawerActions = btn('checkout', 'Check out', 'ad-btn-dark');

        return {
            code: r.code,
            guest: r.guest,
            email: r.email,
            contact: [r.email !== '—' ? r.email : '', r.mobile].filter(Boolean).join(' · ') || '—',
            party: r.party || '—',
            packageName: r.package || 'None',
            payment: r.payment || '—',
            requests: r.requests || 'None',
            accommodation: r.accommodation,
            total: money(r.total),
            datesNights: `${range(r)} · ${plural(r.nights, 'night')}`,
            oneLine: `${r.guest} · ${r.accommodation} · ${range(r)}`,
            accommodationCap: r.capacity ? `${r.accommodation} · up to ${r.capacity} guests` : r.accommodation,
            datesRate: `${range(r, true)} · ${plural(r.nights, 'night')} × ${money(r.price_per_night)}`,
            amenityList: (r.amenities || []).length ? r.amenities.map((a) => `${a.quantity}× ${a.name} (${money(a.subtotal)})`).join(', ') : 'None',
            chip: chipHtml(r.status),
            history: r.history.map((h) => `<li><span class="ad-dot ad-dot-gold" aria-hidden="true"></span><span>${esc(h.text)}<small>${esc(h.when)}</small></span></li>`).join(''),
            drawerActions,
        };
    }

    function setPending(count) {
        if (typeof count !== 'number') return;
        $$('[data-pending-badge]').forEach((el) => { el.textContent = count; el.hidden = count === 0; });
        $$('[data-pending-count]').forEach((el) => { el.textContent = count; });
    }

    // save the new data and redraw the row
    function applyReservation(r, pendingCount) {
        RES.set(r.code, r);
        $$(`[data-row="${r.code}"]`).forEach((row) => {
            row.dataset.res = JSON.stringify(r);
            const status = $('.js-status', row);
            if (status) status.innerHTML = chipHtml(r.status) + payChipHtml(r.paid);
            $$('.js-actions', row).forEach((cell) => { cell.innerHTML = actionsHtml(r, cell.dataset.mode); });
            if (row.hasAttribute('data-filter')) row.dataset.filter = r.status;
            flash(row);
            refreshTable(row.closest('table'));
        });
        setPending(pendingCount);
    }

    let current = null; // reservation the open dialog is about

    function openConflict(r, message) {
        fill($('#dlg-conflict'), { code: r.code, conflictText: message });
        openDialog($('#dlg-conflict'));
    }

    function prepareForm(dialogId, r) {
        const dlg = $(dialogId);
        const form = $('form', dlg);
        form.reset();
        clearErrors(form);
        fill(dlg, details(r));
        openDialog(dlg);
    }

    const actions = {
        approve(r) {
            if (r.conflict) return openConflict(r, r.conflict);
            prepareForm('#dlg-approve', r);
        },
        decline: (r) => prepareForm('#dlg-decline', r),
        checkin: (r) => prepareForm('#dlg-checkin', r),
        checkout: (r) => prepareForm('#dlg-checkout', r),
        view(r) {
            const dlg = $('#dlg-view');
            fill(dlg, details(r));
            openDialog(dlg);
        },
    };

    document.addEventListener('click', (e) => {
        const button = e.target.closest('[data-action]');
        if (!button) return;
        const drawer = button.closest('#dlg-view');
        const code = drawer ? current?.code : button.closest('[data-row]')?.dataset.row;
        const r = RES.get(code);
        if (!r || !actions[button.dataset.action]) return;
        if (drawer) closeDialog(drawer);
        current = r;
        actions[button.dataset.action](r);
    });

    $('[data-conflict-decline]')?.addEventListener('click', () => {
        closeDialog($('#dlg-conflict'));
        actions.decline(current);
    });

    // submit a status dialog
    function onStatusSubmit(name, urlKey, buildData, after) {
        const form = $(`[data-form="${name}"]`);
        if (!form) return;
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const r = current;
            busy(form, async () => {
                const res = await api(r.urls[urlKey], { method: 'PATCH', data: buildData(form) });
                if (res.ok) {
                    closeDialog(form.closest('dialog'));
                    applyReservation(res.body.reservation, res.body.pending_count);
                    after(res.body);
                } else if (res.status === 409) {
                    closeDialog(form.closest('dialog'));
                    openConflict(r, res.body.message);
                } else {
                    handleFailure(res, form);
                }
            });
        });
    }

    onStatusSubmit('approve', 'approve', (f) => ({ note: f.note.value }), (body) => {
        const r = body.reservation;
        toast(body.message, {
            undo: async () => {
                const res = await api(r.urls.undo, { method: 'PATCH' });
                if (res.ok) {
                    applyReservation(res.body.reservation, res.body.pending_count);
                    toast(res.body.message, { type: 'info' });
                } else handleFailure(res);
            },
        });
    });

    onStatusSubmit('decline', 'decline', (f) => ({ reason: f.reason.value, message: f.message.value }), (body) => toast(body.message, { type: 'error' }));
    onStatusSubmit('checkin', 'checkin', (f) => ({ id_checked: f.id_checked.checked, paid: f.paid.checked }), (body) => toast(body.message));
    onStatusSubmit('checkout', 'checkout', (f) => ({ after: f.after.value }), (body) => toast(body.message));

    /* ---------- + Walk-in reservation ---------- */
    // Same steps as the online booking: stay & group -> villa -> package & amenities -> guest details -> payment.
    const walkin = $('[data-form="walkin"]');
    if (walkin) {
        const select = walkin.accommodation_id;
        const packageSelect = walkin.package_id || null;
        const today = walkin.dataset.today;
        const villaHint = $('[data-walkin-villa-hint]', walkin);
        const villaHintText = villaHint.textContent;
        const addDays = (s, n) => { const d = toDate(s); d.setDate(d.getDate() + n); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`; };
        let free = [];
        let lookup = 0;

        const nights = () => {
            const ci = walkin.check_in_date.value;
            const co = walkin.check_out_date.value;
            return ci && co && co > ci ? Math.round((toDate(co) - toDate(ci)) / 864e5) : 0;
        };
        const guests = () => Math.max(1, parseInt(walkin.elements.adults.value, 10) || 0) + Math.max(0, parseInt(walkin.elements.children.value, 10) || 0);

        const amenityInputs = $$('[data-walkin-amenity]', walkin);
        const pickedAmenities = () => amenityInputs
            .map((i) => ({ id: i.dataset.id, name: i.dataset.name, qty: Math.max(0, parseInt(i.value, 10) || 0), price: Number(i.dataset.price) }))
            .filter((a) => a.qty > 0);
        const pickedPackage = () => {
            const opt = packageSelect?.selectedOptions[0];
            return opt && opt.value ? { name: opt.textContent.split(' · ')[0], price: Number(opt.dataset.price) } : null;
        };

        const updateTotal = () => {
            const acc = free.find((a) => String(a.id) === select.value);
            const n = nights();
            const pkg = pickedPackage();
            const picked = pickedAmenities();
            const extras = picked.reduce((sum, a) => sum + a.qty * a.price, 0);
            const parts = [];
            if (acc && n) parts.push(`${plural(n, 'night')} × ${money(acc.price)}`);
            if (pkg) parts.push(`package ${money(pkg.price)}`);
            if (picked.length) parts.push(`amenities ${money(extras)}`);
            $('[data-walkin-calc]', walkin).textContent = parts.join(' + ') || '—';
            $('[data-walkin-total]', walkin).textContent = money((acc && n ? acc.price * n : 0) + (pkg ? pkg.price : 0) + extras);
        };
        amenityInputs.forEach((i) => i.addEventListener('input', updateTotal));
        packageSelect?.addEventListener('change', updateTotal);

        // free villas for the dates that fit the group, best fit first
        const loadAvailability = async () => {
            const ci = walkin.check_in_date.value;
            const co = walkin.check_out_date.value;
            const keep = select.value;
            const ticket = ++lookup;
            villaHint.textContent = villaHintText;

            if (!nights()) {
                free = [];
                select.innerHTML = '<option value="">Pick check-in and check-out first</option>';
                return updateTotal();
            }

            select.innerHTML = '<option value="">Checking availability…</option>';
            const url = `${walkin.dataset.availabilityUrl}?check_in_date=${ci}&check_out_date=${co}&guests=${guests()}`;
            const res = await api(url);
            if (ticket !== lookup) return; // a newer lookup is running

            free = res.ok ? res.body.accommodations : [];
            select.innerHTML = free.length
                ? free.map((a) => `<option value="${a.id}">${esc(a.name)} · up to ${a.capacity} · ${money(a.price)} / night</option>`).join('')
                : `<option value="">No villa is free for ${plural(guests(), 'guest')} on these dates</option>`;
            if (free.some((a) => String(a.id) === keep)) select.value = keep;
            else if (free.length) villaHint.textContent = `Suggested for ${plural(guests(), 'guest')}: ${free[0].name}. Only villas that are free and fit the group are listed.`;
            updateTotal();
        };

        walkin.check_in_date.addEventListener('change', () => {
            if (walkin.check_in_date.value && walkin.check_out_date.value <= walkin.check_in_date.value) {
                walkin.check_out_date.value = addDays(walkin.check_in_date.value, 1);
            }
            walkin.check_out_date.min = walkin.check_in_date.value || today;
            loadAvailability();
        });
        walkin.check_out_date.addEventListener('change', loadAvailability);
        walkin.elements.adults.addEventListener('change', loadAvailability);
        walkin.elements.children.addEventListener('change', loadAvailability);
        select.addEventListener('change', updateTotal);

        // pick an existing customer: link the booking and fill in their details
        const hint = $('[data-walkin-guest-hint]', walkin);
        walkin.customer_search.addEventListener('input', () => {
            const match = $$('#ad-customer-list option').find((o) => o.value.toLowerCase() === walkin.customer_search.value.trim().toLowerCase());
            walkin.user_id.value = match ? match.dataset.id : '';
            hint.textContent = match ? `Existing customer · ${match.textContent}` : 'New guests are saved on the reservation only.';
            if (!match) return;
            const [first, ...others] = match.value.trim().split(/\s+/);
            walkin.first_name.value = first || '';
            walkin.last_name.value = others.join(' ');
            walkin.email.value = match.dataset.email || '';
            if (match.dataset.mobile) walkin.mobile_number.value = match.dataset.mobile;
        });

        $$('[data-open-walkin]').forEach((b) => b.addEventListener('click', () => {
            walkin.reset();
            clearErrors(walkin);
            walkin.user_id.value = '';
            hint.textContent = 'New guests are saved on the reservation only.';
            walkin.check_in_date.value = today;
            walkin.check_out_date.value = addDays(today, 1);
            walkin.check_out_date.min = today;
            loadAvailability();
            openDialog($('#dlg-walkin'));
        }));

        walkin.addEventListener('submit', async (e) => {
            e.preventDefault();
            const guest = `${walkin.first_name.value.trim()} ${walkin.last_name.value.trim()}`.trim();
            const villa = select.selectedOptions[0]?.value ? select.selectedOptions[0].textContent.split(' · ')[0] : '';
            const picked = pickedAmenities();
            const pkg = pickedPackage();
            const yes = await askConfirm({
                title: guest ? `Create a walk-in reservation for ${guest}?` : 'Create this walk-in reservation?',
                text: [
                    villa,
                    walkin.check_in_date.value && walkin.check_out_date.value ? range({ check_in: walkin.check_in_date.value, check_out: walkin.check_out_date.value }, true) : '',
                    plural(guests(), 'guest'),
                    pkg ? pkg.name : '',
                    picked.map((a) => `${a.qty}× ${a.name}`).join(', '),
                    `Total ${$('[data-walkin-total]', walkin).textContent} · ${walkin.payment_method.selectedOptions[0]?.textContent || ''}`,
                ].filter(Boolean).join(' · '),
                ok: 'Create reservation',
            });
            if (!yes) return;
            busy(walkin, async () => {
                // Sent as JSON, so the "amenities[3]" inputs are rebuilt as one amenities object.
                const data = Object.fromEntries(Object.entries(formData(walkin)).filter(([k]) => !k.startsWith('amenities[') && k !== 'customer_search'));
                data.amenities = Object.fromEntries(pickedAmenities().map((a) => [a.id, a.qty]));
                const res = await api(walkin.action, { method: 'POST', data });
                if (!res.ok) return handleFailure(res, walkin);

                const r = res.body.reservation;
                RES.set(r.code, r);
                const table = $('#res-table');
                if (table) {
                    const tr = htmlToRow(res.body.html);
                    $('tbody', table).prepend(tr);
                    flash(tr);
                    refreshTable(table);
                }
                closeDialog($('#dlg-walkin'));
                toast(res.body.message);
            });
        });
    }

    /* ---------------------------------------------------------------
       Accommodations / Amenities / Packages: add, edit, delete
       --------------------------------------------------------------- */

    /* Inclusions tag input (Enter adds, Backspace removes) */
    const tagBox = $('[data-tag-input]');
    const tagInput = tagBox && (() => {
        const input = $('input', tagBox);
        let tags = [];

        const render = () => {
            $$('.ad-tag-pill', tagBox).forEach((el) => el.remove());
            tags.forEach((t, i) => {
                const pill = document.createElement('span');
                pill.className = 'ad-tag-pill';
                pill.innerHTML = `${esc(t)}<button type="button" aria-label="Remove ${esc(t)}" data-i="${i}">✕</button>`;
                tagBox.insertBefore(pill, input);
            });
        };

        const add = () => {
            const value = input.value.replace(/\s+/g, ' ').trim();
            if (value && !tags.some((t) => t.toLowerCase() === value.toLowerCase())) tags.push(value);
            input.value = '';
            render();
        };

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); add(); }
            if (e.key === 'Backspace' && !input.value && tags.length) { tags.pop(); render(); }
        });
        input.addEventListener('blur', add);
        tagBox.addEventListener('click', (e) => {
            const x = e.target.closest('button[data-i]');
            if (x) { tags.splice(Number(x.dataset.i), 1); render(); input.focus(); }
            else input.focus();
        });

        return {
            set(list) { tags = [...list]; input.value = ''; render(); },
            get() { add(); return [...tags]; },
        };
    })();

    $$('[data-crud]').forEach((root) => {
        const kind = root.dataset.crud;
        const noun = root.dataset.noun;
        const table = $('table', root);
        const form = $(`[data-form="${kind}"]`);
        const dialog = form.closest('dialog');   // null when the form sits in a side panel
        const panel = form.closest('.ad-panel');
        let editing = null;   // the <tr> being edited, or null for Add
        let deleting = null;

        const itemOf = (tr) => JSON.parse(tr.dataset.item);

        function setMode(tr) {
            editing = tr;
            $('[data-form-title]', form).textContent = tr ? `Edit ${noun}` : `Add ${noun}`;
            $('[data-submit-label]', form).textContent = tr ? 'Save changes' : `Add ${noun}`;
            const sub = $('[data-form-sub]', form);
            if (sub) sub.textContent = tr ? sub.dataset.editText : sub.dataset.addText;
            $$('tr.is-selected', table).forEach((row) => row.classList.remove('is-selected'));
            if (tr) tr.classList.add('is-selected');
            panel?.classList.toggle('is-editing', !!tr);
        }

        function startForm(tr) {
            form.reset();
            clearErrors(form);
            const item = tr ? itemOf(tr) : {};
            Object.entries(item).forEach(([key, value]) => {
                const field = form.elements[key];
                if (field && !(field instanceof RadioNodeList)) field.value = value ?? '';
            });
            tagInput?.set(item.inclusions || []);
            setMode(tr);

            if (dialog) openDialog(dialog);
            else if (window.innerWidth <= 1200) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const first = $('input:not([type=hidden]), textarea', form);
            first?.focus({ preventScroll: !dialog && window.innerWidth > 1200 });
        }

        function resetPanel() {
            form.reset();
            clearErrors(form);
            setMode(null);
        }

        $$('[data-crud-add]').forEach((b) => b.addEventListener('click', () => startForm(null)));
        $('[data-crud-cancel]', form)?.addEventListener('click', resetPanel);

        root.addEventListener('click', (e) => {
            const tr = e.target.closest('tr[data-item]');
            if (!tr) return;
            if (e.target.closest('[data-crud-edit]')) startForm(tr);
            if (e.target.closest('[data-crud-delete]')) askDelete(tr);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = formData(form);
            if (tagInput) data.inclusions = tagInput.get();
            const target = editing;

            const label = target ? target.dataset.name : ($('input:not([type=hidden])', form)?.value.trim() || '');
            const yes = await askConfirm(target
                ? { title: `Save changes to “${label}”?`, text: `The updated ${noun} is shown to staff and guests right away.`, ok: 'Save changes' }
                : { title: label ? `Add “${label}”?` : `Add this ${noun}?`, text: `The new ${noun} is listed right away.`, ok: `Add ${noun}` });
            if (!yes) return;

            busy(form, async () => {
                const res = await api(target ? target.dataset.updateUrl : form.action, {
                    method: target ? 'PUT' : 'POST',
                    data,
                });
                if (!res.ok) return handleFailure(res, form);

                const tr = htmlToRow(res.body.html);
                if (target) target.replaceWith(tr);
                else $('tbody', table).appendChild(tr);
                flash(tr);
                refreshTable(table);

                if (dialog) closeDialog(dialog);
                if (panel) resetPanel();
                toast(res.body.message);
            });
        });

        function askDelete(tr) {
            deleting = tr;
            const name = tr.dataset.name;

            // has bookings, can't delete (server checks too)
            if (tr.dataset.active) {
                const codes = tr.dataset.active.split(', ');
                fill($('#dlg-delete-blocked'), {
                    name,
                    blockedText: `It has <strong>${plural(codes.length, 'upcoming reservation')}</strong> (${esc(tr.dataset.active)}). Guests would lose their booking.`,
                });
                $('[data-set-maintenance]').hidden = itemOf(tr).availability_status === 'maintenance';
                openDialog($('#dlg-delete-blocked'));
                return;
            }

            fill($('#dlg-delete'), { name, consequence: root.dataset.consequence, noun });
            openDialog($('#dlg-delete'));
        }

        const confirmDelete = $('[data-confirm-delete]');
        confirmDelete?.addEventListener('click', () => {
            const tr = deleting;
            if (!tr) return;
            busy(confirmDelete, async () => {
                const res = await api(tr.dataset.deleteUrl, { method: 'DELETE' });
                closeDialog($('#dlg-delete'));

                if (res.status === 409 && res.body.blocked) {
                    fill($('#dlg-delete-blocked'), { name: tr.dataset.name, blockedText: esc(res.body.message) });
                    openDialog($('#dlg-delete-blocked'));
                    return;
                }
                if (!res.ok) return handleFailure(res);

                if (tr === editing) resetPanel();
                tr.remove();
                refreshTable(table);
                toast(res.body.message);
                deleting = null;
            });
        });

        const setMaintenance = $('[data-set-maintenance]');
        setMaintenance?.addEventListener('click', async () => {
            const tr = deleting;
            if (!tr) return;
            const yes = await askConfirm({
                title: `Set ${tr.dataset.name} to Maintenance?`,
                text: 'Guests can’t book it until you change its availability back. Existing reservations stay as they are.',
                ok: 'Set to Maintenance',
            });
            if (!yes) return;
            busy(setMaintenance, async () => {
                const res = await api(tr.dataset.maintenanceUrl, { method: 'PATCH' });
                closeDialog($('#dlg-delete-blocked'));
                if (!res.ok) return handleFailure(res);

                const fresh = htmlToRow(res.body.html);
                tr.replaceWith(fresh);
                flash(fresh);
                refreshTable(table);
                toast(res.body.message);
            });
        });
    });

    /* ---------------------------------------------------------------
       Users (admin only)
       --------------------------------------------------------------- */
    const userForm = $('[data-form="user"]');
    if (userForm) {
        const table = $('#user-table');
        const ROLE = { admin: 'Admin', employee: 'Employee', customer: 'Customer' };
        const itemOf = (tr) => JSON.parse(tr.dataset.item);
        let editing = null;
        let resetting = null;

        function showTemp(body) {
            fill($('#dlg-temp'), {
                temp: body.temporary_password,
                tempFor: `For ${body.user.name} (${body.user.username}). Give it to them to sign in.`,
            });
            $('[data-copy-temp]').textContent = 'Copy';
            openDialog($('#dlg-temp'));
        }

        function openUserForm(tr) {
            editing = tr;
            userForm.reset();
            clearErrors(userForm);
            const u = tr ? itemOf(tr) : { role: 'employee' };
            const isSelf = tr?.dataset.self === '1';
            userForm.name.value = u.name || '';
            userForm.username.value = u.username || '';
            userForm.email.value = u.email || '';
            $$('input[name="role"]', userForm).forEach((r) => { r.checked = r.value === u.role; r.disabled = isSelf; });

            // can't change your own role
            $('[data-role-picker]', userForm).hidden = isSelf;
            const locked = $('[data-role-locked]', userForm);
            locked.hidden = !isSelf;
            if (isSelf) $('select', locked).innerHTML = `<option>${ROLE[u.role]}</option>`;

            $('[data-new-only]', userForm).hidden = !!tr;
            $('[data-form-title]', userForm).textContent = tr ? `Edit ${u.name}` : 'Add user';
            $('[data-submit-label]', userForm).textContent = tr ? 'Save changes' : 'Create user';
            openDialog($('#dlg-user'));
        }

        $('[data-user-add]').addEventListener('click', () => openUserForm(null));

        table.addEventListener('click', (e) => {
            const tr = e.target.closest('tr[data-item]');
            if (!tr) return;
            if (e.target.closest('[data-user-edit]')) openUserForm(tr);
            if (e.target.closest('[data-user-reset]')) {
                resetting = tr;
                fill($('#dlg-reset'), { name: tr.dataset.name });
                openDialog($('#dlg-reset'));
            }
        });

        userForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const target = editing;
            const data = formData(userForm); // disabled role radios are left out for your own account

            const who = userForm.name.value.trim() || userForm.username.value.trim();
            const role = ROLE[data.role] || '';
            const yes = await askConfirm(target
                ? { title: `Save changes to ${target.dataset.name}?`, text: role && data.role !== itemOf(target).role ? `Their role changes to ${role}.` : '', ok: 'Save changes' }
                : { title: who ? `Create an account for ${who}?` : 'Create this user?', text: `${role ? `${role} account. ` : ''}You’ll get a temporary password to give them.`, ok: 'Create user' });
            if (!yes) return;

            busy(userForm, async () => {
                const res = await api(target ? target.dataset.updateUrl : userForm.action, {
                    method: target ? 'PUT' : 'POST',
                    data,
                });
                if (!res.ok) return handleFailure(res, userForm);

                const tr = htmlToRow(res.body.html);
                if (target) target.replaceWith(tr);
                else $('tbody', table).appendChild(tr);
                flash(tr);
                refreshTable(table);
                closeDialog($('#dlg-user'));
                toast(res.body.message);
                if (res.body.temporary_password) showTemp(res.body);
            });
        });

        const confirmReset = $('[data-confirm-reset]');
        confirmReset.addEventListener('click', () => {
            if (!resetting) return;
            busy(confirmReset, async () => {
                const res = await api(resetting.dataset.resetUrl, { method: 'POST' });
                closeDialog($('#dlg-reset'));
                if (!res.ok) return handleFailure(res);
                showTemp(res.body);
            });
        });

        $('[data-copy-temp]').addEventListener('click', (e) => {
            const text = $('#dlg-temp [data-fill="temp"]').textContent;
            navigator.clipboard?.writeText(text).then(() => { e.target.textContent = 'Copied'; });
        });
    }

    /* ---------------------------------------------------------------
       Logs page
       --------------------------------------------------------------- */
    const logFilters = $('[data-log-filters]');
    if (logFilters) {
        let timer = null;
        logFilters.addEventListener('change', () => logFilters.submit());
        logFilters.q.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => logFilters.submit(), 600);
        });

        $('[data-export-open]').addEventListener('click', () => openDialog($('#dlg-export')));
        $('[data-export-download]').addEventListener('click', () => {
            setTimeout(() => closeDialog($('#dlg-export')), 100);
            toast('Preparing your CSV download…', { type: 'info' });
        });
    }

    /* ---------------------------------------------------------------
       Staff login + forgot password
       --------------------------------------------------------------- */
    const login = $('[data-login]');
    if (login) {
        const eye = $('[data-toggle-password]', login);
        eye.addEventListener('click', () => {
            const show = login.password.type === 'password';
            login.password.type = show ? 'text' : 'password';
            eye.setAttribute('aria-pressed', show ? 'true' : 'false');
            eye.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });

        // empty check only, server does the rest
        login.addEventListener('submit', (e) => {
            const errors = {};
            if (!login.login.value.trim()) errors.login = 'Enter your username or email.';
            if (!login.password.value) errors.password = 'Enter your password.';
            if (!showErrors(login, errors)) {
                e.preventDefault();
                return;
            }
            const submit = $('[data-login-submit]', login);
            submit.classList.add('is-loading');
            submit.disabled = true;
            $('[data-login-label]', submit).textContent = 'Signing in…';
        });

        const forgot = $('#dlg-forgot');
        const forgotForm = $('[data-forgot-form]');
        const step = (n) => $$('[data-forgot-step]', forgot).forEach((el) => { el.hidden = el.dataset.forgotStep !== String(n); });

        $('[data-forgot-open]').addEventListener('click', () => {
            forgotForm.reset();
            clearErrors(forgotForm);
            forgotForm.identity.value = login.login.value;
            step(1);
            openDialog(forgot);
        });

        forgotForm.addEventListener('submit', (e) => {
            e.preventDefault();
            busy(forgotForm, async () => {
                const res = await api(forgotForm.action, { method: 'POST', data: { identity: forgotForm.identity.value } });
                if (!res.ok) return handleFailure(res, forgotForm);
                $('[data-forgot-message]', forgot).textContent = res.body.message;
                step(2);
            });
        });
    }
})();
