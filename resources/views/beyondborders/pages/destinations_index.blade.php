@extends('layout_inner_page')

@section('title')
    <title>Destinations - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 62%, #4CAEE3 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 760px;">
            <span class="bb-hero-badge">SIGNATURE CORRIDORS</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Discover Curated Destinations</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.90); font-size: 15.5px; line-height: 1.65;">
                Explore verified hotels, safari lodges, medical centers, universities, and investment hubs across Dubai, Zanzibar, South Africa, and Botswana — all protected by your permanent digital profile.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('beyondborders.join') }}" class="bb-pill-btn bb-pill-orange">
                    <i class="fa-solid fa-qrcode me-2"></i> Join with QR Code
                </a>
                <a href="{{ route('front.tourbooking.services') }}" class="bb-pill-btn bb-pill-outline">
                    <i class="fa-solid fa-magnifying-glass me-2"></i> Browse All Listings
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="row g-4">
            @foreach ($catalog as $slug => $dest)
                <div class="col-lg-6">
                    <div class="bg-white rounded-4 overflow-hidden shadow-sm h-100 d-flex flex-column bb-accent-top-{{ $dest['accent'] }}" style="border: 1px solid rgba(45,38,119,0.09);">
                        <div class="position-relative" style="height: 230px; overflow: hidden;">
                            <img src="{{ asset($dest['image']) }}" alt="{{ $dest['name'] }}" class="w-100 h-100" style="object-fit: cover;">
                            <span class="position-absolute top-0 start-0 m-3 px-3 py-1 rounded-pill text-white fw-bold" style="background: rgba(27,22,79,0.86); font-size: 12px;">
                                <i class="fa-solid {{ $dest['icon'] }} me-1"></i> {{ $dest['name'] }}
                            </span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <span class="bb-dest-tag mt-0">{{ $dest['tagline'] }}</span>
                            <h2 class="fw-bold mt-1 mb-2" style="color: #1B164F; font-size: 23px;">{{ $dest['name'] }}</h2>
                            <p style="color: #5A6075; font-size: 14.5px; line-height: 1.65;">{{ $dest['overview'] }}</p>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @foreach ($dest['ideal_for'] as $tag)
                                    <span class="px-3 py-1 rounded-pill" style="background: #F4F6FC; color: #2D2677; font-size: 12px; font-weight: 700;">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <a href="{{ route('beyondborders.destinations.show', $slug) }}" class="bb-pill-btn bb-pill-blue" style="padding: 10px 20px; font-size: 13.5px;">
                                    Explore {{ $dest['name'] }} <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                                <a href="{{ route('front.tourbooking.services', ['search' => $dest['search_term']]) }}" class="bb-pill-btn bb-pill-sky" style="padding: 10px 18px; font-size: 13.5px;">
                                    View Listings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
