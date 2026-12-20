{{-- Email buttons for the payment email. --}}
<table role="presentation" cellpadding="0" cellspacing="0">
    <tr>
        @if (! empty($reservation->user_id))
            <td style="background:#1a1a1a;">
                <a href="{{ route('account.reservations.show', $reservation) }}" style="display:inline-block;padding:15px 26px;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#ffffff;text-decoration:none;">View reservation</a>
            </td>
            <td width="12"></td>
        @endif
        <td style="background:#c9ae8c;">
            <a href="{{ $ctaUrl ?? route('experiences.index') }}" style="display:inline-block;padding:15px 26px;font-size:11px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#1a1a1a;text-decoration:none;">{{ $ctaLabel ?? 'Explore experiences' }}</a>
        </td>
    </tr>
</table>