<ul id="main-nav" class="navigation">
    <li class="menu-item-has-children">
        <a href="{{ route('beyondborders.destinations') }}">Destinations</a>
        <ul class="sub-menu">
            <li><a href="{{ route('beyondborders.destinations.show', 'dubai') }}">Dubai</a></li>
            <li><a href="{{ route('beyondborders.destinations.show', 'zanzibar') }}">Zanzibar</a></li>
            <li><a href="{{ route('beyondborders.destinations.show', 'south-africa') }}">South Africa (SA)</a></li>
            <li><a href="{{ route('beyondborders.destinations.show', 'botswana-lodges') }}">Botswana Lodges</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('beyondborders.services') }}">Services</a>
        <ul class="sub-menu">
            <li><a href="{{ route('beyondborders.services.show', 'hotels') }}">Hotels</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'car-rentals') }}">Car Rentals</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'flights') }}">Flights</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'medical-travel') }}">Medical Travel</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'education') }}">Education</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'investment-trips') }}">Investment Trips</a></li>
            <li><a href="{{ route('beyondborders.services.show', 'safari-tours') }}">Safari &amp; Tours</a></li>
            <li><a href="{{ route('product.shop') }}">Safari Shop</a></li>
            <li><a href="{{ route('beyondborders.corporate') }}">Centralized Travel Portal for Companies</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('beyondborders.wallets') }}">Funds / Wallets</a>
        <ul class="sub-menu">
            <li><a href="{{ route('beyondborders.wallets') }}">Wallets Overview</a></li>
            <li><a href="{{ route('user.wallets.deposit') }}">Deposit Wallet</a></li>
            <li><a href="{{ route('user.wallets.rewards') }}">Rewards Wallet</a></li>
            <li><a href="{{ route('user.wallets.travel-card') }}">Travel Card Wallet</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('beyondborders.rewards') }}">Rewards &amp; Referrals</a>
        <ul class="sub-menu">
            <li><a href="{{ route('beyondborders.rewards') }}">How to Earn</a></li>
            <li><a href="{{ route('user.wallets.rewards') }}">Settle Reward</a></li>
            <li><a href="{{ route('user.refer-earn') }}">Settle Referral</a></li>
            <li><a href="{{ route('beyondborders.join') }}">Join with QR Code</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('beyondborders.join') }}">Member Profile</a>
        <ul class="sub-menu">
            @guest('web')
                <li><a href="{{ route('user.login') }}">Login</a></li>
                <li><a href="{{ route('user.register') }}">Register</a></li>
                <li><a href="{{ route('beyondborders.join') }}">Join with QR Code</a></li>
            @else
                <li><a href="{{ route('user.dashboard') }}">Member Dashboard</a></li>
                @if(Auth::guard('web')->user()->is_seller == 1)
                    <li><a href="{{ route('agency.dashboard') }}">Merchant Dashboard</a></li>
                @endif
                <li><a href="{{ route('user.refer-earn') }}">My QR Code</a></li>
            @endguest
        </ul>
    </li>
</ul>
