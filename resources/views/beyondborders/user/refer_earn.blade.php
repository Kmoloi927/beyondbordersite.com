@extends('user.master_layout')
@section('title')
    <title>Refer &amp; Earn + QR Hub — Beyond Borders</title>
@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Refer &amp; Earn — QR Code Hub</h3>
    <p class="crancy-header__text">Member Dashboard >> Refer &amp; Earn</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="row mg-top-30 g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <span class="badge bg-primary mb-2" style="width:fit-content;">1. Onboarding &amp; Referral QR Code</span>
                    <h5 style="color:#2D2677;">Share to Refer Friends &amp; Earn Rewards</h5>
                    <p class="text-muted small">When a referred member scans this QR code, registers, loads a deposit, and completes a <strong>qualifying travel booking</strong>, your referral reward accrues automatically.</p>
                    <div class="text-center my-3">
                        <div id="bb-member-ref-qr" class="d-inline-block p-3 bg-white border rounded-3"></div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="bb-ref-link" value="{{ $joinUrl }}" readonly>
                        <button class="btn bb-btn-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('bb-ref-link').value)">Copy Link</button>
                    </div>
                    <div class="small text-muted">Referral Code: <strong><code>{{ $referralCode }}</code></strong></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <span class="badge bg-success mb-2" style="width:fit-content;">2. Merchant Check-In &amp; Payment QR</span>
                    <h5 style="color:#2D2677;">Permanent Member Check-In QR</h5>
                    <p class="text-muted small">Present this signed QR code at any verified Beyond Borders hotel, lodge, or car rental partner to confirm Check-In and trigger escrow merchant settlement.</p>
                    <div class="text-center my-3">
                        <div id="bb-member-checkin-qr" class="d-inline-block p-3 bg-white border rounded-3"></div>
                    </div>
                    <div class="small text-muted text-center">Member: <strong>{{ $user->name }}</strong> ({{ $user->email }})</div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.QRCode) {
        new QRCode(document.getElementById('bb-member-ref-qr'), {
            text: @json($joinUrl), width: 185, height: 185, colorDark: '#2D2677', colorLight: '#ffffff'
        });
        new QRCode(document.getElementById('bb-member-checkin-qr'), {
            text: @json($checkInPayload), width: 185, height: 185, colorDark: '#1E1954', colorLight: '#ffffff'
        });
    }
});
</script>
@endsection
