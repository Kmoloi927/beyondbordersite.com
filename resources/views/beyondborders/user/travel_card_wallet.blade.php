@extends('user.master_layout')
@section('title')
    <title>Travel Card &amp; Mobile Money Wallet — Beyond Borders</title>
@endsection

@section('body-header')
    <h3 class="crancy-header__title m-0">Travel Card &amp; Mobile Money Wallet</h3>
    <p class="crancy-header__text">Member Dashboard &gt;&gt; Travel Card &amp; Mobile Money Wallet</p>
@endsection

@section('body-content')
@php
    $balanceMajor = isset($wallet->balance_minor) ? number_format(((int) $wallet->balance_minor) / 100, 2) : '0.00';
    $currency = strtoupper((string) ($wallet->currency ?? 'BWP'));
    $walletMask = isset($wallet->id) ? ('WAL-••••' . substr((string) $wallet->id, -4)) : 'Pending Wallet Provisioning';
    $walletStatus = ucfirst(str_replace('_', ' ', (string) ($wallet->status ?? 'pending_kyc')));
@endphp

<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        {{-- Top Gradient Mobile-Money Travel Wallet Summary Card --}}
        <div class="row g-3 mg-top-20">
            <div class="col-12">
                <div class="bb-wallet-card bb-wallet-travel p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <div class="bb-wallet-label mb-1">
                                <span>TRAVEL CARD &amp; MOBILE MONEY WALLET &middot; {{ $walletMask }}</span>
                            </div>
                            <div class="bb-wallet-amount">{{ $currency }} {{ $balanceMajor }}</div>
                            <div class="bb-wallet-meta">
                                Status: <strong>{{ $walletStatus }}</strong> &middot; Real-time balances, QR payments, booking splits &amp; verified settlement ledger.
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('user.wallets.deposit') }}" class="badge rounded-pill px-3 py-2 text-decoration-none" style="background: #F58220; color: #ffffff; font-size: 12px;">
                                <i class="fas fa-plus-circle me-1"></i> Fund Wallet
                            </a>
                            <a href="{{ route('user.refer-earn') }}" class="badge rounded-pill px-3 py-2 text-decoration-none" style="background: #4CAEE3; color: #ffffff; font-size: 12px;">
                                <i class="fas fa-qrcode me-1"></i> My Payment &amp; Check-In QR
                            </a>
                            <a href="{{ route('legal.show', 'wallet-and-escrow-policy') }}" class="badge rounded-pill px-3 py-2 text-decoration-none" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 12px;">
                                <i class="fas fa-shield-alt me-1"></i> Safeguarding Policy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3 Core Mobile-Money Wallet Capabilities --}}
        <div class="row g-4 mg-top-20">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-top: 4px solid #2D2677 !important;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="bb-quick-icon"><i class="fas fa-qrcode"></i></span>
                        <h5 class="fw-bold mb-0" style="color:#1B164F;">QR Code Payments &amp; Check-In</h5>
                    </div>
                    <p class="text-muted small mb-3">
                        Use your cryptographically signed Member QR code at verified hotels, safari lodges, and car rental partners to authorize bookings, verify arrival check-in, and release escrow settlement.
                    </p>
                    <a href="{{ route('user.refer-earn') }}" class="btn btn-primary btn-sm mt-auto">Open My QR Code</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-top: 4px solid #D62884 !important;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="bb-quick-icon" style="background:rgba(214,40,132,0.10);color:#D62884;"><i class="fas fa-code-branch"></i></span>
                        <h5 class="fw-bold mb-0" style="color:#1B164F;">Automated Payment Splits</h5>
                    </div>
                    <p class="text-muted small mb-3">
                        Every wallet booking automatically governs escrow allocation — separating net partner settlement, platform service fees, and qualifying loyalty/referral rewards with full auditability.
                    </p>
                    <a href="{{ route('user.wallets.rewards') }}" class="btn btn-outline-primary btn-sm mt-auto">View Rewards &amp; Splits</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="border-top: 4px solid #F58220 !important;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="bb-quick-icon" style="background:rgba(245,130,32,0.14);color:#F58220;"><i class="fas fa-exchange-alt"></i></span>
                        <h5 class="fw-bold mb-0" style="color:#1B164F;">Instant Wallet Checkout</h5>
                    </div>
                    <p class="text-muted small mb-3">
                        Pay for hotels, flights, car rentals, safaris, medical, education, and corporate trips directly from your verified BWP balance with instant timestamped email receipts.
                    </p>
                    <a href="{{ route('front.tourbooking.services') }}" class="btn btn-primary btn-sm mt-auto">Browse &amp; Pay with Wallet</a>
                </div>
            </div>
        </div>

        {{-- Wallet Payout / Transfer Request (Pre-Production Gated) --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-20">
            <h5 class="fw-bold mb-2" style="color:#1B164F;">
                <i class="fas fa-wallet me-2" style="color:#4CAEE3;"></i>Wallet Transfer &amp; Settlement Request
            </h5>
            <p class="text-muted small mb-3">
                Submit an idempotent BWP wallet transfer or approved settlement instruction directly from your Travel Card Wallet.
            </p>
            <form method="POST" action="{{ route('user.wallets.travel-card.transfer') }}">
                @csrf
                <input type="hidden" name="provider" value="wallet_transfer">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Recipient Wallet Reference / Member Number *</label>
                        <input type="text" name="msisdn" class="form-control" placeholder="e.g. +26774412898 or WAL-REF" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Amount (BWP) *</label>
                        <input type="number" name="amount" step="0.01" min="10" max="50000" class="form-control" placeholder="100.00" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100" {{ !$olympusEnabled ? 'disabled' : '' }}>
                            <i class="fas fa-paper-plane me-2"></i> Send Payment
                        </button>
                    </div>
                </div>
                @if (!$olympusEnabled)
                    <div class="mt-3 p-3 rounded-3" style="background: rgba(245,130,32,0.10); border-left: 4px solid #F58220; font-size: 13px;">
                        <strong style="color:#1B164F;">Pre-Launch Protection Active:</strong>
                        <span style="color:#4A5268;">Live BWP wallet transfers and automated split settlements will activate automatically upon wallet launch.</span>
                    </div>
                @endif
            </form>
        </div>

        {{-- Wallet Transaction & Split Ledger --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-20 mb-4">
            <h5 class="fw-bold mb-3" style="color:#1B164F;">
                <i class="fas fa-list-ul me-2" style="color:#D62884;"></i>Wallet Transactions &amp; Settlement Ledger
            </h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Type / Channel</th>
                            <th>Recipient</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date (CAT)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transfers as $tx)
                            <tr>
                                <td class="fw-bold" style="color:#1B164F;">{{ $tx->reference }}</td>
                                <td>Wallet Settlement</td>
                                <td>{{ $tx->msisdn }}</td>
                                <td class="fw-bold">{{ $tx->currency }} {{ number_format(((int) $tx->amount_minor) / 100, 2) }}</td>
                                <td>
                                    @if ($tx->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif ($tx->status === 'failed')
                                        <span class="badge bg-danger">Failed</span>
                                    @else
                                        <span class="badge bg-warning">{{ ucfirst($tx->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($tx->created_at)->timezone('Africa/Gaborone')->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No wallet transactions recorded yet. Once active, every wallet payment, QR check-in release, split, and settlement receipt will appear here.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
