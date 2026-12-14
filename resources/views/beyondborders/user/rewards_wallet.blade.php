@extends('user.master_layout')
@section('title')<title>Rewards Wallet — Beyond Borders</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Rewards Wallet (Loyalty &amp; Rewards)</h3>
    <p class="crancy-header__text">Member Dashboard >> Rewards Wallet</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="row mg-top-30 g-4">
            <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-4"><div class="small text-muted">Points Earned</div><h3 style="color:#2D2677;">0 pts</h3><div class="small text-muted">From qualifying bookings &amp; referrals</div></div></div>
            <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-4"><div class="small text-muted">Redeemable Value</div><h3 style="color:#D62884;">BWP 0.00</h3><div class="small text-muted">Discounts, vouchers &amp; travel expenses</div></div></div>
            <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-4"><div class="small text-muted">Next Settlement Cycle</div><h3 style="color:#4CAEE3;">Monthly</h3><div class="small text-muted">Subject to completed booking validation</div></div></div>
        </div>
    </div>
</section>
@endsection
