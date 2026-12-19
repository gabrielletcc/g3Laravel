{{-- The stay at a glance: villa, dates, guests, total. $reservation, $reference --}}
@php
    $guests = (int) $reservation->adults + (int) $reservation->children;
    $nights = $reservation->nights;
    $cell = 'padding:10px 0; border-bottom:1px solid #e8e2d8; font-size:14px;';
    $label = 'padding:10px 0; border-bottom:1px solid #e8e2d8; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#6e6862;';
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0; border-top:1px solid #1B1917;">
    <tr><td style="{{ $label }}">Reservation</td><td align="right" style="{{ $cell }} font-weight:500;">{{ $reference }}</td></tr>
    <tr><td style="{{ $label }}">Villa</td><td align="right" style="{{ $cell }}">{{ $reservation->accommodation?->accommodation_name ?? '—' }}</td></tr>
    <tr><td style="{{ $label }}">Check-in</td><td align="right" style="{{ $cell }}">{{ $reservation->check_in_date->format('D, M j, Y') }}</td></tr>
    <tr><td style="{{ $label }}">Check-out</td><td align="right" style="{{ $cell }}">{{ $reservation->check_out_date->format('D, M j, Y') }}</td></tr>
    <tr><td style="{{ $label }}">Stay</td><td align="right" style="{{ $cell }}">{{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}@if ($guests > 0) &middot; {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}@endif</td></tr>
    @if ($reservation->package)
        <tr><td style="{{ $label }}">Package</td><td align="right" style="{{ $cell }}">{{ $reservation->package->package_name }}</td></tr>
    @endif
    @foreach ($reservation->experiences as $experience)
        <tr><td style="{{ $label }}">Experience</td><td align="right" style="{{ $cell }}">{{ $experience->amenity?->amenity_name }} &times; {{ $experience->quantity }}</td></tr>
    @endforeach
    <tr>
        <td style="padding:16px 0 0; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#6e6862;">Total</td>
        <td align="right" style="padding:16px 0 0; font-family:'Cormorant Garamond', Georgia, serif; font-size:28px; color:#1B1917;">&#8369;{{ number_format($reservation->total_price) }}</td>
    </tr>
</table>
