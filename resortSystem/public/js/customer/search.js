document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Date range ---------- */
    var checkIn = document.getElementById('check_in_date');
    var checkOut = document.getElementById('check_out_date');

    function toISO(date) {
        var m = String(date.getMonth() + 1).padStart(2, '0');
        var d = String(date.getDate()).padStart(2, '0');
        return date.getFullYear() + '-' + m + '-' + d;
    }

    function nextDay(isoDate) {
        var parts = isoDate.split('-');
        var date = new Date(parts[0], parts[1] - 1, parts[2]);
        date.setDate(date.getDate() + 1);
        return toISO(date);
    }

    // Can't check in before today
    var today = toISO(new Date());
    checkIn.min = today;
    checkOut.min = nextDay(today);

    // Check-out must be at least one night after check-in
    checkIn.addEventListener('change', function () {
        if (!checkIn.value) return;
        var earliestOut = nextDay(checkIn.value);
        checkOut.min = earliestOut;
        if (!checkOut.value || checkOut.value < earliestOut) {
            checkOut.value = earliestOut;
        }
    });

    /* ---------- Guests ---------- */
    var toggle = document.getElementById('guests-toggle');
    var panel = document.getElementById('guests-panel');
    var summary = document.getElementById('guests-summary');
    var doneBtn = document.getElementById('guests-done');
    var counters = panel.querySelectorAll('.cl-counter');

    function getInput(name) {
        return panel.querySelector('input[name="' + name + '"]');
    }

    function plural(n, one, many) {
        return n + ' ' + (n === 1 ? one : many);
    }

    function refresh() {
        var rooms = Number(getInput('rooms').value);
        var adults = Number(getInput('adults').value);
        var children = Number(getInput('children').value);

        summary.textContent =
            plural(rooms, 'Room', 'Rooms') + ', ' +
            plural(adults, 'Adult', 'Adults') + ', ' +
            plural(children, 'Child', 'Children');

        // Disable +/- buttons at their limits.
        // Each room needs at least one adult, so adults can't go below rooms.
        counters.forEach(function (counter) {
            var input = counter.querySelector('input');
            var value = Number(input.value);
            var min = Number(counter.dataset.min);
            var max = Number(counter.dataset.max);
            if (counter.dataset.name === 'adults') min = Math.max(min, rooms);
            if (counter.dataset.name === 'rooms') max = Math.min(max, adults);

            counter.querySelector('[data-step="-1"]').disabled = value <= min;
            counter.querySelector('[data-step="1"]').disabled = value >= max;
        });
    }

    counters.forEach(function (counter) {
        counter.querySelectorAll('.cl-counter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = counter.querySelector('input');
                input.value = Number(input.value) + Number(btn.dataset.step);
                refresh();
            });
        });
    });

    function openPanel(open) {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
        openPanel(panel.hidden);
    });

    doneBtn.addEventListener('click', function () {
        openPanel(false);
    });

    // Close when clicking outside or pressing Escape
    document.addEventListener('click', function (e) {
        if (!panel.hidden && !e.target.closest('.cl-guests')) openPanel(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') openPanel(false);
    });

    refresh();
});
