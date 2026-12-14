@extends('user.master_layout')
@section('title')<title>My Invoices — Beyond Borders</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Invoices (Merchant Uploaded Receipts)</h3>
    <p class="crancy-header__text">Member Dashboard >> Invoices</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 style="color:#2D2677;">Booking &amp; Merchant Invoices</h5>
            <p class="text-muted small">All VAT-compliant invoices uploaded by verified Beyond Borders travel partners appear here automatically after booking confirmation and check-in.</p>
            <div class="alert alert-light border text-muted mb-0">No merchant invoices uploaded for your account yet.</div>
        </div>
    </div>
</section>
@endsection
