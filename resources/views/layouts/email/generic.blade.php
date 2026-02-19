<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Simeon Home Furniture' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libertinus+Serif:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poiret+One&display=swap"
        rel="stylesheet">

    <style>
        #h1title {
            font-family: "Libertinus Serif", serif;
            font-weight: 400;
            font-style: normal;
        }

        #ptitle {
            font-family: "Poiret One", sans-serif;
            font-weight: 400;
            font-style: normal;
        }
    </style>
</head>

@php

@endphp

<body style="margin:0; padding:0; background-color:#e5e7eb; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:14px; overflow:hidden;">

                    <!-- HEADER -->
                    <tr>
                        <td align="center" style="padding:40px 20px 10px 20px;">
                            <a href="{{ env('APP_URL') }}" style="text-decoration: none">
                                <h1 id="h1title" style="margin:0; font-size:48px; font-weight:normal; color:#111827;">
                                    Simeon
                                </h1>
                                <p id="ptitle"
                                    style="margin:5px 0 0 0; font-size:14px; letter-spacing:3px; color:#6b7280;">
                                    HOME FURNITURE
                                </p>
                            </a>
                        </td>
                    </tr>

                    <!-- SECTION -->
                    <tr>
                        <td align="left" style="padding:40px;">
                            {{-- HI NAME --}}
                            <h2 style="margin:0; color:#111827;">
                                {{ $Title ?? 'Hi! User.' }}
                            </h2>
                            <h6 style="padding: 20px">
                                {{ $Message ?? 'Hello' }}
                            </h6>
                            {{-- MAIN BUTTON --}}
                            <div align="center" style="margin-top:20px;">
                                {{-- LINK --}}
                                <a href="{{ $Link ?? '#' }}"
                                    style="border:1px solid black;
                                    background:black;
                                    color:white;
                                    padding:10px 20px;
                                    text-decoration:none;
                                    border-radius:8px;
                                    display:inline-block;">
                                    {{-- BUTTON TEXT --}}
                                    {{ $BtnTxt ?? 'Click Here' }}
                                </a>
                            </div>

                            <br>
                            <hr>
                            {{-- DESCRIPTUION --}}
                            <p style="margin-top:20px; font-size:13px; color:#6b7280;">
                                {{ 'If you’re having trouble clicking the button, copy and paste this link into your browser:' }}
                                <br>
                                {{-- link --}}
                                <a href="{{ $Link ?? '#' }}" style="color:#2563eb;">
                                    {{ $Link ?? 'Link here' }}
                                </a>
                            </p>
                        </td>
                    </tr>
                    <!-- FOOTER -->
                    <tr>
                        <td style="background:#000000; color:white; padding:40px;">
                            <h3 style="margin-top:0;">Need help?</h3>
                            <p style="font-size:13px; line-height:1.6;">
                                Call us at <strong>1-800-123-4567</strong><br>
                                Start a live chat in the app,<br>
                                or visit our Help Center anytime.
                            </p>
                            <hr>
                            <a href="{{ env('APP_URL') }}" style="text-decoration: none;">
                                <p style="padding: 20px; font-size: 10px; color: gray; text-align: center;">Simeon Home
                                    Furnitre</p>
                            </a>

                            {{-- <p style="font-size:11px; margin-top:20px; color:#9ca3af;">
                                No longer want to receive these emails?
                                <a href="#" style="color:#9ca3af;">Unsubscribe</a><br>
                                123 Anywhere St., Any City, ST 12345
                            </p> --}}
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
