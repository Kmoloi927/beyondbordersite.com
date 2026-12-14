@extends('user.master_layout')
@section('title')
    <title>Deposit Wallet — Beyond Borders</title>
@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Deposit Wallet (Primary Transaction Wallet)</h3>
    <p class="crancy-header__text">Member Dashboard >> Deposit Wallet</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="row mg-top-30">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg,#2D2677,#4CAEE3);">
                    <div class="small text-uppercase opacity-75">Authoritative Balance (Olympus Pay)</div>
                    <h2 class="text-white my-2">
                        {{ $wallet->currency ?? 'BWP' }} {{ number_format((($wallet->balance_minor ?? 0) / 100), 2) }}
                    </h2>
                    <div class="small">
                        Status: <span class="badge bg-light text-dark">{{ $wallet->status ?? 'Not Provisioned' }}</span>
                        @if(!$olympusEnabled)
                            <span class="badge bg-warning text-dark ms-1">Sandbox Gate Off</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h5 style="color:#2D2677;">Load Funds via Olympus Pay</h5>
                    <p class="text-muted small">Funds are held under Olympus Pay regulated custody (Bank of Botswana escrow framework). Wallet top-ups are reconciled via signed webhooks and authoritative balance reads.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn bb-btn-primary" {{ !$olympusEnabled ? 'disabled' : '' }}>Top Up via Payment Link / QR</button>
                        <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-primary">View My Bookings</a>
                        <a href="{{ route('user.refer-earn') }}" class="btn btn-outline-secondary">My QR Code</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="mb-3" style="color:#2D2677;">Wallet Ledger &amp; Balance Reduction History</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Date</th><th>Type</th><th>Reference</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse($movements as $m)
                            <tr>
                                <td>{{ $m->created_at_src }}</td>
                                <td><span class="badge bg-secondary">{{ $m->kind }}</span></td>
                                <td>{{ $m->reference ?? $m->id }}</td>
                                <td>{{ $m->currency }} {{ number_format($m->amount_minor / 100, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No wallet transactions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
