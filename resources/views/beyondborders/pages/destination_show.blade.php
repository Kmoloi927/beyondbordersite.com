@extends('layout_inner_page')

@section('title')
    <title>{{ $destination['name'] }} - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section class="position-relative" style="background: linear-gradient(135deg, rgba(27,22,79,0.92) 0%, rgba(45,38,119,0.84) 60%, rgba(76,174,227,0.72) 100%), url('{{ asset($destination['image']) }}') center/cover no-repeat; padding: 140px 0 68px;">
    <div class="container">
        <div style="max-width: 760px;">
            <a href="{{ route('beyondborders.destinations') }}" class="text-white-50 text-decoration-none d-inline-block mb-3" style="font-size: 13.5px; font-weight: 600;">
                <i class="fa-solid fa-arrow-left me-1"></i> All Destinations
            </a>
            <br>
            <span class="bb-hero-badge">{{ strtoupper($destination['tagline']) }}</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 44px);">{{ $destination['name'] }}</h1>
            <p class="mb-4" style="color: rgba(255,255,255,0.92); font-size: 15.5px; line-height: 1.65;">{{ $destination['overview'] }}</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('front.tourbooking.services', ['search' => $destination['search_term']]) }}" class="bb-pill-btn bb-pill-orange">
                    <i class="fa-solid fa-calendar-check me-2"></i> Book in {{ $destination['name'] }}
                </a>
                <a href="{{ route('beyondborders.corporate') }}" class="bb-pill-btn bb-pill-outline">
                    <i class="fa-solid fa-building me-2"></i> Corporate Group Quote
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-white">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden shadow-sm" style="border: 1px solid rgba(45,38,119,0.10);">
                    <img src="{{ asset($destination['image']) }}" alt="{{ $destination['name'] }}" class="w-100" style="height: 320px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="bb-eyebrow bb-eyebrow-{{ $destination['accent'] }}">WHY BOOK {{ strtoupper($destination['name']) }} WITH US</span>
                <h2 class="bb-section-title" style="font-size: 28px;">Curated Experiences, Protected Payments</h2>
                <ul class="list-unstyled mt-3 mb-4">
                    @foreach ($destination['highlights'] as $hl)
                        <li class="d-flex align-items-start gap-2 mb-3" style="color: #363C52; font-size: 15px;">
                            <i class="fa-solid fa-circle-check mt-1" style="color: #2D2677;"></i>
                            <span>{{ $hl }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($catalog as $otherSlug => $other)
                        <a href="{{ route('beyondborders.destinations.show', $otherSlug) }}"
                           class="px-3 py-2 rounded-pill text-decoration-none fw-bold"
                           style="font-size: 12.5px; {{ $otherSlug === $slug ? 'background:#2D2677;color:#ffffff;' : 'background:#F4F6FC;color:#2D2677;' }}">
                            {{ $other['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@if ($liveServices->count() > 0)
<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="bb-eyebrow bb-eyebrow-blue">LIVE MARKETPLACE LISTINGS</span>
                <h2 class="bb-section-title mb-0" style="font-size: 28px;">Available Packages &amp; Stays</h2>
            </div>
            <a href="{{ route('front.tourbooking.services', ['search' => $destination['search_term']]) }}" class="bb-link-btn">
                View All Results <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach ($liveServices as $srv)
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('front.tourbooking.services.show', ['slug' => $srv->slug]) }}" class="bg-white rounded-4 overflow-hidden shadow-sm h-100 d-flex flex-column text-decoration-none" style="border: 1px solid rgba(45,38,119,0.09);">
                        <div style="height: 185px; overflow: hidden;">
                            <img src="{{ asset($srv->thumbnail?->file_path ?: $destination['image']) }}" alt="{{ $srv->translation?->title ?? 'Travel Service' }}" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span style="font-size: 12px; color: #5A6075;"><i class="fa-solid fa-location-dot me-1" style="color:#F58220;"></i> {{ $srv->location ?? $destination['name'] }}</span>
                            <h4 class="fw-bold mt-1 mb-2" style="color: #1B164F; font-size: 16px;">{{ $srv->translation?->title ?? 'Featured Package' }}</h4>
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2" style="border-top: 1px solid #F1F5F9;">
                                <span class="fw-bold" style="color: #2D2677; font-size: 15px;">{!! $srv->price_display !!}</span>
                                <span style="color: #D62884; font-size: 12.5px; font-weight: 700;">Book <i class="fa-solid fa-arrow-right ms-1"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
