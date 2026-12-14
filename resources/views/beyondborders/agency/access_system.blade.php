@extends('agency.master_layout')
@section('title')<title>Merchant Access System (QR Check-In &amp; Pay) — Beyond Borders</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Access System — Member QR Check-In &amp; Clicks Pay</h3>
    <p class="crancy-header__text">Merchant Dashboard >> Access System</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 style="color:#2D2677;">Verify Member Check-In &amp; Initiate Settlement</h5>
            <p class="text-muted small">Scan or paste the traveller's Beyond Borders Check-In QR payload or Booking ID to confirm Check-In, click Pay, and trigger escrow payout + referral settlement.</p>
            <div class="row g-3 mt-1">
                <div class="col-md-6"><label class="form-label">Member QR Payload or Booking Reference</label><input type="text" class="form-control" placeholder="Paste BB_MEMBER_CHECKIN QR or Booking #"></div>
                <div class="col-md-3"><label class="form-label">Booking Amount (BWP)</label><input type="number" step="0.01" class="form-control" placeholder="0.00"></div>
                <div class="col-md-3 d-flex align-items-end"><button type="button" class="btn bb-btn-primary w-100" {{ !$olympusEnabled ? 'disabled' : '' }}>Confirm Check-In &amp; Pay</button></div>
            </div>
        </div>
    </div>
</section>
@endsection
