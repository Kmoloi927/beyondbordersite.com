@extends('emails.layouts.beyond_borders')

@section('email-content')
    @if (!empty($statusLabel))
        <div style="margin-bottom:14px;">
            <span style="display:inline-block;padding:5px 14px;border-radius:999px;font-size:11.5px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#FFFFFF;background-color:{{ $statusColor ?? '#2D2677' }};">
                {{ $statusLabel }}
            </span>
        </div>
    @endif

    <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;font-weight:800;color:#1B164F;">
        {{ $headline }}
    </h1>

    @if (!empty($recipientName))
        <p style="margin:0 0 10px;font-size:15px;line-height:1.6;color:#363C52;">
            Dear <strong>{{ $recipientName }}</strong>,
        </p>
    @endif

    <p style="margin:0 0 22px;font-size:14.5px;line-height:1.65;color:#363C52;">
        {{ $intro }}
    </p>

    @if (!empty($receiptRows))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">
            <tr>
                <td colspan="2" style="background-color:#F4F6FC;padding:11px 16px;font-size:12px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:#1B164F;border-bottom:1px solid #E2E8F0;">
                    Official Transaction &amp; Compliance Summary
                </td>
            </tr>
            @foreach ($receiptRows as $label => $value)
                <tr>
                    <td style="padding:10px 16px;font-size:13.5px;color:#5A6075;border-bottom:1px solid #F1F5F9;width:44%;">
                        {{ $label }}
                    </td>
                    <td style="padding:10px 16px;font-size:13.5px;font-weight:700;color:#1B164F;border-bottom:1px solid #F1F5F9;text-align:right;">
                        {{ $value }}
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    @if (!empty($ctaText) && !empty($ctaUrl))
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 20px;">
            <tr>
                <td align="center" style="border-radius:999px;background-color:{{ $ctaColor ?? '#2D2677' }};">
                    <a href="{{ $ctaUrl }}" style="display:inline-block;padding:13px 28px;font-size:14px;font-weight:700;color:#FFFFFF;text-decoration:none;border-radius:999px;">
                        {{ $ctaText }}
                    </a>
                </td>
            </tr>
        </table>
    @endif

    @if (!empty($footerNote))
        <p style="margin:0;font-size:13px;line-height:1.6;color:#5A6075;">
            {{ $footerNote }}
        </p>
    @endif
@endsection
