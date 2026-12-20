{{-- Reset password email. --}}
@extends('emails.layout')

@section('title', 'Reset your password')
@section('eyebrow', 'Account security')
@section('preheader', "Use the button inside to choose a new password. The link works for {$minutes} minutes.")
@section('footnote', 'You’re receiving this because someone asked to reset the password for this account.')

@section('content')
    <p style="margin:0 0 14px;">Dear {{ $user->first_name ?: $user->name }},</p>
    <p style="margin:0 0 14px;">
        We received a request to reset the password for your Casa de Luna account.
        Click the button below to choose a new one.
    </p>

    @include('emails.reservations._button', ['url' => $url, 'label' => 'Reset password'])

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;">
        <tr>
            <td style="padding:14px 18px; background:#efe8dc; border-left:3px solid #C1AD8E; font-size:14px;">
                This link works for <strong style="font-weight:500; color:#1B1917;">{{ $minutes }} minutes</strong> and can only be used once.
                If you didn't ask for this, you can ignore this email; your password won't change.
            </td>
        </tr>
    </table>

    <p style="margin:0 0 6px; font-size:12px; color:#6e6862;">If the button doesn't work, copy this link into your browser:</p>
    <p style="margin:0 0 14px; font-size:12px; word-break:break-all;"><a href="{{ $url }}" style="color:#6F482C;">{{ $url }}</a></p>

    <p style="margin:24px 0 0;">Warm regards,<br>The Casa de Luna team</p>
@endsection
