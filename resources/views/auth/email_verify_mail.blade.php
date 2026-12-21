@extends('emails.layouts.beyond_borders')

@section('email-content')
    <div style="margin-bottom:14px;">
        <span style="display:inline-block;padding:5px 14px;border-radius:999px;font-size:11.5px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#FFFFFF;background-color:#4CAEE3;">
            Email Verification Required
        </span>
    </div>

    <h1 style="margin:0 0 14px;font-size:22px;line-height:1.3;font-weight:800;color:#1B164F;">
        Verify Your Beyond Borders Digital Profile
    </h1>

    <div style="font-size:14.5px;line-height:1.7;color:#363C52;margin-bottom:20px;">
        {!! clean($mail_message) !!}
    </div>

    <p style="margin:0;font-size:13px;line-height:1.6;color:#5A6075;">
        Once verified, sign in at
        <a href="{{ rtrim(config('app.url'), '/') }}/user/login" style="color:#2D2677;font-weight:700;text-decoration:none;">Beyond Borders Portal</a>
        to access your permanent digital profile, wallets, bookings, and QR code.
    </p>
@endsection
