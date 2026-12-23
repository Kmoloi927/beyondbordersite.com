@extends('layout_inner_page')

@section('title')
    <title>Centralized Corporate Travel Portal — Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 62%, #4CAEE3 100%); padding: 140px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 820px;">
            <span class="bb-hero-badge">CORPORATE CENTRALISED BOOKING SYSTEM</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">One Portal for Your Company's Travel &amp; Corporate Wallet</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.92); font-size: 15.5px; line-height: 1.65;">
                Register once with company compliance documents, manage employee roles &amp; approval budgets, and consolidate all company bookings into a single VAT-compliant invoice.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('user.login') }}" class="bb-pill-btn bb-pill-orange">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Corporate Login
                </a>
                <a href="mailto:reservations@beyondbordersite.com?subject=Corporate%20Travel%20Portal%20Onboarding" class="bb-pill-btn bb-pill-outline">
                    <i class="fa-solid fa-envelope me-2"></i> Request Corporate Onboarding
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: #f6f7fb;">
    <div class="container py-4">
        <div class="row g-4">
            @foreach([
                ['1. Company Profile & Compliance', 'Register your company once with verified compliance docs. Configure company branding, travel policies, and governance rules.'],
                ['2. Add Employees & Roles', 'Invite team members and assign real-time permissions: Traveler, Approver, or Finance.'],
                ['3. Set Budgets & Approvals', 'Define departmental budgets, approval thresholds, and spending limits with real-time booking approval notifications.'],
                ['4. Centralized Billing — Single Invoice', 'Consolidate hotels, flights, and car rentals into one VAT-compliant invoice with PDF/CSV accounting exports.'],
                ['5. Travel Reports & Corporate Wallet', 'Track spend analytics and fund all employee trips from one protected Corporate Wallet.'],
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
    </div>
</section>
@endsection
