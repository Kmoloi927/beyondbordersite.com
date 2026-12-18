@extends('layout_inner_page')

@section('title')
    <title>Funds &amp; Wallets - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 60%, #4CAEE3 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 780px;">
            <span class="bb-hero-badge">SMART TRAVEL FUNDS &amp; ESCROW PROTECTION</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Three Smart Wallets. One Permanent Profile.</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.90); font-size: 15.5px; line-height: 1.65;">
                Manage your Deposit Wallet, Rewards Wallet, and Travel Card Wallet from one secure mobile-first dashboard — with transparent transaction records and safeguarded funds for every journey.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @auth('web')
                    <a href="{{ route('user.wallets.deposit') }}" class="bb-pill-btn bb-pill-orange">
                        <i class="fa-solid fa-wallet me-2"></i> Open My Wallets
                    </a>
                @else
                    <a href="{{ route('user.login') }}" class="bb-pill-btn bb-pill-orange">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In to My Wallets
                    </a>
                    <a href="{{ route('beyondborders.join') }}" class="bb-pill-btn bb-pill-outline">
                        <i class="fa-solid fa-qrcode me-2"></i> Join with QR Code
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-white">
    <div class="container">
        {{-- 3 Signature Preview Gradient Wallet Cards --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-4">
                <div class="rounded-4 p-4 text-white h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #2D2677 0%, #3E54AC 55%, #4CAEE3 100%); box-shadow: 0 12px 28px rgba(45,38,119,0.20);">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;opacity:0.9;">
                            <span>DEPOSIT WALLET</span>
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <h3 class="text-white fw-bold mb-2">Primary Travel Funds</h3>
                        <p class="mb-4" style="color: rgba(255,255,255,0.88); font-size: 14px; line-height: 1.6;">
                            Load travel funds via approved payment channels, pay for verified hotels, flights, cars &amp; safaris with escrow protection, and track full timestamped history.
                        </p>
                    </div>
                    <a href="{{ route('user.wallets.deposit') }}" class="btn btn-light fw-bold rounded-pill" style="color:#2D2677;">Manage Deposit Wallet</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="rounded-4 p-4 text-white h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #7A1C7C 0%, #D62884 55%, #F58220 100%); box-shadow: 0 12px 28px rgba(214,40,132,0.22);">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;opacity:0.9;">
                            <span>REWARDS WALLET</span>
                            <i class="fa-solid fa-gift"></i>
                        </div>
                        <h3 class="text-white fw-bold mb-2">Loyalty Points &amp; Credits</h3>
                        <p class="mb-4" style="color: rgba(255,255,255,0.90); font-size: 14px; line-height: 1.6;">
                            Automatically accrue loyalty points on qualifying accommodation and travel bookings, and redeem eligible credits toward future travel expenses.
                        </p>
                    </div>
                    <a href="{{ route('user.wallets.rewards') }}" class="btn btn-light fw-bold rounded-pill" style="color:#B81D6F;">Open Rewards Wallet</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="rounded-4 p-4 text-white h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #16182B 0%, #2D2677 100%); box-shadow: 0 12px 28px rgba(22,24,43,0.24);">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;opacity:0.9;">
                            <span>TRAVEL CARD WALLET</span>
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <h3 class="text-white fw-bold mb-2">QR Pay &amp; Split-Ready Wallet</h3>
                        <p class="mb-4" style="color: rgba(255,255,255,0.88); font-size: 14px; line-height: 1.6;">
                            Use your mobile-money travel wallet for real-time BWP balances, QR code payments &amp; check-ins, automated merchant/platform splits, and full transaction ledgers.
                        </p>
                    </div>
                    <a href="{{ route('user.wallets.travel-card') }}" class="btn btn-light fw-bold rounded-pill" style="color:#1B164F;">Open Travel Card Wallet</a>
                </div>
            </div>
        </div>

        <div class="p-4 p-md-5 rounded-4" style="background: #F6F8FC; border: 1px solid rgba(45,38,119,0.10);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="bb-eyebrow bb-eyebrow-blue">SAFEGUARDING &amp; GOVERNANCE</span>
                    <h3 class="fw-bold mb-2" style="color:#1B164F;">Transparent Escrow Protection for Travelers &amp; Partners</h3>
                    <p class="mb-0" style="color:#5A6075; font-size:14.5px; line-height:1.65;">
                        All customer travel funds are safeguarded through a regulated independent third-party financial settlement partner under applicable Bank of Botswana frameworks, backed by daily reconciliation, QR check-in verification, and timestamped email receipts.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('legal.show', 'wallet-and-escrow-policy') }}" class="bb-pill-btn bb-pill-blue">
                        <i class="fa-solid fa-shield-halved me-2"></i> Read Wallet &amp; Escrow Policy
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
