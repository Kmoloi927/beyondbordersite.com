    <!-- offCanvas-menu -->
    <div class="offCanvas__info">
        <div class="offCanvas__close-icon menu-close">
            <button><i class="fa-sharp fa-regular fa-xmark"></i></button>
        </div>
        <div class="offCanvas__logo mb-30">
            <a href="{{ route('home') }}"><img src="{{ asset('uploads/brand/logo-agency-color.png') }}?v={{ filemtime(public_path('uploads/brand/logo-agency-color.png')) }}"
                    alt="Beyond Borders Travel Agency" style="width: 215px; max-width: 100%; height: auto; object-fit: contain;"></a>
        </div>
        <div class="offCanvas__side-info mb-30">
            <div class="contact-list mb-30">
                <h4>{{ __('translate.Office Address') }}</h4>
                <p>{{ $footer->address }}</p>
            </div>
            <div class="contact-list mb-30">
                <h4>{{ __('translate.Phone Number') }}</h4>
                @php $bbPhone = !empty($footer->phone) ? $footer->phone : '+267 744 12898'; @endphp
                <p><a href="tel:{{ preg_replace('/\s+/', '', $bbPhone) }}" style="color:#1B164F !important;font-weight:600;text-decoration:none;">{{ $bbPhone }}</a></p>
            </div>
            <div class="contact-list mb-30">
                <h4>{{ __('translate.Email Address') }}</h4>
                <p><a href="mailto:sales@beyondbordersite.com" style="color:#1B164F !important;font-weight:600;text-decoration:none;">sales@beyondbordersite.com</a></p>
            </div>
        </div>
        <div class="offCanvas__social-icon mt-30">
            @if ($footer->facebook)
                <a href="{{ $footer->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders Facebook"><i class="fab fa-facebook-f"></i></a>
            @endif
            @if ($footer->instagram)
                <a href="{{ $footer->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Beyond Borders Instagram"><i class="fab fa-instagram"></i></a>
            @endif
            @if ($footer->twitter)
                <a href="{{ $footer->twitter }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
            @endif
            @if ($footer->linkedin)
                <a href="{{ $footer->linkedin }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
            @endif
            @if ($footer->youtube)
                <a href="{{ $footer->youtube }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
            @endif
        </div>
    </div>
    <div class="offCanvas__overly"></div>
    <!-- offCanvas-menu-end -->
