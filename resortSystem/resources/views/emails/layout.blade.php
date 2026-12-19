{{--
    Casa de Luna email shell. Email programs ignore stylesheets, so every
    style is inline and the layout is built from tables.
    Sections: preheader (inbox preview line), eyebrow, title, content,
    footnote (the small line under the card; has a default).
--}}
@php
    $serif = "'Cormorant Garamond', Georgia, 'Times New Roman', serif";
    $sans = "Inter, 'Segoe UI', Helvetica, Arial, sans-serif";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Inter:wght@400;500&display=swap" rel="stylesheet">
</head>
<body style="margin:0; padding:0; background:#f7f4ef; color:#1B1917; font-family:{{ $sans }};">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">@yield('preheader')</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f4ef;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff;">
                    {{-- Brand bar --}}
                    <tr>
                        <td align="center" style="background:#1B1917; padding:26px 24px;">
                            <span style="font-family:{{ $serif }}; font-size:22px; letter-spacing:6px; text-transform:uppercase; color:#f7f4ef;">Casa de Luna</span><br>
                            <span style="font-size:10px; letter-spacing:3px; text-transform:uppercase; color:#C1AD8E;">Resort &amp; Spa &middot; Nasugbu, Batangas</span>
                        </td>
                    </tr>

                    {{-- Heading --}}
                    <tr>
                        <td style="background:#efe8dc; padding:36px 40px 30px;">
                            <p style="margin:0 0 10px; font-size:11px; letter-spacing:2.5px; text-transform:uppercase; color:#6F482C;">@yield('eyebrow')</p>
                            <h1 style="margin:0; font-family:{{ $serif }}; font-size:34px; font-weight:400; line-height:1.15; color:#1B1917;">@yield('title')</h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px 40px 36px; font-size:15px; line-height:1.65; color:#3a3532;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="background:#6F482C; padding:26px 24px; font-size:12px; line-height:1.8; color:#f7f4ef;">
                            Questions? Reply to this email or call
                            <a href="tel:+639175552862" style="color:#f7f4ef;">+63 917 555 2862</a><br>
                            <a href="{{ route('home') }}" style="color:#C1AD8E; text-decoration:none; letter-spacing:2px; text-transform:uppercase; font-size:10px;">Visit our website</a>
                        </td>
                    </tr>
                </table>
                <p style="margin:18px 0 0; font-size:11px; color:#9C826A;">@yield('footnote', 'You’re receiving this because a reservation was made with this email address.')</p>
            </td>
        </tr>
    </table>
</body>
</html>
