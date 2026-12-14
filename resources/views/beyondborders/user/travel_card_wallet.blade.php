@extends('user.master_layout')
@section('title')<title>Travel Card Wallet — Beyond Borders</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Travel Card Wallet (3rd-Party Mobile Money)</h3>
    <p class="crancy-header__text">Member Dashboard >> Travel Card Wallet</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 style="color:#2D2677;">Load Funds to Third-Party Mobile Money</h5>
            <p class="text-muted small">Transfer eligible travel funds from your Travel Card Wallet to supported Botswana mobile money providers (Orange Money, Smega, MyZaka) via partner API once Olympus Pay live settlement is enabled.</p>
            <div class="row g-3 mt-2">
                <div class="col-md-4"><label class="form-label">Mobile Money Provider</label><select class="form-select"><option>Orange Money (Botswana)</option><option>BTC Smega</option><option>Mascom MyZaka</option></select></div>
                <div class="col-md-4"><label class="form-label">Mobile Number (+267)</label><input type="text" class="form-control" placeholder="+267 7X XXX XXX"></div>
                <div class="col-md-4"><label class="form-label">Amount (BWP)</label><input type="number" step="0.01" class="form-control" placeholder="0.00"></div>
            </div>
            <div class="mt-3">
                <button type="button" class="btn bb-btn-primary" {{ !$olympusEnabled ? 'disabled' : '' }}>Load to Mobile Money</button>
                @if(!$olympusEnabled)<span class="small text-muted ms-2">Disabled while <code>OLYMPUS_PAY_ENABLED=false</code> (Section 18 pre-production gate).</span>@endif
            </div>
        </div>
    </div>
</section>
@endsection
