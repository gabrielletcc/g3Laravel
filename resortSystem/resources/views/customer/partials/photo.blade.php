{{--
    Photo from public/images/customer, falls back to a placeholder.
    $src, $alt, $class, $dark, $eager. File name = Str::slug(name).jpg
--}}
@php($photoPath = 'images/customer/' . $src)
@if (is_file(public_path($photoPath)))
    <div class="cl-photo {{ !empty($dark) ? 'cl-photo--dark' : '' }} {{ $class ?? '' }}">
        <img src="{{ asset($photoPath) }}" alt="{{ $alt ?? '' }}" decoding="async" @empty($eager) loading="lazy" @else fetchpriority="high" @endempty>
    </div>
@else
    @include('customer.partials.placeholder', ['label' => $alt ?: 'Photo', 'class' => $class ?? '', 'dark' => $dark ?? false])
@endif
