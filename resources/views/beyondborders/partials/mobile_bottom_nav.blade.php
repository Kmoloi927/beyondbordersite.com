{{-- Mobile-First Beyond Borders PWA Bottom Navigation Bar (< 992px) --}}
@php $isMerchant = Auth::guard('web')->check() && Auth::guard('web')->user()->is_seller == 1; @endphp
<nav class="bb-bottom-nav" aria-label="Mobile navigation">
    @if($isMerchant)
        <a href="{{ route('agency.dashboard') }}" class="bb-bottom-item {{ Route::is('agency.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="{{ route('agency.invoices') }}" class="bb-bottom-item {{ Route::is('agency.invoices') ? 'active' : '' }}"><i class="fas fa-file-upload"></i><span>Invoices</span></a>
        <a href="{{ route('agency.access-system') }}" class="bb-bottom-item"><span class="bb-bottom-qr"><i class="fas fa-qrcode"></i></span><span>Check-In</span></a>
        <a href="{{ route('agency.settlements') }}" class="bb-bottom-item {{ Route::is('agency.settlements') ? 'active' : '' }}"><i class="fas fa-handshake"></i><span>Settle</span></a>
        <a href="{{ route('agency.payouts') }}" class="bb-bottom-item {{ Route::is('agency.payouts') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i><span>Payouts</span></a>
    @else
        <a href="{{ route('user.dashboard') }}" class="bb-bottom-item {{ Route::is('user.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="{{ url('/services') }}" class="bb-bottom-item"><i class="fas fa-compass"></i><span>Book</span></a>
        <a href="{{ route('user.refer-earn') }}" class="bb-bottom-item"><span class="bb-bottom-qr"><i class="fas fa-qrcode"></i></span><span>QR</span></a>
        <a href="{{ route('user.wallets.deposit') }}" class="bb-bottom-item {{ Route::is('user.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i><span>Wallets</span></a>
        <a href="{{ route('user.ekyc') }}" class="bb-bottom-item {{ Route::is('user.ekyc') || Route::is('user.edit-profile') ? 'active' : '' }}"><i class="fas fa-user"></i><span>Profile</span></a>
    @endif
</nav>
