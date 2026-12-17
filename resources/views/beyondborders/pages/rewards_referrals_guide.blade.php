@extends('layout_inner_page')

@section('title')
    <title>Rewards &amp; Referrals - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #7A1C7C 52%, #F58220 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 780px;">
            <span class="bb-hero-badge">REFER. EARN. GROW.</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Beyond Borders Rewards &amp; Referrals</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.92); font-size: 15.5px; line-height: 1.65;">
                Introduce travelers to Beyond Borders using your personal QR code or referral link and earn rewards whenever referred members complete qualifying travel bookings.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('user.refer-earn') }}" class="bb-pill-btn bb-pill-blue">
                    <i class="fa-solid fa-qrcode me-2"></i> Get My Referral QR Code
                </a>
                <a href="{{ route('beyondborders.join') }}" class="bb-pill-btn bb-pill-outline">
                    <i class="fa-solid fa-user-plus me-2"></i> Join with QR Code
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="text-center mx-auto mb-45" style="max-width: 720px;">
            <span class="bb-eyebrow bb-eyebrow-purple">HOW THE REFERRAL PROGRAM WORKS</span>
            <h2 class="bb-section-title">Six Transparent Steps to Earn</h2>
        </div>
        @php
            $refSteps = [
                ['01', 'Register as a Referral Agent', 'Create your Member profile and unlock your unique Referral Code and downloadable Member QR code.', 'blue'],
                ['02', 'Share Your QR or Link', 'Share your QR code or referral link with friends, colleagues, or corporate travel coordinators.', 'sky'],
                ['03', 'Member Loads a Deposit', 'Your referred member registers using your code and loads funds into their Deposit Wallet.', 'purple'],
                ['04', 'Qualifying Booking Completed', 'Rewards are earned ONLY when the referred member completes a qualifying travel booking (not on deposit alone).', 'orange'],
                ['05', 'Reward Accrues Automatically', 'Once the booking is validated and check-in/settlement conditions pass, your reward accrues in your Referral Wallet.', 'blue'],
                ['06', 'Scheduled Crediting & Settlement', 'Accrued referral rewards are credited according to our published settlement schedule, backed by full email receipts.', 'purple'],
            ];
        @endphp
        <div class="row g-4">
            @foreach ($refSteps as $s)
                <div class="col-lg-4 col-md-6">
                    <div class="bb-step-card">
                        <span class="bb-step-num bb-num-{{ $s[3] }}">{{ $s[0] }}</span>
                        <h4 class="bb-step-title">{{ $s[1] }}</h4>
                        <p class="bb-step-desc mb-0">{{ $s[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 p-4 p-md-5 bg-white rounded-4 shadow-sm" style="border: 1px solid rgba(45,38,119,0.10);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="bb-eyebrow bb-eyebrow-orange">PROGRAM INTEGRITY &amp; FAIR USE</span>
                    <h3 class="fw-bold mb-2" style="color:#1B164F;">Qualifying Activity &amp; Cancellation Reversals</h3>
                    <p class="mb-0" style="color:#5A6075; font-size:14.5px; line-height:1.65;">
                        Referral rewards are earned strictly on qualifying, completed bookings — never on signups or wallet deposits alone. Where a qualifying booking is cancelled, refunded, or reversed, any associated referral or loyalty credit is automatically adjusted in accordance with our official Referral &amp; Rewards Program Rules.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('legal.show', 'referral-and-rewards-policy') }}" class="bb-pill-btn bb-pill-orange">
                        <i class="fa-solid fa-file-lines me-2"></i> Read Full Program Rules
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
