@extends('user.master_layout')
@section('title')<title>Permanent Profile &amp; eKYC — Beyond Borders</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Permanent Profile &amp; eKYC Status</h3>
    <p class="crancy-header__text">Member Dashboard >> eKYC Verification</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0" style="color:#2D2677;">eKYC Identity Verification</h5>
                <span class="badge {{ ($user->kyc_status ?? 0) == 1 ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ ($user->kyc_status ?? 0) == 1 ? 'eKYC Verified' : 'Pending eKYC Verification' }}
                </span>
            </div>
            <p class="text-muted small">Complete eKYC once to unlock auto-filled bookings, Bank of Botswana escrow-protected wallets, and Olympus Pay wallet provisioning. Identity records are protected under Botswana's Data Protection Act.</p>
            <div class="row g-3 mt-2">
                <div class="col-md-6"><strong>Full Name:</strong> {{ $user->name }}</div>
                <div class="col-md-6"><strong>Email:</strong> {{ $user->email }}</div>
                <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone ?: 'Not set' }}</div>
                <div class="col-md-6"><strong>Address:</strong> {{ $user->address ?: 'Not set' }}</div>
            </div>
            <div class="mt-4">
                <a href="{{ route('user.edit-profile') }}" class="btn bb-btn-primary">Update Permanent Profile Details</a>
            </div>
        </div>
    </div>
</section>
@endsection
