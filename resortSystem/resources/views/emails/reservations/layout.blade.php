{{-- Layout for the payment email. Sections: eyebrow, heading, intro, content, cta --}}
@php
    $logo = isset($message) ? $message->embed(public_path('images/customer/brand/logo-full.png')) : url('/images/customer/brand/logo-full.png');
    $mark = isset($message) ? $message->embed(public_path('images/customer/brand/logo-mark.png')) : url('/images/customer/brand/logo-mark.png');
    $serif = "'Cormorant Garamond', Georgia, 'Times New Roman', serif";
    $sans = "Inter, Arial, Helvetica, sans-serif";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('eyebrow', 'Casa de Luna')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body style="margin:0;padding:0;background:#f6f3ee;font-family:{{ $sans }};color:#1a1a1a;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">@yield('preheader')</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f3ee;padding:32px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;">

    <tr>
        <td align="center" style="background:#1a1a1a;padding:26px 24px;">
            <img src="{{ $logo }}" alt="CASA DE LUNA" height="38" style="display:block;border:0;height:38px;width:auto;">
        </td>
    </tr>

    <tr>
        <td align="center" style="padding:48px 40px 8px;">
            <p style="margin:0 0 14px;font-size:11px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#724a2c;">@yield('eyebrow')</p>
            <h1 style="margin:0;font-family:{{ $serif }};font-weight:400;font-size:38px;line-height:1.15;color:#1a1a1a;">@yield('heading')</h1>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding:14px 48px 36px;font-family:{{ $serif }};font-style:italic;font-size:19px;line-height:1.5;color:#4a4540;">
            @yield('intro')
        </td>
    </tr>

    @yield('content')

    <tr>
        <td align="center" style="padding:32px 32px 44px;">
            @yield('cta')
        </td>
    </tr>

    <tr>
        <td align="center" style="background:#724a2c;padding:34px 32px;">
            <img src="{{ $mark }}" alt="" height="40" style="display:block;border:0;height:40px;width:auto;margin:0 auto 14px;">
            <p style="margin:0 0 8px;font-family:{{ $serif }};font-size:20px;letter-spacing:4px;text-transform:uppercase;color:#f6f3ee;">Casa de Luna</p>
            <p style="margin:0;font-size:12px;line-height:1.7;color:#e3d3c2;">
                Nasugbu, Batangas<br>
                This is an automated message. Please keep it for your records.
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>
</body>
</html>