@extends('user.master_layout')
@section('title')
    <title>{{ __('translate.Dashboard') }}</title>
@endsection

@section('body-header')
    <h3 class="crancy-header__title m-0">{{ __('translate.Dashboard') }}</h3>
    <p class="crancy-header__text">{{ __('translate.Dashboard') }} >> {{ __('translate.Dashboard') }}</p>
@endsection

@section('body-content')
    <!-- crancy Dashboard -->
    <section class="crancy-adashboard crancy-show">
        <div class="container container__bscreen">

            @php
                $bbMember = Auth::guard('web')->user();
                $bbWallet = \Illuminate\Support\Facades\Schema::hasTable('olympus_mirror_wallets')
                    ? \Illuminate\Support\Facades\DB::table('olympus_mirror_wallets')->where('user_id', $bbMember->id)->first()
                    : null;
                $bbBalance = number_format((($bbWallet->balance_minor ?? 0) / 100), 2);
                $bbCurrency = $bbWallet->currency ?? 'BWP';
            @endphp

            {{-- Beyond Borders Production 3-Wallet Hero Overview --}}
            <div class="row g-3 mg-top-30">
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('user.wallets.deposit') }}" class="text-decoration-none">
                        <div class="bb-wallet-card bb-wallet-deposit">
                            <div class="bb-wallet-label"><span>Deposit Wallet</span><i class="fas fa-wallet"></i></div>
                            <div class="bb-wallet-amount">{{ $bbCurrency }} {{ $bbBalance }}</div>
                            <div class="bb-wallet-meta">Primary Travel Funds Wallet · Tap to manage</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('user.wallets.rewards') }}" class="text-decoration-none">
                        <div class="bb-wallet-card bb-wallet-rewards">
                            <div class="bb-wallet-label"><span>Rewards Wallet</span><i class="fas fa-gift"></i></div>
                            <div class="bb-wallet-amount">0 pts</div>
                            <div class="bb-wallet-meta">Redeemable for discounts, vouchers &amp; travel</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-12">
                    <a href="{{ route('user.wallets.travel-card') }}" class="text-decoration-none">
                        <div class="bb-wallet-card bb-wallet-travel">
                            <div class="bb-wallet-label"><span>Travel Card Wallet</span><i class="fas fa-credit-card"></i></div>
                            <div class="bb-wallet-amount">{{ $bbCurrency }} 0.00</div>
                            <div class="bb-wallet-meta">Mobile Money Ready (Orange · Smega · MyZaka)</div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Beyond Borders Quick Actions Strip --}}
            <div class="row g-3 mt-2">
                @foreach([
                    ['fa-qrcode', 'My QR Pass', route('user.refer-earn')],
                    ['fa-plane-departure', 'Book Travel', url('/services')],
                    ['fa-mobile-alt', 'Mobile Money', route('user.wallets.travel-card')],
                    ['fa-file-invoice', 'Invoices', route('user.invoices')],
                    ['fa-building', 'Corporate Portal', route('beyondborders.corporate')],
                    ['fa-headset', 'Support', route('user.support-ticket.index')],
                ] as [$icon, $label, $href])
                <div class="col-4 col-md-2">
                    <a href="{{ $href }}" class="bb-quick-btn">
                        <span class="bb-quick-icon"><i class="fas {{ $icon }}"></i></span>
                        <span>{{ $label }}</span>
                    </a>
                </div>
                @endforeach
            </div>

            <div class="row row__bscreen">

                <div class="col-xxl-3 col-md-6 col-12 mg-top-30">
                    <div class="crancy-ecom-card crancy-ecom-card__v2">
                        <div class="flex-main">
                            <span>
                                @include('svg.total_earning')
                            </span>
                            <div class="flex-1">
                                <div class="crancy-ecom-card__heading">
                                    <div class="crancy-ecom-card__icon">
                                        <h4 class="crancy-ecom-card__title">{{ __('translate.Total Booking') }} </h4>
                                    </div>

                                </div>
                                <div class="crancy-ecom-card__content">
                                    <div class="crancy-ecom-card__camount">
                                        <div class="crancy-ecom-card__camount__inside">
                                            <h3 class="crancy-ecom-card__amount">{{ $total_booking }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 col-12 mg-top-30">
                    <div class="crancy-ecom-card crancy-ecom-card__v2">
                        <div class="flex-main">
                            <span>
                                @include('svg.available_balance')
                            </span>
                            <div class="flex-1">
                                <div class="crancy-ecom-card__heading">
                                    <div class="crancy-ecom-card__icon">
                                        <h4 class="crancy-ecom-card__title">{{ __('translate.Transaction') }} </h4>
                                    </div>

                                </div>
                                <div class="crancy-ecom-card__content">
                                    <div class="crancy-ecom-card__camount">
                                        <div class="crancy-ecom-card__camount__inside">
                                            <h3 class="crancy-ecom-card__amount">{{ currency($total_transaction) }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 col-12 mg-top-30">
                    <div class="crancy-ecom-card crancy-ecom-card__v2">
                        <div class="flex-main">
                            <span>
                                @include('svg.net_earning')
                            </span>
                            <div class="flex-1">
                                <div class="crancy-ecom-card__heading">
                                    <div class="crancy-ecom-card__icon">
                                        <h4 class="crancy-ecom-card__title">{{ __('translate.Support Ticket') }} </h4>
                                    </div>

                                </div>
                                <div class="crancy-ecom-card__content">
                                    <div class="crancy-ecom-card__camount">
                                        <div class="crancy-ecom-card__camount__inside">
                                            <h3 class="crancy-ecom-card__amount">{{ $support_tickets }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xxl-3 col-md-6 col-12 mg-top-30">
                    <div class="crancy-ecom-card crancy-ecom-card__v2">
                        <div class="flex-main">
                            <span>
                                @include('svg.wishlist_icon')
                            </span>
                            <div class="flex-1">
                                <div class="crancy-ecom-card__heading">
                                    <div class="crancy-ecom-card__icon">
                                        <h4 class="crancy-ecom-card__title">{{ __('translate.Wishlist') }} </h4>
                                    </div>

                                </div>
                                <div class="crancy-ecom-card__content">
                                    <div class="crancy-ecom-card__camount">
                                        <div class="crancy-ecom-card__camount__inside">
                                            <h3 class="crancy-ecom-card__amount">{{ $wishlists }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <div class="row">
                <div class="col-12">
                    <div class="crancy-body">
                        <div class="crancy-dsinner">

                            <div class="crancy-table crancy-table--v3 mg-top-30">

                                <div class="crancy-customer-filter">
                                    <div
                                        class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                                        <div
                                            class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                                            <h4 class="crancy-product-card__title">{{ __('translate.Latest Bookings') }}
                                            </h4>

                                        </div>
                                    </div>
                                </div>


                                <div id="crancy-table__main_wrapper" class=" dt-bootstrap5 no-footer">
                                    <table class="crancy-table__main crancy-table__main-v3  no-footer" id="dataTable">
                                        <thead class="crancy-table__head">
                                            <tr>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Booking Code') }}</th>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Service Title') }}</th>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Total Amount') }}</th>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Location') }}</th>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Status') }}</th>
                                                <th class="crancy-table__column-2 crancy-table__h2 sorting">
                                                    {{ __('translate.Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="crancy-table__body">
                                            @foreach ($bookings as $booking)
                                                <tr class="odd">
                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        #{{ $booking->booking_code ?? 'N/A' }}</td>

                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        {{ Str::limit($booking->service->title, 50) }}
                                                    </td>

                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        {{ currency($booking->total) }}
                                                    </td>

                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        {{ $booking?->service?->location ?? 'N/A' }}
                                                    </td>

                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        <span
                                                            class="crancy-badge crancy-table__status--paid">{{ $booking->booking_status }}</span>
                                                    </td>
                                                    <td class="crancy-table__column-2 crancy-table__data-2">
                                                        <a href="{{ route('user.bookings.details', ['id' => $booking->id]) }}"
                                                            class="crancy-action__btn crancy-action__edit crancy-btn"><i
                                                                class="fas fa-eye"></i>
                                                            {{ __('translate.Details') }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End crancy Dashboard -->
@endsection
