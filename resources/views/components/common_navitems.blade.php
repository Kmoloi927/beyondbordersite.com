<ul id="main-nav" class="navigation">
    <li class="menu-item-has-children">
        <a href="{{ url('/services') }}">Destinations</a>
        <ul class="sub-menu">
            <li><a href="{{ url('/services?search=Dubai') }}">Dubai</a></li>
            <li><a href="{{ url('/services?search=Zanzibar') }}">Zanzibar</a></li>
            <li><a href="{{ url('/services?search=South+Africa') }}">South Africa (SA)</a></li>
            <li><a href="{{ url('/services?search=Botswana') }}">Botswana Lodges</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ url('/services') }}">Services</a>
        <ul class="sub-menu">
            <li><a href="{{ url('/services?search=Hotels') }}">Hotels</a></li>
            <li><a href="{{ url('/services?search=Car+Rentals') }}">Car Rentals</a></li>
            <li><a href="{{ url('/services?search=Flights') }}">Flights</a></li>
            <li><a href="{{ url('/services?search=Medical+Travel') }}">Medical Travel</a></li>
            <li><a href="{{ url('/services?search=Education') }}">Education</a></li>
            <li><a href="{{ url('/services?search=Investment+Trips') }}">Investment Trips</a></li>
            <li><a href="{{ url('/services?search=Safari') }}">Safari &amp; Tours</a></li>
            <li><a href="{{ url('/products') }}">Safari Shop</a></li>
            <li><a href="{{ route('beyondborders.corporate') }}">Centralized Travel Portal for Companies</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('user.wallets.deposit') }}">Funds / Wallets</a>
        <ul class="sub-menu">
            <li><a href="{{ route('user.wallets.deposit') }}">Deposit Wallet</a></li>
            <li><a href="{{ route('user.wallets.rewards') }}">Rewards Wallet</a></li>
            <li><a href="{{ route('user.wallets.travel-card') }}">Travel Card Wallet</a></li>
        </ul>
    </li>

    <li class="menu-item-has-children">
        <a href="{{ route('user.refer-earn') }}">Rewards &amp; Referrals</a>
        <ul class="sub-menu">
            <li><a href="{{ route('user.refer-earn') }}">How to Earn</a></li>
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
