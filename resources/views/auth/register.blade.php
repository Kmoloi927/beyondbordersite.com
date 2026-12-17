@extends('layout_inner_page')

@section('title')
    <title>{{ __('translate.Sign Up') }}</title>
@endsection

@section('front-content')
    @include('breadcrumb')

    <!-- login-area-start -->
    <div class="tg-login-area pt-130 pb-130">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-10">
                    <div class="tg-login-wrapper">
                        <div class="tg-login-top text-center mb-30">
                            <div class="mb-3">
                                <img src="{{ asset('uploads/brand/logo-agency-color.png') }}?v={{ filemtime(public_path('uploads/brand/logo-agency-color.png')) }}" alt="Beyond Borders Travel Agency" style="width: 215px; max-width: 100%; height: auto; object-fit: contain;">
                            </div>
                            <h2>{{ __('translate.Register Now!') }}</h2>
                            <p>Create your Permanent Beyond Borders Digital Profile for travel bookings, wallets &amp; rewards.</p>
                        </div>
                        <div class="tg-login-form">
                            <div class="tg-tour-about-review-form">
                                <form method="POST" action="{{ route('user.store-register') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12 mb-25">
                                            <label class="form-label fw-semibold d-block mb-2" style="color:#2D2677;">Account Type *</label>
                                            <select name="account_type" class="form-select w-100 bb-register-select" required style="width:100%;max-width:100%;height:52px;padding:0 16px;border-radius:10px;border:1px solid rgba(45,38,119,0.22);font-size:15px;color:#1B164F;background-color:#ffffff;">
                                                <option value="member" {{ old('account_type', 'member') === 'member' ? 'selected' : '' }}>Member / Traveller — Wallets &amp; Rewards</option>
                                                <option value="merchant" {{ old('account_type') === 'merchant' ? 'selected' : '' }}>Merchant / Travel Partner — List &amp; Settle</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 mb-25">
                                            <input class="input" name="referral_code" type="text"
                                                placeholder="Referral Code (Optional)" value="{{ old('referral_code', request('ref', session('bb_referral_code', ''))) }}">
                                        </div>
                                        <div class="col-lg-12 mb-25">
                                            <input class="input" name="name" type="text"
                                                placeholder="{{ __('translate.Name') }}" value="{{ old('name') }}">
                                        </div>
                                        <div class="col-lg-12 mb-25">
                                            <input class="input" type="email" placeholder="{{ __('translate.Email') }} *"
                                                name="email" value="{{ old('email') }}">
                                        </div>
                                        <div class="col-lg-12 mb-25">
                                            <input class="input" type="password"
                                                placeholder="{{ __('translate.Password') }} *" name="password">
                                        </div>
                                        <div class="col-lg-12 mb-25">
                                            <input class="input" type="password"
                                                placeholder="{{ __('translate.Confirm Password') }} *"
                                                name="password_confirmation">
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="review-checkbox d-flex align-items-center mb-25">
                                                    <input class="tg-checkbox" type="checkbox" id="australia">
                                                    <label for="australia"
                                                        class="tg-label">{{ __('translate.Remember me') }}</label>
                                                </div>
                                                <div class="tg-login-navigate mb-25">
                                                    <a href="{{ route('user.login') }}">{{ __('translate.Login') }}</a>
                                                </div>
                                            </div>

                                            @if ($general_setting->recaptcha_status == 1)
                                                <div class="td_mb_10">
                                                    <div class="g-recaptcha"
                                                        data-sitekey="{{ $general_setting->recaptcha_site_key }}"></div>
                                                </div>
                                            @endif

                                            <button type="submit"
                                                class="tg-btn w-100">{{ __('translate.Sign Up') }}</button>

                                            @if ($general_setting->is_gmail == 1 || $general_setting->is_facebook == 1)
                                                <div class="d-flex gap-3 justify-content-center align-items-center mt-4">
                                                    <div class="edc-line-sperator"></div>
                                                    <p class="td_fs_20 mb-0 td_medium td_heading_color">
                                                        {{ __('translate.or sign up with') }}</p>
                                                    <div class="edc-line-sperator"></div>
                                                </div>

                                                <div class="mt-20 gap-4 d-flex justify-content-center">

                                                    @if ($general_setting->is_gmail == 1)
                                                        <a href="{{ route('user.login-google') }}" class="td_center">
                                                            <i class="fa-brands fa-google"></i>
                                                        </a>
                                                    @endif

                                                    @if ($general_setting->is_facebook == 1)
                                                        <a href="{{ route('user.login-facebook') }}" class="td_center">
                                                            <i class="fa-brands fa-facebook-f"></i>
                                                        </a>
                                                    @endif

                                                </div>
                                            @endif

                                            <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(45, 38, 119, 0.10);">
                                                <p class="mb-2" style="font-size: 13.5px; color: #5A6075;">Already registered or scanning a Member QR?</p>
                                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                                    <a href="{{ route('user.login') }}" class="bb-pill-btn bb-pill-blue" style="padding: 10px 20px; font-size: 13px;">
                                                        <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In
                                                    </a>
                                                    <a href="{{ route('beyondborders.join') }}" class="bb-pill-btn bb-pill-orange" style="padding: 10px 20px; font-size: 13px;">
                                                        <i class="fa-solid fa-qrcode me-2"></i> Join with QR Code
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- login-area-end -->
@endsection

@push('js_section')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
