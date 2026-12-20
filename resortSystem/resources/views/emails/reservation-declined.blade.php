{{-- Not used. See emails/reservations/declined. --}}
@extends('emails.layout')

@section('preheader', 'An update on your reservation ' . $reservation->reference . '.')
@section('eyebrow', 'Reservation update')
@section('heading', 'We couldn\'t confirm your stay')
@section('intro')
    We're sorry, {{ $reservation->first_name }}. We weren't able to confirm reservation {{ $reservation->reference }}.
@endsection

@section('content')
    <tr>
        <td style="padding:0 32px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f3ee;border-left:3px solid #724a2c;">
                <tr>
                    <td style="padding:16px 20px;">
                        <p style="margin:0 0 4px;font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">Reason</p>
                        <p style="margin:0;font-size:14px;line-height:1.6;">{{ $reservation->decline_reason ?: 'Please contact us for details.' }}</p>
                    </td>
                </tr>
            </table>
            <p style="margin:16px 0 0;font-size:13px;line-height:1.6;color:#7a6f66;">If you've already paid, our team will contact you about your payment.</p>
        </td>
    </tr>
    @include('emails.partials.reservation-card', ['reservation' => $reservation, 'chip' => 'Declined', 'showPrice' => false])
@endsection

@section('cta')
    @include('emails.partials.buttons', ['reservation' => $reservation, 'ctaUrl' => route('booking.search'), 'ctaLabel' => 'Find another villa'])
@endsection