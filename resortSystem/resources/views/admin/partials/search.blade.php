{{-- Table search box. $target, $placeholder --}}
<label class="ad-search">
    <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="9" cy="9" r="5.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M13.5 13.5L17 17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    <span class="ad-sr">{{ $placeholder }}</span>
    <input type="search" placeholder="{{ $placeholder }}" data-search="{{ $target }}" autocomplete="off">
</label>
