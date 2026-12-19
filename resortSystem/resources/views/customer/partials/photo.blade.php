{{--
    A photo from public/images/customer. Falls back to the placeholder when the file
    is missing (e.g. a villa added in the admin side that has no picture yet).

    Params:
      $src    path inside images/customer, e.g. 'villas/luna-suite.jpg'
      $alt    text alternative ('' for decorative)
      $class  extra classes for the wrapper (sizing classes such as cl-hero-media)
      $dark   bool, dark fallback + overlay for hero banners
      $eager  bool, load immediately (use for above-the-fold heroes)

    Database items use the slug of their name as the file name:
      'villas/' . Str::slug($villa->accommodation_name) . '.jpg'
--}}
@php($photoPath = 'images/customer/' . $src)
@if (is_file(public_path($photoPath)))
    <div class="cl-photo {{ !empty($dark) ? 'cl-photo--dark' : '' }} {{ $class ?? '' }}">
        <img src="{{ asset($photoPath) }}" alt="{{ $alt ?? '' }}" decoding="async" @empty($eager) loading="lazy" @else fetchpriority="high" @endempty>
    </div>
@else
    @include('customer.partials.placeholder', ['label' => $alt ?: 'Photo', 'class' => $class ?? '', 'dark' => $dark ?? false])
@endif
