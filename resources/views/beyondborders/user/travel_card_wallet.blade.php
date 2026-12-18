@extends('user.master_layout')
@section('title')
    <title>Travel Card &amp; Mobile Money Wallet — Beyond Borders</title>
@endsection

@section('body-header')
    <h3 class="crancy-header__title m-0">Travel Card &amp; Mobile Money</h3>
    <p class="crancy-header__text">Member Dashboard &gt;&gt; Travel Card Wallet (Mobile Money)</p>
@endsection

@section('body-content')
@php
    $balanceMajor = isset($wallet->balance_minor) ? number_format(((int) $wallet->balance_minor) / 100, 2) : '0.00';
    $currency = strtoupper((string) ($wallet->currency ?? 'BWP'));
    $providerLabels = [
        'orange_money' => 'Orange Money (Botswana)',
        'btc_smega' => 'BTC Smega',
        'mascom_myzaka' => 'Mascom MyZaka',
    ];
    $savedProvider = $mobileProfile->provider ?? old('provider', 'orange_money');
    $savedMsisdn = $mobileProfile->msisdn ?? old('msisdn', '');
    $savedHolder = $mobileProfile->account_holder_name ?? old('account_holder_name', $user->name ?? '');
@endphp

<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        {{-- Top Gradient Travel Card & Mobile Money Summary Card --}}
        <div class="row g-3 mg-top-20">
            <div class="col-12">
                <div class="bb-wallet-card bb-wallet-travel p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <div class="bb-wallet-label mb-1">
                                <span>TRAVEL CARD WALLET &middot; MOBILE MONEY READY</span>
                            </div>
                            <div class="bb-wallet-amount">{{ $currency }} {{ $balanceMajor }}</div>
                            <div class="bb-wallet-meta">
                                @if ($mobileProfile)
                                    Linked Rail: <strong>{{ $providerLabels[$mobileProfile->provider] ?? $mobileProfile->provider }}</strong> ({{ $mobileProfile->msisdn }})
                                @else
                                    Link your Botswana mobile money number below to enable Orange Money, BTC Smega, or Mascom MyZaka transfers.
                                @endif
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge rounded-pill px-3 py-2" style="background: rgba(76,174,227,0.22); color: #ffffff; font-size: 12px;">
                                <i class="fas fa-mobile-alt me-1"></i> Orange / Smega / MyZaka
                            </span>
                            <a href="{{ route('legal.show', 'wallet-and-escrow-policy') }}" class="badge rounded-pill px-3 py-2 text-decoration-none" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 12px;">
                                <i class="fas fa-shield-alt me-1"></i> Safeguarding Policy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mg-top-20">
            {{-- Card 1: Mobile Money Profile Setup --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fw-bold mb-0" style="color:#1B164F;">
                            <i class="fas fa-id-card me-2" style="color:#4CAEE3;"></i>Mobile Money Profile
                        </h5>
                        @if ($mobileProfile)
                            <span class="badge bg-success">Saved</span>
                        @else
                            <span class="badge bg-warning">Not Linked</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-3">
                        Save your preferred Botswana mobile money account on your permanent profile for faster, verified disbursements.
                    </p>

                    <form method="POST" action="{{ route('user.wallets.travel-card.profile') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Mobile Money Provider *</label>
                            <select name="provider" class="form-select" required>
                                @foreach ($providerLabels as $key => $label)
                                    <option value="{{ $key }}" {{ $savedProvider === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Botswana Mobile Number (+267) *</label>
                            <input type="text" name="msisdn" class="form-control" value="{{ $savedMsisdn }}" placeholder="+26774412898" required>
                            @error('msisdn')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Registered Account Holder Name *</label>
                            <input type="text" name="account_holder_name" class="form-control" value="{{ $savedHolder }}" placeholder="Full name matching mobile money registration" required>
                            @error('account_holder_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i> Save Mobile Money Profile
                        </button>
                    </form>
                </div>
            </div>

            {{-- Card 2: Load / Disburse to Third-Party Mobile Money --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h5 class="fw-bold mb-2" style="color:#1B164F;">
                        <i class="fas fa-paper-plane me-2" style="color:#F58220;"></i>Load Funds to Third-Party Mobile Money
                    </h5>
                    <p class="text-muted small mb-3">
                        Disburse eligible travel funds from your Travel Card Wallet to Orange Money, BTC Smega, or Mascom MyZaka. Every transfer receives a unique reference, idempotency protection, and a branded email receipt upon settlement confirmation.
                    </p>

                    <form method="POST" action="{{ route('user.wallets.travel-card.transfer') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Provider *</label>
                                <select name="provider" class="form-select" required>
                                    @foreach ($providerLabels as $key => $label)
                                        <option value="{{ $key }}" {{ $savedProvider === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Recipient Mobile Number (+267) *</label>
                                <input type="text" name="msisdn" class="form-control" value="{{ $savedMsisdn }}" placeholder="+26774412898" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Amount (BWP) *</label>
                                <input type="number" name="amount" step="0.01" min="10" max="50000" class="form-control" placeholder="100.00" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100" {{ !$olympusEnabled ? 'disabled' : '' }}>
                                    <i class="fas fa-exchange-alt me-2"></i> Load to Mobile Money
                                </button>
                            </div>
                        </div>

                        @if (!$olympusEnabled)
                            <div class="mt-3 p-3 rounded-3" style="background: rgba(245,130,32,0.10); border-left: 4px solid #F58220; font-size: 13px; color: #7C3AED;">
                                <strong style="color:#1B164F;">Pre-Launch Protection Active:</strong>
                                <span style="color:#4A5268;">You can save and verify your Mobile Money Profile now. Live BWP disbursements will activate automatically once wallet settlement goes live.</span>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- Card 3: Mobile Money Disbursement Ledger --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-20 mb-4">
            <h5 class="fw-bold mb-3" style="color:#1B164F;">
                <i class="fas fa-history me-2" style="color:#D62884;"></i>Mobile Money Transfer History
            </h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Provider</th>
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
                                <td>{{ $providerLabels[$tx->provider] ?? $tx->provider }}</td>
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
                                    No mobile money transfers recorded yet. Once active, every disbursement and settlement receipt will appear here.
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
