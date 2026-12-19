{{--
    Temporary stand-in for a photo. Replace with an <img> (or a background-image)
    once the real pictures are added.
    Params: $label (what the picture will show), $class (extra classes), $dark (bool)
--}}
<div class="cl-ph {{ !empty($dark) ? 'cl-ph--dark' : '' }} {{ $class ?? '' }}" role="img" aria-label="{{ $label ?? 'Photo' }} (placeholder)">
    <span class="cl-ph-label">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><circle cx="9" cy="10" r="1.6"/><path d="M3 17l5-5 4 4 3-3 6 6"/></svg>
        {{ $label ?? 'Photo' }}
    </span>
</div>
