{{-- Mobile-First Beyond Borders PWA Dashboard Shell (< 1200px): Drawer Backdrop + Role-Aware Bottom Nav + App Bar Controls --}}
@php
    $isAdminPortal = request()->is('admin') || request()->is('admin/*');
    $isMerchant = !$isAdminPortal && Auth::guard('web')->check() && Auth::guard('web')->user()->is_seller == 1;
@endphp

<div class="bb-mobile-backdrop" id="bbMobileBackdrop" aria-hidden="true"></div>

<nav class="bb-bottom-nav" aria-label="Mobile navigation">
    @if ($isAdminPortal)
        <a href="{{ route('admin.dashboard') }}" class="bb-bottom-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Home</span>
        </a>
        <a href="{{ route('admin.user-list') }}" class="bb-bottom-item {{ Route::is('admin.user-list') ? 'active' : '' }}">
            <i class="fas fa-users"></i><span>Users</span>
        </a>
        <button type="button" class="bb-bottom-item border-0 bg-transparent bb-drawer-toggle-btn" aria-label="Open Navigation Menu">
            <span class="bb-bottom-qr"><i class="fas fa-bars"></i></span><span>Menu</span>
        </button>
        <a href="{{ route('admin.withdraw-list.index') }}" class="bb-bottom-item {{ Route::is('admin.withdraw-list.*') ? 'active' : '' }}">
            <i class="fas fa-wallet"></i><span>Payouts</span>
        </a>
        <a href="{{ route('admin.general-setting') }}" class="bb-bottom-item {{ Route::is('admin.general-setting') ? 'active' : '' }}">
            <i class="fas fa-cog"></i><span>Settings</span>
        </a>
    @elseif ($isMerchant)
        <a href="{{ route('agency.dashboard') }}" class="bb-bottom-item {{ Route::is('agency.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Home</span>
        </a>
        <a href="{{ route('agency.invoices') }}" class="bb-bottom-item {{ Route::is('agency.invoices') ? 'active' : '' }}">
            <i class="fas fa-file-upload"></i><span>Invoices</span>
        </a>
        <a href="{{ route('agency.access-system') }}" class="bb-bottom-item">
            <span class="bb-bottom-qr"><i class="fas fa-qrcode"></i></span><span>Check-In</span>
        </a>
        <a href="{{ route('agency.payouts') }}" class="bb-bottom-item {{ Route::is('agency.payouts') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i><span>Payouts</span>
        </a>
        <button type="button" class="bb-bottom-item border-0 bg-transparent bb-drawer-toggle-btn" aria-label="Open Navigation Menu">
            <i class="fas fa-bars"></i><span>Menu</span>
        </button>
    @else
        <a href="{{ route('user.dashboard') }}" class="bb-bottom-item {{ Route::is('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Home</span>
        </a>
        <a href="{{ url('/services') }}" class="bb-bottom-item">
            <i class="fas fa-compass"></i><span>Book</span>
        </a>
        <a href="{{ route('user.refer-earn') }}" class="bb-bottom-item">
            <span class="bb-bottom-qr"><i class="fas fa-qrcode"></i></span><span>QR</span>
        </a>
        <a href="{{ route('user.wallets.deposit') }}" class="bb-bottom-item {{ Route::is('user.wallets.*') ? 'active' : '' }}">
            <i class="fas fa-wallet"></i><span>Wallets</span>
        </a>
        <button type="button" class="bb-bottom-item border-0 bg-transparent bb-drawer-toggle-btn" aria-label="Open Navigation Menu">
            <i class="fas fa-bars"></i><span>Menu</span>
        </button>
    @endif
</nav>

<script>
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        var body = document.body;
        var backdrop = document.getElementById('bbMobileBackdrop');
        var headerMiddle = document.querySelector('.crancy-header__middle');
        var sidebarLogo = document.querySelector('.crancy-smenu .logo');
        var headerOptions = document.querySelector('.crancy-header__options');

        function setDrawer(open) {
            body.classList.toggle('bb-mobile-drawer-open', open);
            if (!open) {
                body.classList.remove('bb-mobile-more-open');
            }
        }

        // 1. Inject Mobile Hamburger Trigger on the Left of Top App Bar (< 1200px)
        if (headerMiddle && !headerMiddle.querySelector('.bb-mobile-menu-trigger')) {
            var menuBtn = document.createElement('button');
            menuBtn.type = 'button';
            menuBtn.className = 'bb-mobile-menu-trigger';
            menuBtn.setAttribute('aria-label', 'Open Settings Menu');
            menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            menuBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                setDrawer(!body.classList.contains('bb-mobile-drawer-open'));
            });
            headerMiddle.insertBefore(menuBtn, headerMiddle.firstChild);
        }

        // 2. Inject Close (X) Button Inside Slide-Over Settings Drawer Header (< 1200px)
        if (sidebarLogo && !sidebarLogo.querySelector('.bb-drawer-close-btn')) {
            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'bb-drawer-close-btn';
            closeBtn.setAttribute('aria-label', 'Close Settings Menu');
            closeBtn.innerHTML = '<i class="fas fa-times"></i>';
            closeBtn.addEventListener('click', function () {
                setDrawer(false);
            });
            sidebarLogo.appendChild(closeBtn);
        }

        // 3. Inject Compact Overflow ("More") Button to Hide Secondary App-Bar Icons on Mobile
        if (headerOptions && headerOptions.parentElement && !headerOptions.parentElement.querySelector('.bb-mobile-more-trigger')) {
            var moreBtn = document.createElement('button');
            moreBtn.type = 'button';
            moreBtn.className = 'bb-mobile-more-trigger';
            moreBtn.setAttribute('aria-label', 'More Actions');
            moreBtn.innerHTML = '<i class="fas fa-ellipsis-v"></i>';
            moreBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                body.classList.toggle('bb-mobile-more-open');
            });
            headerOptions.parentElement.insertBefore(moreBtn, headerOptions);
        }

        // Wire Bottom Nav "Menu" buttons
        document.querySelectorAll('.bb-drawer-toggle-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setDrawer(!body.classList.contains('bb-mobile-drawer-open'));
            });
        });

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                setDrawer(false);
            });
        }

        document.addEventListener('click', function (e) {
            if (body.classList.contains('bb-mobile-more-open') && headerOptions && !headerOptions.contains(e.target)) {
                body.classList.remove('bb-mobile-more-open');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setDrawer(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1200) {
                setDrawer(false);
            }
        });
    });
})();
</script>
