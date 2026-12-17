@extends('layout_inner_page')

@section('title')
    <title>Legal &amp; Compliance Center - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 65%, #4CAEE3 100%); padding: 150px 0 70px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 760px;">
            <span class="bb-hero-badge">GOVERNANCE, TRANSPARENCY &amp; COMPLIANCE</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: 38px;">Legal &amp; Compliance Center</h1>
            <p class="mb-0" style="color: rgba(255,255,255,0.88); font-size: 15.5px;">
                Official policies governing the Beyond Borders Travel Agency PWA, Digital Wallets, Escrow Safeguarding, Data Protection, and Dispute Resolution under the laws of the Republic of Botswana.
            </p>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="row g-4">
            @foreach ($policies as $slug => $p)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('legal.show', $slug) }}" class="bb-dest-card bb-accent-top-{{ $p['accent'] }}">
                        <div class="bb-dest-icon bb-icon-{{ $p['accent'] }}">
                            <i class="fa-solid {{ $p['icon'] }}"></i>
                        </div>
                        <span class="bb-dest-tag">{{ $p['category'] }}</span>
                        <h3 class="bb-dest-title" style="font-size: 19px;">{{ $p['title'] }}</h3>
                        <p class="bb-dest-desc">{{ $p['summary'] }}</p>
                        <span class="bb-card-cta">Read Full Policy <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-5 p-4 p-md-5 bg-white rounded-4 shadow-sm" style="border: 1px solid rgba(45,38,119,0.10);">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="bb-eyebrow bb-eyebrow-blue">OFFICIAL COMPLIANCE DIRECTORY</span>
                    <h3 class="fw-bold mb-2" style="color:#1B164F;">Beyond Borders Travel Agency PTY LTD</h3>
                    <p class="mb-1" style="color:#5A6075;font-size:14px;"><strong>Company Registration:</strong> BW000660606</p>
                    <p class="mb-1" style="color:#5A6075;font-size:14px;"><strong>Office:</strong> Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Botswana</p>
                    <p class="mb-0" style="color:#5A6075;font-size:14px;"><strong>Telephone:</strong> <a href="tel:+26774412898" style="color:#2D2677;font-weight:700;">+267 7441 2898</a></p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach ([
                            ['General & Privacy', 'info@beyondbordersite.com', 'sky'],
                            ['Bookings, Sales & Corporate', 'sales@beyondbordersite.com', 'blue'],
                            ['Finance, Ledger & Settlements', 'operations@beyondbordersite.com', 'purple'],
                            ['Support, Refunds & Disputes', 'support@beyondbordersite.com', 'orange'],
                            ['Governance & Security', 'admin@beyondbordersite.com', 'blue'],
                        ] as $mail)
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3" style="background:#F6F8FC;border:1px solid rgba(45,38,119,0.08);">
                                    <div style="font-size:11.5px;font-weight:700;text-transform:uppercase;color:#5A6075;">{{ $mail[0] }}</div>
                                    <a href="mailto:{{ $mail[1] }}" class="fw-bold bb-text-{{ $mail[2] }}" style="font-size:13.5px;text-decoration:none;">{{ $mail[1] }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
