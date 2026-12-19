{{-- One row on "My reservations". $reservation (with accommodation) --}}
@php
    $villa = $reservation->accommodation;
    $guests = (int) $reservation->adults + (int) $reservation->children;
@endphp
<article class="cl-trip">
    @include('customer.partials.photo', [
        'src' => 'villas/' . Str::slug($villa?->accommodation_name ?? 'villa') . '.jpg',
        'alt' => '',
        'class' => 'cl-trip-media',
    ])
    <div class="cl-trip-info">
        <p class="cl-eyebrow">CDL-{{ str_pad($reservation->reservation_id, 6, '0', STR_PAD_LEFT) }}</p>
        <h3 class="cl-trip-name">{{ $villa?->accommodation_name ?? 'Accommodation removed' }}</h3>
        <ul class="cl-inline-facts">
            <li>{{ $reservation->dateRange(true) }}</li>
            <li>{{ $reservation->nights }} {{ Str::plural('night', $reservation->nights) }}</li>
            @if ($guests > 0)
                <li>{{ $guests }} {{ Str::plural('guest', $guests) }}</li>
            @endif
        </ul>
    </div>
    <div class="cl-trip-side">
        @include('customer.account._status', ['reservation' => $reservation, 'small' => true])
        <p class="cl-trip-total">&#8369;{{ number_format($reservation->total_price) }}</p>
        <a href="{{ route('account.reservations.show', $reservation) }}" class="cl-btn cl-btn--outline cl-btn--sm">View details</a>
    </div>
</article>
