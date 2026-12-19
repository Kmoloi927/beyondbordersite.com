@extends('admin.master_layout')
@section('title')
    <title>Home Page Card Images — Beyond Borders Admin</title>
@endsection

@section('body-header')
    <h3 class="crancy-header__title m-0">Home Page Card Images</h3>
    <p class="crancy-header__text">Dashboard &gt;&gt; Home Page Card Images</p>
@endsection

@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-20 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-1" style="color:#1B164F;">Manage Home Page Destination &amp; Travel Pillar Images</h4>
                    <p class="text-muted small mb-0">Upload JPG, PNG, or WEBP photography (max 5MB) to replace any of the 8 featured home page card headers instantly.</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> Preview Home Page
                </a>
            </div>

            <form method="POST" action="{{ route('admin.home-card-media.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    @foreach ($slots as $key => $slot)
                        <div class="col-lg-3 col-md-6">
                            <div class="border rounded-4 overflow-hidden h-100 d-flex flex-column bg-white">
                                <div style="height: 155px; overflow: hidden; background: #F4F6FC;">
                                    <img src="{{ asset($slot['current']) }}?v={{ file_exists(public_path($slot['current'])) ? filemtime(public_path($slot['current'])) : time() }}"
                                         alt="{{ $slot['label'] }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <span class="badge bg-light text-dark mb-1 align-self-start" style="font-size: 11px;">{{ $slot['group'] }}</span>
                                    <label class="form-label fw-bold mb-2" style="font-size: 13.5px;">{{ $slot['label'] }}</label>
                                    <input type="file" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm mt-auto">
                                    @error($key)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-cloud-upload-alt me-2"></i> Save Updated Images
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
