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
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #2D2677 0%, #4CAEE3 65%, #D62884 100%);">
                        <span class="badge bg-white text-dark mb-2">QR Code Onboarding</span>
                        <h2 class="text-white mb-1">Travel Beyond Borders. Pay with Confidence.</h2>
                        <p class="mb-0 opacity-75">Scan a Beyond Borders QR code to create your permanent eKYC-verified digital profile, escrow-backed wallets, and referral rewards.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        @if($referralCode)
                            <div class="alert alert-info d-flex align-items-center justify-content-between">
                                <div>
                                    <strong>Referral Code Applied:</strong> <code>{{ $referralCode }}</code>
                                    <div class="small text-muted">Your referral code is linked for your first qualifying deposit and booking.</div>
                                </div>
                                <span class="badge bg-primary">Active</span>
                            </div>
                        @endif

                        <div class="row g-4 align-items-center">
                            <div class="col-md-5 text-center">
                                <div class="p-3 bg-white border rounded-4 d-inline-block shadow-sm">
                                    <div id="bb-join-qr" class="d-flex justify-content-center"></div>
                                    <div class="small text-muted mt-2">Scan with your phone camera to open Beyond Borders PWA</div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <h4 class="mb-3" style="color:#2D2677;">How the Connected Journey Works</h4>
                                <ol class="mb-4" style="line-height: 1.9;">
                                    <li><strong>Register your permanent profile</strong> &amp; complete eKYC verification</li>
                                    <li><strong>Load Deposit Wallet</strong> securely for travel bookings</li>
                                    <li><strong>Book verified travel services</strong> (Hotels, Flights, Cars, Safari, Medical, Education, Investment)</li>
                                    <li><strong>Check in with Member QR</strong> at the merchant location</li>
                                    <li><strong>Merchant &amp; Referral Settlement</strong> + Rewards Points credited automatically</li>
                                </ol>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('user.register') }}{{ $referralCode ? '?ref=' . urlencode($referralCode) : '' }}" class="btn bb-btn-primary px-4 py-2">Register New Profile</a>
                                    <a href="{{ route('user.login') }}" class="btn btn-outline-primary px-4 py-2">Member / Merchant Login</a>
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
