<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Simeon Home Furniture' }}</title>
</head>

<body style="margin:0; padding:0; background-color:#e5e7eb; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:14px; overflow:hidden;">

                    <!-- HEADER -->
                    <tr>
                        <td align="center" style="padding:40px 20px 10px 20px;">
                            <h1 style="margin:0; font-size:48px; font-weight:normal; color:#111827;">
                                Simeon
                            </h1>
                            <p style="margin:5px 0 0 0; font-size:14px; letter-spacing:3px; color:#6b7280;">
                                HOME FURNITURE
                            </p>
                        </td>
                    </tr>

                    <!-- HERO -->
                    <tr>
                        <td align="center" style="padding:20px;">
                            <div
                                style="
                background-image:url('https://picsum.photos/600/300');
                background-size:cover;
                background-position:center;
                border-radius:20px;
                padding:80px 20px;
                color:white;">

                                <h2 style="margin:0; font-weight:normal;">
                                    {{ $heroSubtitle ?? 'Welcome to' }}
                                </h2>

                                <h1 style="margin:15px 0 0 0; font-size:30px;">
                                    {{ $heroTitle ?? 'Simeon' }}
                                </h1>

                                <p style="margin-top:15px; font-size:14px;">
                                    Simeon Home Furniture
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td align="center"
                            style="padding:30px 40px; text-align:center; color:#4b5563; font-size:14px; line-height:1.6;">
                            {!! nl2br(e($body ?? 'Your message goes here.')) !!}
                        </td>
                    </tr>

                    <!-- DIVIDER -->
                    <tr>
                        <td style="padding:0 40px;">
                            <hr style="border:none; border-top:1px solid #e5e7eb;">
                        </td>
                    </tr>

                    <!-- SECTION -->
                    <tr>
                        <td align="center" style="padding:40px;">
                            <h2 style="margin:0; color:#111827;">
                                {{ $sectionTitle ?? 'Your account is ready' }}
                            </h2>

                            <div style="margin-top:20px;">
                                <a href="{{ $link ?? '#' }}"
                                    style="border:1px solid black;
                          background:black;
                          color:white;
                          padding:10px 20px;
                          text-decoration:none;
                          border-radius:8px;
                          display:inline-block;">
                                    Click Here
                                </a>
                            </div>

                            <p style="margin-top:20px; font-size:13px; color:#6b7280;">
                                {{ $sectionText ?? 'If you’re having trouble clicking the button, copy and paste this link into your browser:' }}
                                <br>
                                <a href="{{ $link ?? '#' }}" style="color:#2563eb;">
                                    {{ $link ?? 'Link here' }}
                                </a>
                            </p>
                        </td>
                    </tr>

                    <!-- OPTIONAL CTA BUTTON -->
                    @if (isset($buttonText) && isset($buttonUrl))
                        <tr>
                            <td align="center" style="padding-bottom:40px;">
                                <a href="{{ $buttonUrl }}"
                                    style="background:#000000;
                      color:white;
                      padding:14px 40px;
                      text-decoration:none;
                      border-radius:30px;
                      font-weight:bold;
                      display:inline-block;">
                                    {{ $buttonText }}
                                </a>
                            </td>
                        </tr>
                    @endif

                    <!-- FOOTER -->
                    <tr>
                        <td style="background:#000000; color:white; padding:40px;">
                            <h3 style="margin-top:0;">Need help?</h3>
                            <p style="font-size:13px; line-height:1.6;">
                                Call us at <strong>1-800-123-4567</strong><br>
                                Start a live chat in the app,<br>
                                or visit our Help Center anytime.
                            </p>

                            <p style="font-size:11px; margin-top:20px; color:#9ca3af;">
                                No longer want to receive these emails?
                                <a href="#" style="color:#9ca3af;">Unsubscribe</a><br>
                                123 Anywhere St., Any City, ST 12345
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
