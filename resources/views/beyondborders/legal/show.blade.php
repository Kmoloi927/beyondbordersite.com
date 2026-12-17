@extends('layout_inner_page')

@section('title')
    <title>{{ $policy['title'] }} - Beyond Borders Travel Agency</title>
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 68%, #4CAEE3 100%); padding: 145px 0 56px;">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <a href="{{ route('legal.index') }}" class="text-white-50 text-decoration-none d-inline-block mb-2" style="font-size:13.5px;font-weight:600;">
                    <i class="fa-solid fa-arrow-left me-1"></i> Legal &amp; Compliance Center
                </a>
                <h1 class="text-white fw-bold mb-1" style="font-size: 32px;">{{ $policy['title'] }}</h1>
                <span class="bb-hero-badge mb-0 mt-2">{{ $policy['category'] }}</span>
            </div>
            <div>
                <button type="button" onclick="window.print()" class="bb-pill-btn bb-pill-orange border-0">
                    <i class="fa-solid fa-print me-2"></i> Print / Save PDF
                </button>
            </div>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="p-3 rounded-4 sticky-top" style="top: 112px; background: #1B164F; color: #ffffff;">
                    <div class="px-2 pb-2 mb-2" style="border-bottom: 1px solid rgba(255,255,255,0.14); font-size: 12px; font-weight: 700; letter-spacing: 0.08em; color: #4CAEE3; text-transform: uppercase;">
                        Compliance Policies
                    </div>
                    <ul class="list-unstyled mb-0">
                        @foreach ($policies as $itemSlug => $item)
                            <li class="mb-1">
                                <a href="{{ route('legal.show', $itemSlug) }}"
                                   class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none"
                                   style="font-size:13.5px; font-weight:600; {{ $itemSlug === $slug ? 'background: rgba(245,130,32,0.18); color: #F58220; border-left: 3px solid #F58220;' : 'color: rgba(255,255,255,0.88);' }}">
                                    <i class="fa-solid {{ $item['icon'] }}" style="width:16px;"></i>
                                    <span>{{ $item['short'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm bb-legal-prose" style="border: 1px solid rgba(45,38,119,0.09);">
                    {!! $html !!}
                </article>
            </div>
        </div>
    </div>
</section>

<style>
    .bb-legal-prose h1 { color: #1B164F; font-size: 28px; font-weight: 800; margin-bottom: 14px; }
    .bb-legal-prose h2 { color: #2D2677; font-size: 20px; font-weight: 700; margin-top: 28px; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid rgba(45,38,119,0.08); }
    .bb-legal-prose p, .bb-legal-prose li { color: #363C52; font-size: 15px; line-height: 1.72; }
    .bb-legal-prose table { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px; }
    .bb-legal-prose th { background: #F4F6FC; color: #1B164F; font-weight: 700; text-align: left; padding: 10px 12px; border: 1px solid rgba(45,38,119,0.12); }
    .bb-legal-prose td { padding: 10px 12px; border: 1px solid rgba(45,38,119,0.10); color: #363C52; vertical-align: top; }
    .bb-legal-prose code { background: #F4F6FC; color: #2D2677; padding: 2px 6px; border-radius: 6px; font-size: 13.5px; }
</style>
@endsection
