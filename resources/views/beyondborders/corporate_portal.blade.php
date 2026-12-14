@extends('layout_inner_page')

@section('title')
    <title>Centralized Corporate Travel Portal — Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section class="py-5" style="margin-top: 110px; background: #f6f7fb;">
    <div class="container py-4">
        <div class="p-4 p-md-5 rounded-4 text-white mb-4" style="background: linear-gradient(135deg, #2D2677 0%, #4CAEE3 100%);">
            <span class="badge bg-white text-dark mb-2">Corporate Centralised Booking System</span>
            <h2 class="text-white mb-2">One Portal for Your Company's Travel &amp; Escrow Wallet</h2>
            <p class="mb-0">Register once with eKYC and compliance documents, manage employee roles &amp; approval budgets, and consolidate all company bookings into a single VAT-compliant invoice.</p>
        </div>

        <div class="row g-4">
            @foreach([
                ['1. Company Profile & eKYC', 'Register your company once with eKYC and compliance docs. Configure company branding, travel policies, and governance rules.'],
                ['2. Add Employees & Roles', 'Invite team members and assign real-time permissions: Traveler, Approver, or Finance.'],
                ['3. Set Budgets & Approvals', 'Define departmental budgets, approval thresholds, and spending limits with real-time booking approval notifications.'],
                ['4. Centralized Billing — Single Invoice', 'Consolidate hotels, flights, and car rentals into one VAT-compliant invoice with PDF/CSV accounting exports.'],
                ['5. Travel Reports & Corporate Wallet', 'Track spend analytics and fund all employee trips from one Olympus Pay escrow-protected Corporate Wallet (mobile money ready).'],
                ['6. Sports & Investment Group Travel', 'Dedicated coordination for sports clubs, academies, factory visits, trade exhibitions, and executive travel.'],
            ] as [$heading, $desc])
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                    <h5 style="color:#2D2677;">{{ $heading }}</h5>
                    <p class="text-muted mb-0">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('user.login') }}" class="btn bb-btn-primary px-4 py-2 me-2">Corporate Login</a>
            <a href="mailto:reservations@beyondbordersite.com?subject=Corporate%20Travel%20Portal%20Onboarding" class="btn btn-outline-primary px-4 py-2">Request Corporate Onboarding</a>
        </div>
    </div>
</section>
@endsection
