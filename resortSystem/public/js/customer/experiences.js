// Booking step 3: package/add-on picker and live totals.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('experiences-form');
    var packageInput = document.getElementById('package_id');
    var packages = form.querySelectorAll('.cl-package');
    var experiences = form.querySelectorAll('.cl-exp');
    var packageBlock = document.getElementById('summary-package');
    var experiencesBlock = document.getElementById('summary-experiences');
    var grand = form.querySelector('.cl-summary-grand');
    var villaTotal = Number(grand.dataset.villaTotal);

    function peso(amount) {
        return '₱' + Number(amount).toLocaleString('en-PH', { maximumFractionDigits: 0 });
    }

    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function removeButton(label, onClick) {
        var btn = el('button', 'cl-remove', '×');
        btn.type = 'button';
        btn.setAttribute('aria-label', 'Remove ' + label);
        btn.addEventListener('click', onClick);
        return btn;
    }

    function selectedPackage() {
        var id = packageInput.value;
        if (!id) return null;
        return form.querySelector('.cl-package[data-package-id="' + id + '"]');
    }

    function setPackage(id) {
        packageInput.value = id || '';
        packages.forEach(function (card) {
            var added = card.dataset.packageId === packageInput.value;
            card.classList.toggle('is-added', added);
            card.querySelector('.cl-package-toggle').textContent = added ? 'Added ✓' : 'Add package';
            card.querySelector('.cl-package-toggle').setAttribute('aria-pressed', added ? 'true' : 'false');
        });
        render();
    }

    function setQuantity(row, value) {
        var input = row.querySelector('input');
        input.value = Math.max(0, Math.min(50, value));
        render();
    }

    function render() {
        var count = 1;

        var pkg = selectedPackage();
        var packageTotal = 0;
        packageBlock.innerHTML = '';
        packageBlock.hidden = !pkg;
        if (pkg) {
            count++;
            packageTotal = Number(pkg.dataset.price);

            var head = el('div', 'cl-summary-label');
            head.appendChild(el('span', '', '02 | Package'));
            head.appendChild(el('span', '', peso(packageTotal)));
            packageBlock.appendChild(head);

            var line = el('div', 'cl-summary-item');
            var info = el('div');
            info.appendChild(el('p', 'cl-summary-item-name', pkg.dataset.name));
            info.appendChild(el('p', 'cl-summary-item-note', 'Good for up to ' + pkg.dataset.maxGuests + ' guests'));
            line.appendChild(info);
            line.appendChild(removeButton(pkg.dataset.name, function () { setPackage(null); }));
            packageBlock.appendChild(line);

            var list = el('ul', 'cl-summary-inclusions');
            pkg.dataset.inclusions.split('|').forEach(function (item) {
                list.appendChild(el('li', '', item));
            });
            packageBlock.appendChild(list);
        }

        var chosen = [];
        var experiencesTotal = 0;
        experiences.forEach(function (row) {
            var qty = Number(row.querySelector('input').value);
            var subtotal = qty * Number(row.dataset.price);
            row.querySelector('.cl-exp-subtotal').textContent = qty > 0 ? peso(subtotal) : '—';
            row.classList.toggle('is-active', qty > 0);
            row.querySelector('[data-step="-1"]').disabled = qty <= 0;
            if (qty > 0) {
                chosen.push({ row: row, subtotal: subtotal });
                experiencesTotal += subtotal;
            }
        });

        experiencesBlock.innerHTML = '';
        experiencesBlock.hidden = chosen.length === 0;
        if (chosen.length) {
            count += chosen.length;
            var label = el('div', 'cl-summary-label');
            label.appendChild(el('span', '', (pkg ? '03' : '02') + ' | Experiences (' + chosen.length + ')'));
            label.appendChild(el('span', '', peso(experiencesTotal)));
            experiencesBlock.appendChild(label);

            chosen.forEach(function (item) {
                var line = el('div', 'cl-summary-item');
                line.appendChild(el('p', 'cl-summary-item-name', item.row.dataset.name));
                var right = el('div', 'cl-summary-item-right');
                right.appendChild(el('span', '', peso(item.subtotal)));
                right.appendChild(removeButton(item.row.dataset.name, function () { setQuantity(item.row, 0); }));
                line.appendChild(right);
                experiencesBlock.appendChild(line);
            });
        }

        document.getElementById('summary-count').textContent = count + (count === 1 ? ' item' : ' items');
        document.getElementById('total-package').textContent = peso(packageTotal);
        document.getElementById('total-experiences').textContent = peso(experiencesTotal);
        document.getElementById('total-grand').textContent = peso(villaTotal + packageTotal + experiencesTotal);
    }

    packages.forEach(function (card) {
        card.querySelector('.cl-package-toggle').addEventListener('click', function () {
            setPackage(packageInput.value === card.dataset.packageId ? null : card.dataset.packageId);
        });
    });

    experiences.forEach(function (row) {
        row.querySelectorAll('.cl-stepper-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setQuantity(row, Number(row.querySelector('input').value) + Number(btn.dataset.step));
            });
        });
        row.querySelector('.cl-hint').addEventListener('click', function () {
            setQuantity(row, Number(this.dataset.suggested));
        });
    });

    render();
});
