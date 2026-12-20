{{-- Admin > Packages. --}}
@extends('admin.layouts.app')

@section('title', 'Packages')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Manage</p>
            <h1 class="ad-title">Packages</h1>
            <p class="ad-lead">Bundled stays and tours customers can pick on the Book With Us page.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#package-table', 'placeholder' => 'Search packages'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-crud-add>+ Add package</button>
        </div>
    </header>

    <div data-crud="package" data-noun="package"
         data-consequence="It will be removed from the Book With Us page and can’t be picked for new bookings.">
        <div class="ad-card ad-table-wrap">
            <table class="ad-table" id="package-table" data-noun="packages">
                <thead>
                    <tr><th>Package</th><th>Inclusion details</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @each('admin.packages._row', $packages, 'package')
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('dialogs')
    {{-- Inclusions are typed or picked one at a time, shown as tags, and stored one per line in inclusions_details. --}}
    <dialog class="ad-modal" id="dlg-form" aria-labelledby="package-form-title">
        <form class="ad-modal-body" data-form="package" action="{{ route('admin.packages.store') }}" novalidate>
            <h2 class="ad-modal-title" id="package-form-title" data-form-title>Add package</h2>

            <label class="ad-field">
                <span class="ad-label">Package name</span>
                <input type="text" name="package_name" placeholder="e.g. Romance Package" maxlength="100">
                <span class="ad-error" data-error="package_name"></span>
            </label>

            <label class="ad-field">
                <span class="ad-label">Description</span>
                <input type="text" name="description" placeholder="e.g. An intimate escape for couples" maxlength="500">
                <span class="ad-error" data-error="description"></span>
            </label>

            <div class="ad-field">
                <label class="ad-label" for="tag-input">Inclusion details</label>
                <div class="ad-tag-input" data-tag-input data-options='@json($inclusionOptions)'>
                    <input type="text" id="tag-input" placeholder="Type or pick an inclusion…" autocomplete="off" maxlength="100">
                    <ul class="ad-tag-menu" role="listbox" hidden></ul>
                </div>
                <span class="ad-hint">Pick from the list, or type a new one and press Enter.</span>
                <span class="ad-error" data-error="inclusions"></span>
            </div>

            <label class="ad-field">
                <span class="ad-label">Price (₱)</span>
                <input type="number" name="price" min="0" step="1" placeholder="e.g. 11000">
                <span class="ad-error" data-error="price"></span>
            </label>

            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Add package</button>
            </div>
        </form>
    </dialog>

    @include('admin.partials.delete-dialogs')
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-tag-input]').forEach(box => {
  const input   = box.querySelector('input');
  const menu    = box.querySelector('.ad-tag-menu');
  const options = JSON.parse(box.dataset.options || '[]');
  let active = -1;

  // Text ng isang chip, hindi kasama ang × button
  const chipText = el => {
    const clone = el.cloneNode(true);
    clone.querySelectorAll('button, svg').forEach(n => n.remove());
    return clone.textContent.trim();
  };

  // Mga chip na nasa loob ng box (lahat maliban sa input at menu)
  const chips = () => [...box.children].filter(el => el !== input && el !== menu);

  // Mga napili na sa package na ito
  const selected = () => chips().map(c => chipText(c).toLowerCase()).filter(Boolean);

  function render() {
    const q = input.value.trim().toLowerCase();
    const chosen = selected();
    const items = options.filter(o =>
      !chosen.includes(o.toLowerCase()) && o.toLowerCase().includes(q));

    menu.replaceChildren(...items.map(o => {
      const li = document.createElement('li');
      li.setAttribute('role', 'option');
      li.textContent = o;
      return li;
    }));
    menu.hidden = items.length === 0;
    active = -1;
  }

  function pick(text) {
    input.value = text;
    // Gagamitin ang existing Enter handler mo para gumawa ng chip
    input.dispatchEvent(new KeyboardEvent('keydown', { key: 'Enter', bubbles: true, cancelable: true }));
    input.value = '';
    render();
    input.focus();
  }

  const highlight = () =>
    [...menu.children].forEach((li, i) => li.classList.toggle('is-active', i === active));

  menu.addEventListener('mousedown', e => {
    const li = e.target.closest('li');
    if (!li) return;
    e.preventDefault();
    pick(li.textContent);
  });

  input.addEventListener('focus', render);
  input.addEventListener('input', render);

  input.addEventListener('keydown', e => {
    const n = menu.children.length;
    if (e.key === 'ArrowDown' && n) { e.preventDefault(); active = (active + 1) % n; highlight(); }
    else if (e.key === 'ArrowUp' && n) { e.preventDefault(); active = (active - 1 + n) % n; highlight(); }
    else if (e.key === 'Escape' && !menu.hidden) { e.stopPropagation(); menu.hidden = true; }
    else if (e.key === 'Enter' && e.isTrusted && active >= 0 && !menu.hidden) {
      e.preventDefault(); e.stopImmediatePropagation();
      pick(menu.children[active].textContent);
    }
  }, true);

  // Pag nagdagdag o nag-alis ng chip, i-refresh ang menu
  new MutationObserver(() => { if (document.activeElement === input) render(); })
    .observe(box, { childList: true });

  document.addEventListener('click', e => { if (!box.contains(e.target)) menu.hidden = true; });
  document.getElementById('dlg-form')?.addEventListener('close', () => { menu.hidden = true; });

  // Pag nag-submit, idagdag ang mga bagong inclusion sa options para magamit agad
  box.closest('form')?.addEventListener('submit', () => {
    chips().forEach(c => {
      const text = chipText(c);
      if (text && !options.some(o => o.toLowerCase() === text.toLowerCase())) options.push(text);
    });
    options.sort((a, b) => a.localeCompare(b));
  });
});
</script>
@endpush