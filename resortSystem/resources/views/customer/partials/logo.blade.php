{{-- Casa de Luna mark. The PNG is used as a mask so it takes the current text colour.
     Pass 'full' => true for the full logo with the wordmark. --}}
<span class="cl-logo-mark {{ !empty($full) ? 'cl-logo-mark--full' : '' }} {{ $class ?? '' }}" @if (!empty($full)) role="img" aria-label="Casa de Luna" @else aria-hidden="true" @endif></span>
