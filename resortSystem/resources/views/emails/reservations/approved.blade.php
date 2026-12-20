{{-- Booking approved email. --}}
@extends('emails.layout')

@section('title', 'Your stay is confirmed')
@section('eyebrow', 'Reservation confirmed')
@section('preheader', "Good news: {$reference} is confirmed. We look forward to welcoming you.")

@section('content')
    <p style="margin:0 0 14px;">Dear {{ $reservation->first_name ?: $reservation->guest_name }},</p>
    <p style="margin:0 0 14px;">
        Good news. Your reservation is <strong style="color:#3f6b6e; font-weight:500;">confirmed</strong>,
        and {{ $reservation->accommodation?->accommodation_name ?? 'your villa' }} is reserved for you.
    </p>

    @if ($reservation->staff_note)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
            <tr>
                <td style="padding:14px 18px; background:#e7f0f0; border-left:3px solid #90BBBF; font-size:14px;">
                    <span style="font-size:10px; letter-spacing:1.5px; text-transform:uppercase; color:#3f6b6e;">A note from our team</span><br>
                    {{ $reservation->staff_note }}
                </td>
            </tr>
        </table>
    @endif

    @include('emails.reservations._stay')

    <p style="margin:0 0 14px;">Please bring a valid ID for the guest who booked; we'll ask for it at check-in.</p>

    @if ($accountUrl)
        @include('emails.reservations._button', ['url' => $accountUrl, 'label' => 'View my reservation'])
    @endif

    <p style="margin:24px 0 0;">We look forward to welcoming you,<br>The Casa de Luna team</p>
@endsection
