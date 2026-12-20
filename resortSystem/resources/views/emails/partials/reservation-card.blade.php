{{-- Booking summary card for the payment email. --}}
@php
    $serif = "'Cormorant Garamond', Georgia, 'Times New Roman', serif";
    $villaName = $reservation->accommodation->accommodation_name ?? 'Your villa';
    $slug = \Illuminate\Support\Str::slug($villaName);
    $file = public_path('images/customer/villas/' . $slug . '.jpg');
    $villaImage = file_exists($file)
        ? (isset($message) ? $message->embed($file) : url('/images/customer/villas/' . $slug . '.jpg'))
        : null;
    $nights = $reservation->nights;
    $guests = $reservation->adults . ($reservation->adults === 1 ? ' adult' : ' adults');
    if ($reservation->children > 0) {
        $guests .= ', ' . $reservation->children . ($reservation->children === 1 ? ' child' : ' children');
    }
    $totalLabel = $totalLabel ?? 'Total';
    $totalAmount = $totalAmount ?? $reservation->total_price;
@endphp
<tr>
    <td style="padding:0 32px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e6dfd4;">

            <tr>
                <td style="padding:22px 24px;border-bottom:1px solid #e6dfd4;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td>
                                <p style="margin:0 0 4px;font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">Reservation ID</p>
                                <p style="margin:0;font-family:{{ $serif }};font-size:28px;color:#1a1a1a;">{{ $reservation->reference }}</p>
                            </td>
                            <td align="right" valign="middle">
                                <span style="display:inline-block;padding:8px 14px;background:#f6f3ee;border:1px solid #c9ae8c;font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#724a2c;">{{ $chip }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            @if ($villaImage)
                <tr>
                    <td style="padding:0;line-height:0;">
                        <img src="{{ $villaImage }}" alt="{{ $villaName }}" width="534" style="display:block;border:0;width:100%;height:auto;">
                    </td>
                </tr>
            @endif

            <tr>
                <td style="padding:22px 24px 6px;">
                    <p style="margin:0 0 4px;font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">{{ $reservation->accommodation->villa_type ?? 'Villa' }}</p>
                    <p style="margin:0 0 16px;font-family:{{ $serif }};font-size:26px;color:#1a1a1a;">{{ $villaName }}</p>
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                        <tr>
                            <td style="padding:6px 0;color:#7a6f66;">Check-in</td>
                            <td align="right" style="padding:6px 0;">{{ $reservation->check_in_date->format('D, M j, Y') }}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;color:#7a6f66;">Check-out</td>
                            <td align="right" style="padding:6px 0;">{{ $reservation->check_out_date->format('D, M j, Y') }}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;color:#7a6f66;">Guests</td>
                            <td align="right" style="padding:6px 0;">{{ $guests }} &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>

            @if (! empty($showPrice))
                <tr>
                    <td style="padding:20px 24px 6px;">
                        <p style="margin:0 0 6px;font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">Price breakdown</p>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                            <tr>
                                <td style="padding:9px 0;border-bottom:1px solid #eee7de;">Villa &middot; {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</td>
                                <td align="right" style="padding:9px 0;border-bottom:1px solid #eee7de;">&#8369;{{ number_format($reservation->villa_total, 2) }}</td>
                            </tr>
                            @if ($reservation->package)
                                <tr>
                                    <td style="padding:9px 0;border-bottom:1px solid #eee7de;">{{ $reservation->package->package_name }}</td>
                                    <td align="right" style="padding:9px 0;border-bottom:1px solid #eee7de;">&#8369;{{ number_format($reservation->package_price, 2) }}</td>
                                </tr>
                            @endif
                            @foreach ($reservation->experiences as $experience)
                                <tr>
                                    <td style="padding:9px 0;border-bottom:1px solid #eee7de;">{{ $experience->amenity->amenity_name ?? 'Experience' }} &times; {{ $experience->quantity }}</td>
                                    <td align="right" style="padding:9px 0;border-bottom:1px solid #eee7de;">&#8369;{{ number_format($experience->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 24px 24px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">{{ $totalLabel }}</td>
                                <td align="right" style="font-family:{{ $serif }};font-size:32px;color:#1a1a1a;">&#8369;{{ number_format($totalAmount, 2) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endif

            <tr>
                <td style="background:#f6f3ee;padding:18px 24px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td valign="top" width="50%" style="padding-right:8px;">
                                <p style="margin:0 0 3px;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#7a6f66;">Booked by</p>
                                <p style="margin:0;font-size:13px;">{{ $reservation->first_name }} {{ $reservation->last_name }}</p>
                            </td>
                            <td valign="top" width="50%">
                                <p style="margin:0 0 3px;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#7a6f66;">Booked on</p>
                                <p style="margin:0;font-size:13px;">{{ $reservation->created_at->format('M j, Y') }}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </td>
</tr>