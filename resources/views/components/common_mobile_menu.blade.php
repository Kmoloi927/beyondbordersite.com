<div class="tgmobile__menu">
    <nav class="tgmobile__menu-box">
        <div class="close-btn" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></div>
        <div class="nav-logo">
            <a href="{{ route('home') }}"><img src="{{ asset('uploads/brand/logo-agency-color.png') }}?v={{ filemtime(public_path('uploads/brand/logo-agency-color.png')) }}"
                    alt="Beyond Borders Travel Agency" style="width: 195px; max-width: 100%; height: auto; object-fit: contain;"></a>
        </div>

        <div class="bb-mobile-drawer-cta px-4 pb-3 pt-1 d-flex gap-2">
            @guest('web')
                <a href="{{ route('user.login') }}" class="btn btn-sm flex-fill text-white fw-semibold" style="background:#F58220;border-radius:999px;padding:9px 12px;font-size:13px;">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                </a>
                <a href="{{ route('beyondborders.join') }}" class="btn btn-sm flex-fill text-white fw-semibold" style="background:#2D2677;border-radius:999px;padding:9px 12px;font-size:13px;">
                    <i class="fa-solid fa-qrcode me-1"></i> Join QR
                </a>
            @else
                <a href="{{ Auth::guard('web')->user()->is_seller == 1 ? route('agency.dashboard') : route('user.dashboard') }}" class="btn btn-sm flex-fill text-white fw-semibold" style="background:#F58220;border-radius:999px;padding:9px 12px;font-size:13px;">
                    <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
                </a>
                <a href="{{ route('user.refer-earn') }}" class="btn btn-sm flex-fill text-white fw-semibold" style="background:#2D2677;border-radius:999px;padding:9px 12px;font-size:13px;">
                    <i class="fa-solid fa-qrcode me-1"></i> My QR
                </a>
            @endguest
        </div>

        <div class="tgmobile__menu-outer bb-mobile-nav-ready">
            @include('components.common_navitems')
        </div>

        <div class="bb-mobile-drawer-contacts px-4 py-3 mt-2" style="border-top: 1px solid rgba(45,38,119,0.12); background: #f8f9fd;">
            @php $bbMobilePhone = !empty($footer->phone) ? $footer->phone : '+267 744 12898'; @endphp
            <div class="text-uppercase fw-bold mb-2" style="font-size:11px;letter-spacing:.08em;color:#4CAEE3;">Contact Beyond Borders</div>
            <div class="d-flex flex-column gap-2" style="font-size:13.5px;color:#1B164F;">
                <a href="tel:{{ preg_replace('/\s+/', '', $bbMobilePhone) }}" class="d-flex align-items-center gap-2 text-decoration-none" style="color:#1B164F !important;font-weight:600;">
                    <i class="fa-solid fa-phone" style="color:#F58220;width:16px;"></i>
                    <span style="color:#1B164F !important;">{{ $bbMobilePhone }}</span>
                </a>
                <a href="mailto:sales@beyondbordersite.com" class="d-flex align-items-center gap-2 text-decoration-none" style="color:#1B164F !important;font-weight:600;">
                    <i class="fa-solid fa-envelope" style="color:#D62884;width:16px;"></i>
                    <span style="color:#1B164F !important;">sales@beyondbordersite.com</span>
                </a>
                <div class="d-flex align-items-start gap-2" style="color:#5A6075;font-size:12.5px;line-height:1.45;">
                    <i class="fa-solid fa-location-dot mt-1" style="color:#2D2677;width:16px;"></i>
                    <span>{{ !empty($footer->address) ? $footer->address : 'iTowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone' }}</span>
                </div>
            </div>
        </div>

        <div class="social-links">
            <ul class="list-wrap">
                @if ($footer->facebook)
                    <li><a href="{{ $footer->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders Facebook"><i class="fab fa-facebook-f"></i></a></li>
                @endif
                @if ($footer->instagram)
                    <li><a href="{{ $footer->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders Instagram"><i class="fab fa-instagram"></i></a></li>
                @endif
                @if ($footer->twitter)
                    <li><a href="{{ $footer->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders Twitter"><i class="fab fa-twitter"></i></a></li>
                @endif
                @if ($footer->linkedin)
                    <li><a href="{{ $footer->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                @endif
                @if ($footer->youtube)
                    <li><a href="{{ $footer->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders YouTube"><i class="fab fa-youtube"></i></a></li>
                @endif
            </ul>
        </div>
    </nav>
</div>
<div class="tgmobile__menu-backdrop"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var outer = document.querySelector('.tgmobile__menu .tgmobile__menu-outer');
    if (!outer) return;
    // Deduplicate if main.js also cloned anything
    var uls = outer.querySelectorAll(':scope > ul');
    for (var i = 1; i < uls.length; i++) {
        uls[i].remove();
    }
    outer.querySelectorAll('li.menu-item-has-children').forEach(function (li) {
        if (!li.querySelector(':scope > .dropdown-btn')) {
            var btn = document.createElement('div');
            btn.className = 'dropdown-btn';
            btn.setAttribute('role', 'button');
            btn.setAttribute('aria-label', 'Toggle submenu');
            btn.innerHTML = '<span class="plus-line"></span>';
            li.appendChild(btn);
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                btn.classList.toggle('open');
                var sub = li.querySelector(':scope > ul.sub-menu');
                if (sub) {
                    sub.style.display = (sub.style.display === 'block') ? 'none' : 'block';
                }
            });
        }
    });
});
</script>
