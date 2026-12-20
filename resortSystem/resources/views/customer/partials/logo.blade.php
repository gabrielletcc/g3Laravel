{{-- Logo. 'full' => true for the logo with the name. --}}
<span class="cl-logo-mark {{ !empty($full) ? 'cl-logo-mark--full' : '' }} {{ $class ?? '' }}" @if (!empty($full)) role="img" aria-label="Casa de Luna" @else aria-hidden="true" @endif></span>
