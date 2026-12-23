@extends('layout_inner_page')

@section('title')
    <title>Join with QR Code — Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 62%, #4CAEE3 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 760px;">
            <span class="bb-hero-badge">PERMANENT MEMBER PROFILE &amp; QR ONBOARDING</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Join Beyond Borders with QR Code</h1>
            <p class="mb-0" style="color: rgba(255,255,255,0.90); font-size: 15.5px; line-height: 1.65;">
                One platform, one permanent digital profile. Scan a Beyond Borders QR code to unlock escrow-protected travel wallets, auto-filled bookings, and referral rewards.
            </p>
        </div>
    </div>
</section>

<section class="py-5" style="background: #f6f7fb;">
    <div class="container py-3 py-md-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #2D2677 0%, #4CAEE3 65%, #D62884 100%);">
                        <span class="badge bg-white text-dark mb-2">QR Code Onboarding</span>
                        <h2 class="text-white mb-1" style="font-size: clamp(22px, 3.2vw, 28px);">Travel Beyond Borders. Pay with Confidence.</h2>
                        <p class="mb-0" style="color: rgba(255,255,255,0.90); font-size: 14.5px;">Scan a Beyond Borders QR code to create your permanent digital profile, access protected travel wallets, and earn referral rewards.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        @if($referralCode)
                            <div class="alert alert-info d-flex align-items-center justify-content-between rounded-3 mb-4">
                                <div>
                                    <strong>Referral Code Applied:</strong> <code>{{ $referralCode }}</code>
                                    <div class="small text-muted">Your referral code is linked for your first qualifying deposit and booking.</div>
                                </div>
                                <span class="badge bg-primary">Active</span>
                            </div>
                        @endif

                        <div class="row g-4 g-lg-5 align-items-center">
                            <div class="col-lg-5 text-center">
                                <div class="p-4 bg-white rounded-4 shadow-sm mx-auto" style="max-width: 290px; border: 1px solid rgba(45,38,119,0.12); border-top: 4px solid #2D2677;">
                                    <div id="bb-join-qr" class="d-flex justify-content-center p-2 bg-white rounded-3"></div>
                                    <div class="mt-3 fw-semibold" style="color:#1B164F; font-size: 13.5px;">Scan to Launch Beyond Borders PWA</div>
                                    <div class="small text-muted mt-1" style="font-size: 12.5px;">Point your phone camera at the QR code to register or open your permanent travel profile.</div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="text-uppercase fw-bold mb-1" style="font-size: 11.5px; letter-spacing: .08em; color: #4CAEE3;">5-STEP CONNECTED EXPERIENCE</div>
                                <h4 class="fw-bold mb-3" style="color:#1B164F; font-size: clamp(20px, 2.6vw, 24px);">How the Connected Journey Works</h4>

                                @php
                                    $journeySteps = [
                                        ['num' => '1', 'color' => '#2D2677', 'title' => 'Register your permanent profile', 'desc' => 'Create your member profile and complete identity verification once for auto-filled bookings.'],
                                        ['num' => '2', 'color' => '#4CAEE3', 'title' => 'Load Deposit Wallet securely', 'desc' => 'Fund your Deposit Wallet for seamless, protected travel bookings across regions.'],
                                        ['num' => '3', 'color' => '#D62884', 'title' => 'Book verified travel services', 'desc' => 'Hotels, Flights, Cars, Safari, Medical, Education, and Investment trips in one place.'],
                                        ['num' => '4', 'color' => '#F58220', 'title' => 'Check in with Member QR', 'desc' => 'Present your personal Member QR at the verified merchant location for instant check-in.'],
                                        ['num' => '5', 'color' => '#1B164F', 'title' => 'Automated Settlement & Rewards', 'desc' => 'Merchant & Referral Settlement plus Rewards Points are credited automatically.'],
                                    ];
                                @endphp

                                <div class="d-flex flex-column gap-3">
                                    @foreach ($journeySteps as $step)
                                        <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: #f8f9fd; border: 1px solid rgba(45,38,119,0.08);">
                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold flex-shrink-0"
                                                style="width: 32px; height: 32px; font-size: 13.5px; background: {{ $step['color'] }};">
                                                {{ $step['num'] }}
                                            </span>
                                            <div>
                                                <div class="fw-bold" style="color:#1B164F; font-size: 14.5px; line-height: 1.35;">{{ $step['title'] }}</div>
                                                <div style="color:#5A6075; font-size: 13px; line-height: 1.5;">{{ $step['desc'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-top">
                            <div class="row g-3 justify-content-center">
                                <div class="col-12 col-sm-6 col-md-5">
                                    <a href="{{ route('user.register') }}{{ $referralCode ? '?ref=' . urlencode($referralCode) : '' }}"
                                        class="btn w-100 text-white fw-bold py-3 px-4"
                                        style="background:#F58220; border-radius:999px; font-size:14.5px; box-shadow:0 8px 20px rgba(245,130,32,0.28);">
                                        <i class="fa-solid fa-user-plus me-2"></i> Register New Profile
                                    </a>
                                </div>
                                <div class="col-12 col-sm-6 col-md-5">
                                    <a href="{{ route('user.login') }}"
                                        class="btn w-100 fw-bold py-3 px-4"
                                        style="color:#2D2677; border:2px solid #2D2677; background:#ffffff; border-radius:999px; font-size:14.5px;">
                                        <i class="fa-solid fa-right-to-bracket me-2"></i> Member / Merchant Login
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.QRCode) {
        new QRCode(document.getElementById('bb-join-qr'), {
            text: @json($joinUrl),
            width: 196,
            height: 196,
            colorDark: '#2D2677',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    }
});
</script>
@endsection
