<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine ?? 'Beyond Borders Travel Agency' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F6FC;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1B1D2A;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F4F6FC;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background-color:#FFFFFF;border-radius:16px;overflow:hidden;box-shadow:0 8px 28px rgba(27,22,79,0.08);border:1px solid #E5E9F5;">
                    <!-- Solid Royal Blue Header with Tightly-Cropped 215px White Logo -->
                    <tr>
                        <td align="center" style="background-color:#2D2677;padding:26px 24px 22px;">
                            <a href="{{ config('app.url') }}" style="text-decoration:none;display:inline-block;">
                                <img src="{{ rtrim(config('app.url'), '/') }}/uploads/brand/logo-agency-white.png"
                                     alt="Beyond Borders Travel Agency"
                                     width="215"
                                     style="display:block;width:215px;max-width:215px;height:auto;border:0;">
                            </a>
                        </td>
                    </tr>
                    <!-- Signature Brand Gradient Accent Bar (Sky -> Purple -> Orange) -->
                    <tr>
                        <td style="height:5px;background:linear-gradient(90deg,#4CAEE3 0%,#D62884 55%,#F58220 100%);background-color:#D62884;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>

                    <!-- Main Body -->
                    <tr>
                        <td style="padding:32px 28px 24px;">
                            @yield('email-content')
                        </td>
                    </tr>

                    <!-- Anti-Phishing & Security Notice -->
                    <tr>
                        <td style="padding:0 28px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F6F8FC;border-left:4px solid #2D2677;border-radius:8px;">
                                <tr>
                                    <td style="padding:14px 16px;font-size:12.5px;line-height:1.55;color:#4A5268;">
                                        <strong style="color:#1B164F;">Security Reminder:</strong>
                                        Beyond Borders Travel Agency will <strong>never</strong> ask for your password, PIN, or OTP by email or phone. If you did not authorize this activity, contact
                                        <a href="mailto:{{ config('beyond_borders_mail.mailboxes.support') }}" style="color:#2D2677;font-weight:700;text-decoration:none;">{{ config('beyond_borders_mail.mailboxes.support') }}</a>
                                        or call <strong>{{ config('beyond_borders_mail.company.phone') }}</strong> immediately.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Compliance & Legal Policy Footer -->
                    <tr>
                        <td style="background-color:#1B164F;padding:24px 28px;color:#CBD5E1;font-size:12px;line-height:1.6;text-align:center;">
                            <div style="color:#FFFFFF;font-weight:700;font-size:13px;margin-bottom:4px;">
                                {{ config('beyond_borders_mail.company.name') }}
                            </div>
                            <div style="margin-bottom:2px;color:#CBD5E1;">
                                {{ config('beyond_borders_mail.company.address') }}
                            </div>
                            <div style="margin-bottom:10px;color:#CBD5E1;">
                                Tel: {{ config('beyond_borders_mail.company.phone') }}
                            </div>
                            <div style="margin-bottom:10px;">
                                <a href="{{ rtrim(config('app.url'), '/') }}/legal/terms-and-conditions" style="color:#4CAEE3;text-decoration:none;margin:0 6px;">Terms &amp; Conditions</a> &middot;
                                <a href="{{ rtrim(config('app.url'), '/') }}/legal/privacy-policy" style="color:#4CAEE3;text-decoration:none;margin:0 6px;">Privacy Policy</a> &middot;
                                <a href="{{ rtrim(config('app.url'), '/') }}/legal/wallet-and-escrow-policy" style="color:#4CAEE3;text-decoration:none;margin:0 6px;">Wallet &amp; Escrow</a> &middot;
                                <a href="{{ rtrim(config('app.url'), '/') }}/legal/cancellation-and-refund-policy" style="color:#4CAEE3;text-decoration:none;margin:0 6px;">Refund Policy</a> &middot;
                                <a href="{{ rtrim(config('app.url'), '/') }}/legal/complaints-and-disputes" style="color:#4CAEE3;text-decoration:none;margin:0 6px;">Disputes</a>
                            </div>
                            <div style="font-size:11px;color:#94A3B8;">
                                All timestamps are recorded in {{ config('beyond_borders_mail.company.timezone_label') }}. This is an official compliance &amp; transactional record.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
