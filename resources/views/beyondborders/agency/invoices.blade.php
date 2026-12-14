@extends('agency.master_layout')
@section('title')<title>Upload Invoice — Merchant Dashboard</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Upload Booking Invoice</h3>
    <p class="crancy-header__text">Merchant Dashboard >> Upload Invoice</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 style="color:#2D2677;">Merchant Invoice Upload</h5>
            <p class="text-muted small">Upload VAT-compliant PDF/JPG/PNG invoices linked to confirmed reservations (<code>reservations@beyondbordersite.com</code>). Files are strictly validated and stored securely.</p>
            <div class="alert alert-light border text-muted mb-0">Select a confirmed booking from <strong>Bookings</strong> to attach its invoice.</div>
        </div>
    </div>
</section>
@endsection
