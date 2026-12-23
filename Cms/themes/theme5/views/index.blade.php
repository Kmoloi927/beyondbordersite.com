@extends('theme::layouts.app')
@section('title')
    <title>Beyond Borders Travel Agency - Pay with Confidence</title>
    <meta name="title" content="Beyond Borders Travel Agency - Pay with Confidence">
    <meta name="description" content="One connected platform for travel, payments and rewards. Discover destinations, book trusted services, manage travel wallets, earn rewards and refer friends.">
@endsection

@section('front-content')

    {{-- 1. Hero + Live Booking Search --}}
    @include('theme::components.hero')

    {{-- 2. Featured Destinations (Dubai, Zanzibar, SA, Botswana Lodges) --}}
    <section class="bb-section bb-bg-white">
        <div class="container">
            <div class="row align-items-end mb-40">
                <div class="col-lg-8">
                    <span class="bb-eyebrow bb-eyebrow-sky">SIGNATURE DESTINATIONS</span>
                    <h2 class="bb-section-title">Discover Curated Destinations</h2>
                    <p class="bb-section-sub">Explore verified hotels, lodges, flights, safaris, medical, education and investment journeys across our flagship corridors.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('front.tourbooking.services') }}" class="bb-link-btn">View All Destinations <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="row g-4">
                @php
                    $bbDestinations = [
                        ['slug' => 'dubai', 'media_key' => 'bb_home_dest_dubai', 'name' => 'Dubai', 'tag' => 'Luxury & Investment', 'accent' => 'blue', 'icon' => 'fa-city', 'desc' => 'World-class hospitality, trade exhibitions, luxury stays and business networking hubs.'],
                        ['slug' => 'zanzibar', 'media_key' => 'bb_home_dest_zanzibar', 'name' => 'Zanzibar', 'tag' => 'Island Escape', 'accent' => 'sky', 'icon' => 'fa-umbrella-beach', 'desc' => 'Turquoise coastlines, curated beach resorts, cultural spice tours and leisure getaways.'],
                        ['slug' => 'south-africa', 'media_key' => 'bb_home_dest_south_africa', 'name' => 'South Africa', 'tag' => 'Medical, Education & Leisure', 'accent' => 'purple', 'icon' => 'fa-earth-africa', 'desc' => 'Premier hospitals, top universities, corporate conferences, Cape Town & Johannesburg stays.'],
                        ['slug' => 'botswana-lodges', 'media_key' => 'bb_home_dest_botswana', 'name' => 'Botswana Lodges', 'tag' => 'Safari & Heritage', 'accent' => 'orange', 'icon' => 'fa-binoculars', 'desc' => 'Okavango Delta, Chobe, Maun and Gaborone lodges with verified local safari operators.'],
                    ];
                @endphp
                @foreach ($bbDestinations as $dest)
                    @php $destImg = \App\Http\Controllers\Admin\HomeMediaController::resolveImage($dest['media_key']); @endphp
                    <div class="col-xl-3 col-md-6">
                        <a href="{{ route('beyondborders.destinations.show', $dest['slug']) }}" class="bb-dest-card bb-card-with-hero bb-accent-top-{{ $dest['accent'] }}">
                            <div class="bb-card-hero-media">
                                <img src="{{ asset($destImg) }}?v={{ @filemtime(public_path($destImg)) ?: 1 }}" alt="{{ $dest['name'] }}" loading="lazy">
                                <span class="bb-card-hero-scrim"></span>
                                <span class="bb-floating-icon bb-float-{{ $dest['accent'] }}">
                                    <i class="fa-solid {{ $dest['icon'] }}"></i>
                                </span>
                            </div>
                            <div class="bb-card-hero-body">
                                <span class="bb-dest-tag mt-0">{{ $dest['tag'] }}</span>
                                <h3 class="bb-dest-title">{{ $dest['name'] }}</h3>
                                <p class="bb-dest-desc">{{ $dest['desc'] }}</p>
                                <span class="bb-card-cta">Explore {{ $dest['name'] }} <i class="fa-solid fa-arrow-right ms-1"></i></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Curated Services Ecosystem --}}
    <section class="bb-section bb-bg-tint">
        <div class="container">
            <div class="text-center mx-auto mb-45" style="max-width: 720px;">
                <span class="bb-eyebrow bb-eyebrow-purple">ONE CONNECTED PLATFORM</span>
                <h2 class="bb-section-title">Book Trusted Travel &amp; Lifestyle Services</h2>
                <p class="bb-section-sub">Book once with your permanent digital profile — your details auto-fill across every service, wallet and journey.</p>
            </div>
            @php
                $bbServices = [
                    ['title' => 'Hotels & Lodges', 'icon' => 'fa-hotel', 'color' => 'blue', 'url' => route('front.tourbooking.services', ['search' => 'hotel']), 'desc' => 'Verified hotels, boutique guesthouses and luxury safari lodges.'],
                    ['title' => 'Car Rentals', 'icon' => 'fa-car', 'color' => 'sky', 'url' => route('front.tourbooking.services', ['search' => 'car']), 'desc' => 'Airport transfers, executive chauffeurs and self-drive rentals.'],
                    ['title' => 'Flights', 'icon' => 'fa-plane-departure', 'color' => 'purple', 'url' => route('front.tourbooking.services', ['search' => 'flight']), 'desc' => 'Regional and international itineraries coordinated in one portal.'],
                    ['title' => 'Medical Travel', 'icon' => 'fa-heart-pulse', 'color' => 'orange', 'url' => route('front.tourbooking.services', ['search' => 'medical']), 'desc' => 'End-to-end hospital appointments, recovery stays and transfers.'],
                    ['title' => 'Education Travel', 'icon' => 'fa-graduation-cap', 'color' => 'blue', 'url' => route('front.tourbooking.services', ['search' => 'education']), 'desc' => 'University tours, student placements and academic exchange travel.'],
                    ['title' => 'Investment Trips', 'icon' => 'fa-chart-line', 'color' => 'purple', 'url' => route('front.tourbooking.services', ['search' => 'investment']), 'desc' => 'Factory visits, trade exhibitions and supplier discovery tours.'],
                    ['title' => 'Safari & Tours', 'icon' => 'fa-compass', 'color' => 'orange', 'url' => route('front.tourbooking.services', ['search' => 'safari']), 'desc' => 'Guided wildlife expeditions, excursions and cultural experiences.'],
                    ['title' => 'Safari Shop', 'icon' => 'fa-bag-shopping', 'color' => 'sky', 'url' => route('product.shop'), 'desc' => 'Curated travel gear, safari essentials and regional merchandise.'],
                    ['title' => 'Corporate Portal', 'icon' => 'fa-building-user', 'color' => 'blue', 'url' => route('beyondborders.corporate'), 'desc' => 'Centralized company bookings, budgets, approvals & single VAT invoice.'],
                ];
            @endphp
            <div class="row g-4">
                @foreach ($bbServices as $srv)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ $srv['url'] }}" class="bb-service-card">
                            <div class="bb-service-icon bb-icon-{{ $srv['color'] }}">
                                <i class="fa-solid {{ $srv['icon'] }}"></i>
                            </div>
                            <div>
                                <h4 class="bb-service-title">{{ $srv['title'] }}</h4>
                                <p class="bb-service-desc mb-0">{{ $srv['desc'] }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Live Bookable Marketplace Packages (Preserved Tourex DB Integration) --}}
    @include('theme::components.tour-package')

    {{-- 5. Four Curated Tour Package Pillars (Leisure, Corporate, Investment, Sports) --}}
    <section class="bb-section bb-bg-white">
        <div class="container">
            <div class="text-center mx-auto mb-45" style="max-width: 760px;">
                <span class="bb-eyebrow bb-eyebrow-orange">TRAVEL WITH PURPOSE. EXPERIENCE MORE.</span>
                <h2 class="bb-section-title">Packages Designed Around Why You Travel</h2>
                <p class="bb-section-sub">From leisure discovery to executive corporate travel, international investment delegations and organized sports teams.</p>
            </div>
            @php
                $pillars = [
                    [
                        'media_key' => 'bb_home_pillar_leisure',
                        'title' => 'Leisure Travel',
                        'tagline' => 'Discover. Experience. Remember.',
                        'accent' => 'sky',
                        'icon' => 'fa-sun',
                        'items' => ['Accommodation & Resorts', 'Flights & Airport Transfers', 'Car Rentals & Local Transport', 'Guided Tours & Excursions'],
                        'url' => route('beyondborders.services.show', 'hotels'),
                    ],
                    [
                        'media_key' => 'bb_home_pillar_corporate',
                        'title' => 'Corporate Travel',
                        'tagline' => 'One Portal for Your Company.',
                        'accent' => 'blue',
                        'icon' => 'fa-briefcase',
                        'items' => ['Employee & Guest Accommodation', 'Department Budgets & Approvals', 'Group & Executive Transfers', 'Single Consolidated VAT Invoice'],
                        'url' => route('beyondborders.corporate'),
                    ],
                    [
                        'media_key' => 'bb_home_pillar_investment',
                        'title' => 'Investment Travel',
                        'tagline' => 'Discover. Learn. Build.',
                        'accent' => 'purple',
                        'icon' => 'fa-industry',
                        'items' => ['Factory & Production Visits', 'Trade Exhibitions & Tech Hubs', 'Business & Industry Tours', 'Supplier & Market Discovery'],
                        'url' => route('beyondborders.services.show', 'investment-trips'),
                    ],
                    [
                        'media_key' => 'bb_home_pillar_sports',
                        'title' => 'Sports Travel',
                        'tagline' => 'One Platform for the Team.',
                        'accent' => 'orange',
                        'icon' => 'fa-trophy',
                        'items' => ['Team & Training Camp Stays', 'Group Transport & Flights', 'Tournament & Match Logistics', 'Meal Plans & Roster Profiles'],
                        'url' => route('beyondborders.services.show', 'safari-tours'),
                    ],
                ];
            @endphp
            <div class="row g-4">
                @foreach ($pillars as $p)
                    @php $pillarImg = \App\Http\Controllers\Admin\HomeMediaController::resolveImage($p['media_key']); @endphp
                    <div class="col-xl-3 col-md-6">
                        <div class="bb-pillar-card bb-card-with-hero bb-accent-top-{{ $p['accent'] }}">
                            <div class="bb-card-hero-media">
                                <img src="{{ asset($pillarImg) }}?v={{ @filemtime(public_path($pillarImg)) ?: 1 }}" alt="{{ $p['title'] }}" loading="lazy">
                                <span class="bb-card-hero-scrim"></span>
                                <span class="bb-floating-icon bb-float-{{ $p['accent'] }}">
                                    <i class="fa-solid {{ $p['icon'] }}"></i>
                                </span>
                            </div>
                            <div class="bb-card-hero-body">
                                <div class="bb-pillar-head">
                                    <h3 class="bb-pillar-title mt-0">{{ $p['title'] }}</h3>
                                    <p class="bb-pillar-tagline">{{ $p['tagline'] }}</p>
                                </div>
                                <ul class="bb-pillar-list">
                                    @foreach ($p['items'] as $item)
                                        <li><i class="fa-solid fa-circle-check"></i> {{ $item }}</li>
                                    @endforeach
                                </ul>
                                <a href="{{ $p['url'] }}" class="bb-pillar-link">Explore {{ $p['title'] }} <i class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. How the Platform Works (6-Step Connected Journey + Wallets & Referrals) --}}
    <section class="bb-section bb-bg-tint">
        <div class="container">
            <div class="text-center mx-auto mb-45" style="max-width: 760px;">
                <span class="bb-eyebrow bb-eyebrow-blue">ONE PLATFORM. ONE MEMBER PROFILE.</span>
                <h2 class="bb-section-title">How Beyond Borders Works</h2>
                <p class="bb-section-sub">A single connected journey uniting your Permanent Digital Profile, Travel Wallets, Verified Check-In and Referral Rewards.</p>
            </div>
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Register a Profile', 'desc' => 'Sign up or scan a Member QR code to unlock your permanent digital travel profile.', 'color' => 'blue'],
                    ['num' => '02', 'title' => 'Deposit Funds', 'desc' => 'Load your Deposit Wallet securely and manage Travel Card and Rewards balances.', 'color' => 'sky'],
                    ['num' => '03', 'title' => 'Book a Service', 'desc' => 'Reserve hotels, cars, flights, safaris or corporate trips with auto-filled details.', 'color' => 'purple'],
                    ['num' => '04', 'title' => 'Check In', 'desc' => 'Present your Member QR confirmation upon arrival for instant partner verification.', 'color' => 'orange'],
                    ['num' => '05', 'title' => 'Merchant Settlement', 'desc' => 'Verified service delivery triggers transparent, automated partner settlement.', 'color' => 'blue'],
                    ['num' => '06', 'title' => 'Referral Settlement', 'desc' => 'Earn and settle rewards on qualifying bookings made by members you refer.', 'color' => 'purple'],
                ];
            @endphp
            <div class="row g-4">
                @foreach ($steps as $st)
                    <div class="col-lg-4 col-md-6">
                        <div class="bb-step-card">
                            <span class="bb-step-num bb-num-{{ $st['color'] }}">{{ $st['num'] }}</span>
                            <h4 class="bb-step-title">{{ $st['title'] }}</h4>
                            <p class="bb-step-desc mb-0">{{ $st['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Wallets & Referrals Highlight Bar --}}
            <div style="padding-top: 15px;">
                <div class="bb-wallet-strip mt-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <h3 class="text-white fw-bold mb-2">Three Smart Wallets. One Permanent Profile.</h3>
                            <p class="text-white-50 mb-0">
                                Manage your <strong class="text-white">Deposit Wallet</strong>, <strong class="text-white">Rewards Wallet</strong> and <strong class="text-white">Travel Card Wallet</strong> from a single dashboard — and share your personal QR code to earn rewards whenever referred members complete qualifying bookings.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="{{ route('beyondborders.join') }}" class="bb-pill-btn bb-pill-orange">
                                <i class="fa-solid fa-wallet me-2"></i> Open Your Member Wallet
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Corporate Centralized Booking System Highlight --}}
    <section class="bb-section bb-bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="bb-eyebrow bb-eyebrow-blue">FOR ORGANIZATIONS &amp; ENTERPRISES</span>
                    <h2 class="bb-section-title">Centralized Corporate Travel Portal</h2>
                    <p class="bb-section-sub mb-4">Eliminate scattered receipts and manual travel approvals. Equip your finance and operations teams with one governed booking environment.</p>
                    <div class="bb-corp-list">
                        <div class="bb-corp-item">
                            <span class="bb-corp-dot bb-dot-blue">1</span>
                            <div><strong>Company Profile &amp; Policies</strong> — Register once with compliance verification, travel rules and governance limits.</div>
                        </div>
                        <div class="bb-corp-item">
                            <span class="bb-corp-dot bb-dot-sky">2</span>
                            <div><strong>Employees &amp; Role Permissions</strong> — Assign Traveler, Approver and Finance roles in real time.</div>
                        </div>
                        <div class="bb-corp-item">
                            <span class="bb-corp-dot bb-dot-purple">3</span>
                            <div><strong>Budgets &amp; Approval Workflows</strong> — Set departmental spend caps with instant approval notifications.</div>
                        </div>
                        <div class="bb-corp-item">
                            <span class="bb-corp-dot bb-dot-orange">4</span>
                            <div><strong>Single VAT-Compliant Invoice &amp; Corporate Wallet</strong> — Consolidate hotels, flights and transfers with CSV/PDF accounting exports.</div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('beyondborders.corporate') }}" class="bb-pill-btn bb-pill-blue">
                            <i class="fa-solid fa-building me-2"></i> Launch Corporate Portal
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bb-values-panel">
                        <span class="bb-eyebrow bb-eyebrow-purple">OUR MISSION &amp; CORE VALUES</span>
                        <h3 class="fw-bold mb-3" style="color:#1B164F;">Where Travel Meets Trust. Where Payments Meet Possibility.</h3>
                        <p style="color:#5A6075;font-size:14.5px;line-height:1.65;">
                            We eliminate friction and risk from cross-border travel transactions through verified profiles, digital wallets and transparent partner settlement — empowering travelers and businesses to explore with confidence.
                        </p>
                        <div class="row g-3 mt-2">
                            @foreach ([
                                ['Trust', 'fa-shield-halved', 'blue'],
                                ['Innovation', 'fa-lightbulb', 'sky'],
                                ['Convenience', 'fa-bolt', 'orange'],
                                ['Transparency', 'fa-eye', 'purple'],
                                ['Partnership', 'fa-handshake', 'blue'],
                                ['Responsibility', 'fa-award', 'orange'],
                            ] as $val)
                                <div class="col-6">
                                    <div class="bb-value-chip">
                                        <i class="fa-solid {{ $val[1] }} bb-text-{{ $val[2] }}"></i>
                                        <span>{{ $val[0] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Become a Partner CTA & Official Contacts --}}
    <section class="bb-partner-cta">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="bb-hero-badge mb-2">BECOME A BEYOND BORDERS PARTNER</span>
                    <h2 class="text-white fw-bold mb-2">Operate a Hotel, Lodge, Car Rental or Tour Company?</h2>
                    <p class="text-white-50 mb-0">
                        Showcase your verified services to members and corporate accounts across Botswana and beyond. Enjoy structured bookings, digital check-in verification and streamlined payouts.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a href="{{ route('user.register') }}" class="bb-pill-btn bb-pill-orange">
                            <i class="fa-solid fa-store me-2"></i> Register as Partner
                        </a>
                        <a href="mailto:partners@beyondbordersite.com" class="bb-pill-btn bb-pill-outline">
                            <i class="fa-solid fa-envelope me-2"></i> Contact Partners Desk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
