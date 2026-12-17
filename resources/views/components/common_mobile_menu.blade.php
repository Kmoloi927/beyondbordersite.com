<div class="tgmobile__menu">
    <nav class="tgmobile__menu-box">
        <div class="close-btn"><i class="fa-solid fa-xmark"></i></div>
        <div class="nav-logo">
            <a href="{{ route('home') }}"><img src="{{ asset('uploads/brand/logo-agency-color.png') }}?v={{ filemtime(public_path('uploads/brand/logo-agency-color.png')) }}"
                    alt="Beyond Borders Travel Agency" style="width: 195px; max-width: 100%; height: auto; object-fit: contain;"></a>
        </div>
        <div class="tgmobile__menu-outer">
            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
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
                    <li><a href="{{ $footer->twitter }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a></li>
                @endif
                @if ($footer->linkedin)
                    <li><a href="{{ $footer->linkedin }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a></li>
                @endif
                @if ($footer->youtube)
                    <li><a href="{{ $footer->youtube }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a></li>
                @endif
            </ul>
        </div>
    </nav>
</div>
<div class="tgmobile__menu-backdrop"></div>