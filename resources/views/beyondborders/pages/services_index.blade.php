@extends('layout_inner_page')

@section('title')
    <title>Travel Services - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 62%, #D62884 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 780px;">
            <span class="bb-hero-badge">ONE CONNECTED ECOSYSTEM</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Curated Travel &amp; Mobility Services</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.90); font-size: 15.5px; line-height: 1.65;">
                From verified hotels, car rentals, and flights to medical travel, education tours, investment delegations, safaris, Safari Shop, and our centralized Corporate Travel Portal.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('front.tourbooking.services') }}" class="bb-pill-btn bb-pill-orange">
                    <i class="fa-solid fa-compass me-2"></i> Search Live Marketplace
                </a>
                <a href="{{ route('beyondborders.corporate') }}" class="bb-pill-btn bb-pill-sky">
                    <i class="fa-solid fa-building me-2"></i> Corporate Portal
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="row g-4">
            @foreach ($catalog as $slug => $srv)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('beyondborders.services.show', $slug) }}" class="bg-white rounded-4 overflow-hidden shadow-sm h-100 d-flex flex-column text-decoration-none bb-accent-top-{{ $srv['accent'] }}" style="border: 1px solid rgba(45,38,119,0.09);">
                        <div style="height: 185px; overflow: hidden;">
                            <img src="{{ asset($srv['placeholder_image']) }}" alt="{{ $srv['name'] }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="bb-service-icon bb-icon-{{ $srv['accent'] }}" style="width:40px;height:40px;font-size:16px;"><i class="fa-solid {{ $srv['icon'] }}"></i></span>
                                <h3 class="fw-bold mb-0" style="color: #1B164F; font-size: 19px;">{{ $srv['name'] }}</h3>
                            </div>
                            <p style="color: #5A6075; font-size: 14px; line-height: 1.6;">{{ $srv['overview'] }}</p>
                            <span class="mt-auto fw-bold" style="color: #2D2677; font-size: 13.5px;">Explore {{ $srv['name'] }} <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach

            {{-- Safari Shop & Corporate Portal Direct Cards --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('product.shop') }}" class="bg-white rounded-4 overflow-hidden shadow-sm h-100 d-flex flex-column text-decoration-none bb-accent-top-sky" style="border: 1px solid rgba(45,38,119,0.09);">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="bb-service-icon bb-icon-sky mb-3"><i class="fa-solid fa-bag-shopping"></i></span>
                        <h3 class="fw-bold mb-2" style="color: #1B164F; font-size: 19px;">Safari Shop</h3>
                        <p style="color: #5A6075; font-size: 14px; line-height: 1.6;">Curated safari apparel, travel essentials, and regional Botswana merchandise delivered with full return &amp; refund protection.</p>
                        <span class="mt-auto fw-bold" style="color: #2D2677; font-size: 13.5px;">Visit Safari Shop <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('beyondborders.corporate') }}" class="bg-white rounded-4 overflow-hidden shadow-sm h-100 d-flex flex-column text-decoration-none bb-accent-top-blue" style="border: 1px solid rgba(45,38,119,0.09);">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="bb-service-icon bb-icon-blue mb-3"><i class="fa-solid fa-building-user"></i></span>
                        <h3 class="fw-bold mb-2" style="color: #1B164F; font-size: 19px;">Centralized Corporate Portal</h3>
                        <p style="color: #5A6075; font-size: 14px; line-height: 1.6;">Manage employee roles, departmental travel budgets, real-time approvals, Corporate Wallet funding, and one consolidated VAT-compliant invoice.</p>
                        <span class="mt-auto fw-bold" style="color: #2D2677; font-size: 13.5px;">Open Corporate Portal <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
