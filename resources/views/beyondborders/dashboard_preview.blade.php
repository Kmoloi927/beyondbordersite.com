<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Beyond Borders — Modern PWA Dashboard Sample</title>
    <link rel="shortcut icon" href="{{ asset('uploads/brand/favicon.png') }}" type="image/png">
    @include('partials.pwa_head')
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/fontawesome-all.min.css') }}">
    <style>
        :root {
            --bb-indigo: #2D2677;
            --bb-indigo-deep: #1B164F;
            --bb-sky: #4CAEE3;
            --bb-magenta: #D62884;
            --bb-amber: #F58220;
            --bb-bg: #FFFFFF;
            --bb-card: #FFFFFF;
            --bb-border: rgba(45, 38, 119, 0.10);
            --bb-text: #16182B;
            --bb-muted: #667085;
            --bb-sidebar-w: 270px;
            --bb-appbar-h: 120px;
        }
        body {
            background: var(--bb-bg);
            color: var(--bb-text);
            font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding-bottom: 0;
        }
        /* Solid Blue Top App Bar with White Reverse Logo */
        .bb-appbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: var(--bb-appbar-h);
            background: #2D2677;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }
        .bb-appbar-brand {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .bb-appbar-brand img {
            height: 112px;
            width: auto;
            object-fit: contain;
        }
        .bb-search-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            width: 300px;
            transition: all 0.2s;
            color: #ffffff;
        }
        .bb-search-pill i { color: rgba(255, 255, 255, 0.8) !important; }
        .bb-search-pill:focus-within {
            background: rgba(255, 255, 255, 0.22);
            border-color: #4CAEE3;
        }
        .bb-search-pill input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 13px;
            width: 100%;
            color: #ffffff;
        }
        .bb-search-pill input::placeholder { color: rgba(255, 255, 255, 0.72); }
        .bb-appbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .bb-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
        }
        .bb-icon-btn:hover { background: rgba(255, 255, 255, 0.22); color: #ffffff; }
        .bb-icon-btn .dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--bb-magenta);
        }
        .bb-ekyc-pill {
            background: rgba(16, 185, 129, 0.22);
            color: #A7F3D0;
            border: 1px solid rgba(167, 243, 208, 0.35);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .bb-avatar-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px 4px 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
        }
        .bb-avatar-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--bb-sky), var(--bb-magenta));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        /* Shell: Solid Dark Blue Sidebar + Crisp White Main Body */
        .bb-shell {
            display: flex;
            min-height: calc(100vh - var(--bb-appbar-h));
            background: #FFFFFF;
        }
        .bb-sidebar {
            width: var(--bb-sidebar-w);
            background: #1B164F;
            color: #ffffff;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            padding: 20px 14px;
            flex-shrink: 0;
            align-self: stretch;
            min-height: calc(100vh - var(--bb-appbar-h));
        }
        .bb-nav-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.55);
            padding: 14px 12px 6px;
        }
        .bb-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.18s;
        }
        .bb-nav-link i {
            width: 18px;
            text-align: center;
            color: rgba(255, 255, 255, 0.85);
        }
        .bb-nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .bb-nav-link:hover i {
            color: #4CAEE3;
        }
        .bb-nav-link.active {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 700;
            border-left: 3px solid #4CAEE3;
        }
        .bb-nav-link.active i {
            color: #4CAEE3;
        }

        /* Main Content */
        .bb-main {
            flex: 1;
            padding: 24px;
            max-width: 1320px;
            margin: 0 auto;
            width: 100%;
        }

        /* Wallet Cards */
        .bb-wallet-card {
            border-radius: 20px;
            padding: 22px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(45, 38, 119, 0.12);
            height: 100%;
        }
        .bb-wallet-deposit {
            background: linear-gradient(135deg, #2D2677 0%, #3E54AC 55%, #4CAEE3 100%);
        }
        .bb-wallet-rewards {
            background: linear-gradient(135deg, #7A1C7C 0%, #D62884 60%, #F58220 100%);
        }
        .bb-wallet-travel {
            background: linear-gradient(135deg, #16182B 0%, #2D2677 100%);
        }
        .bb-wallet-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            opacity: 0.85;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .bb-wallet-amount {
            font-size: 28px;
            font-weight: 800;
            margin: 10px 0 6px;
            letter-spacing: -0.02em;
        }
        .bb-wallet-meta {
            font-size: 12px;
            opacity: 0.85;
        }

        /* Quick Action Tiles */
        .bb-quick-btn {
            background: #fff;
            border: 1px solid var(--bb-border);
            border-radius: 16px;
            padding: 14px 10px;
            text-align: center;
            text-decoration: none;
            color: var(--bb-text);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .bb-quick-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45, 38, 119, 0.08);
            color: var(--bb-indigo);
        }
        .bb-quick-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            background: rgba(45, 38, 119, 0.08);
            color: var(--bb-indigo);
        }

        /* Surface Cards */
        .bb-panel {
            background: #fff;
            border: 1px solid var(--bb-border);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(16, 24, 40, 0.03);
        }

        /* Mobile Bottom PWA Tab Bar */
        .bb-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--bb-border);
            padding: 8px 8px calc(8px + env(safe-area-inset-bottom));
            justify-content: space-around;
        }
        .bb-bottom-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            text-decoration: none;
            color: var(--bb-muted);
            font-size: 11px;
            font-weight: 600;
        }
        .bb-bottom-item.active {
            color: var(--bb-indigo);
        }
        .bb-bottom-qr {
            width: 46px;
            height: 46px;
            margin-top: -22px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--bb-indigo), var(--bb-magenta));
            color: #fff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(45, 38, 119, 0.35);
            font-size: 18px;
        }

        @media (max-width: 991px) {
            .bb-sidebar, .bb-search-pill, .bb-ekyc-pill { display: none; }
            .bb-bottom-nav { display: flex; }
            .bb-main { padding: 16px; }
        }
    </style>
</head>
<body>
    <!-- Unified Modern App Bar -->
    <header class="bb-appbar">
        <div class="bb-appbar-brand">
            <a href="{{ route('home') }}"><img src="{{ asset('uploads/brand/logo-agency-white.png') }}" alt="Beyond Borders"></a>
            <div class="bb-search-pill">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="Search destinations, bookings, invoices...">
            </div>
        </div>
        <div class="bb-appbar-actions">
            <a href="{{ route('user.refer-earn') }}" class="bb-icon-btn" title="My QR Code"><i class="fas fa-qrcode"></i></a>
            <button class="bb-icon-btn" title="Notifications"><i class="fas fa-bell"></i><span class="dot"></span></button>
            @php $bbUser = Auth::guard('web')->user(); @endphp
            <div class="bb-avatar-chip">
                @if($bbUser && !empty($bbUser->image))
                    <img src="{{ asset($bbUser->image) }}" alt="{{ $bbUser->name }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.6);">
                @else
                    <img src="{{ asset('uploads/website-images/placeholder-image.png') }}" alt="User Profile" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.6);">
                @endif
                <span class="d-none d-sm-inline">{{ $bbUser->name ?? 'Member Profile' }}</span>
            </div>
        </div>
    </header>

    <div class="bb-shell">
        <!-- Refined Sidebar (Keeps All Current Icons & Document Sections) -->
        <aside class="bb-sidebar">
            <div class="bb-nav-section-label">Overview</div>
            <a href="{{ route('user.dashboard') }}" class="bb-nav-link active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('user.ekyc') }}" class="bb-nav-link"><i class="fas fa-id-card"></i> My Profile &amp; eKYC</a>

            <div class="bb-nav-section-label">Funds &amp; Wallets</div>
            <a href="{{ route('user.wallets.deposit') }}" class="bb-nav-link"><i class="fas fa-wallet"></i> Deposit Wallet</a>
            <a href="{{ route('user.wallets.rewards') }}" class="bb-nav-link"><i class="fas fa-gift"></i> Rewards Wallet</a>
            <a href="{{ route('user.wallets.travel-card') }}" class="bb-nav-link"><i class="fas fa-credit-card"></i> Travel Card Wallet</a>

            <div class="bb-nav-section-label">Travel &amp; Commerce</div>
            <a href="{{ route('user.bookings.index') }}" class="bb-nav-link"><i class="fas fa-suitcase-rolling"></i> My Bookings</a>
            <a href="{{ route('user.invoices') }}" class="bb-nav-link"><i class="fas fa-file-invoice"></i> Invoices</a>
            <a href="{{ route('user.refer-earn') }}" class="bb-nav-link"><i class="fas fa-qrcode"></i> Refer &amp; Earn (QR)</a>

            <div class="bb-nav-section-label">Support &amp; Security</div>
            <a href="{{ route('user.support-ticket.index') }}" class="bb-nav-link"><i class="fas fa-headset"></i> Support &amp; Changes</a>
            <a href="{{ route('user.change-password') }}" class="bb-nav-link"><i class="fas fa-lock"></i> Change Password</a>
        </aside>

        <!-- Modern Dashboard Canvas -->
        <main class="bb-main">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <span class="badge rounded-pill mb-1" style="background:rgba(45,38,119,0.1);color:#2D2677;">Refined PWA Design System Sample</span>
                    <h3 class="mb-0 fw-bold" style="color:#16182B;">Welcome back, {{ $bbUser->name ?? 'Traveller' }}</h3>
                    <div class="small text-muted">Manage your travel funds, bookings, rewards, and QR pass in one place.</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('user.wallets.deposit') }}" class="btn btn-sm px-3 py-2 rounded-pill text-white fw-semibold" style="background:#2D2677;"><i class="fas fa-plus me-1"></i> Load Deposit</a>
                    <a href="{{ route('user.refer-earn') }}" class="btn btn-sm px-3 py-2 rounded-pill btn-outline-primary fw-semibold"><i class="fas fa-qrcode me-1"></i> My QR</a>
                </div>
            </div>

            <!-- 3-Wallet Hero Cards -->
            <div class="row g-3 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="bb-wallet-card bb-wallet-deposit">
                        <div class="bb-wallet-label"><span>Deposit Wallet</span><i class="fas fa-wallet"></i></div>
                        <div class="bb-wallet-amount">BWP 12,450.00</div>
                        <div class="bb-wallet-meta">Primary Transaction &amp; Travel Funds Wallet</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="bb-wallet-card bb-wallet-rewards">
                        <div class="bb-wallet-label"><span>Rewards Wallet</span><i class="fas fa-gift"></i></div>
                        <div class="bb-wallet-amount">2,840 pts</div>
                        <div class="bb-wallet-meta">Redeemable Value: BWP 284.00 · Monthly Settle</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="bb-wallet-card bb-wallet-travel">
                        <div class="bb-wallet-label"><span>Travel Card Wallet</span><i class="fas fa-credit-card"></i></div>
                        <div class="bb-wallet-amount">BWP 3,200.00</div>
                        <div class="bb-wallet-meta">Mobile Money Ready (Orange / Smega / MyZaka)</div>
                    </div>
                </div>
            </div>

            <!-- Mobile-First Quick Actions -->
            <div class="row g-3 mb-4">
                @foreach([
                    ['fa-qrcode', 'Scan / Show QR', route('user.refer-earn')],
                    ['fa-plane-departure', 'Book Travel', url('/services')],
                    ['fa-mobile-alt', 'Mobile Money', route('user.wallets.travel-card')],
                    ['fa-file-invoice', 'Invoices', route('user.invoices')],
                    ['fa-building', 'Corporate Portal', route('beyondborders.corporate')],
                    ['fa-headset', 'Cancellations', route('user.support-ticket.index')],
                ] as [$icon, $label, $href])
                <div class="col-4 col-md-2">
                    <a href="{{ $href }}" class="bb-quick-btn">
                        <span class="bb-quick-icon"><i class="fas {{ $icon }}"></i></span>
                        <span>{{ $label }}</span>
                    </a>
                </div>
                @endforeach
            </div>

            <!-- Bookings + Live QR Row -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bb-panel h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold" style="color:#2D2677;">Active Bookings &amp; Escrow Status</h5>
                            <a href="{{ route('user.bookings.index') }}" class="small text-decoration-none fw-semibold">View all</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead class="border-bottom text-muted small">
                                    <tr><th>Service</th><th>Destination</th><th>Escrow Status</th><th class="text-end">Amount</th></tr>
                                </thead>
                                <tbody>
                                    <tr class="border-bottom">
                                        <td><strong>Okavango Delta Safari Lodge</strong><div class="small text-muted">2 Pax · Check-In QR Ready</div></td>
                                        <td>Botswana Lodges</td>
                                        <td><span class="badge rounded-pill bg-success-subtle text-success">Merchant Confirmed</span></td>
                                        <td class="text-end fw-bold">BWP 4,850.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Zanzibar Beach Resort</strong><div class="small text-muted">Airport Transfer + Stay</div></td>
                                        <td>Zanzibar</td>
                                        <td><span class="badge rounded-pill bg-primary-subtle text-primary">Funds in Escrow</span></td>
                                        <td class="text-end fw-bold">BWP 6,200.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bb-panel h-100 text-center">
                        <span class="badge rounded-pill mb-2" style="background:rgba(214,40,132,0.12);color:#D62884;">Member QR Pass</span>
                        <h6 class="fw-bold mb-1" style="color:#2D2677;">Instant Check-In &amp; Referral</h6>
                        <p class="small text-muted mb-3">Merchants scan this QR to confirm check-in &amp; settle escrow.</p>
                        <div id="bb-preview-qr" class="d-inline-block p-2 border rounded-3 bg-white mb-3"></div>
                        <div><a href="{{ route('user.refer-earn') }}" class="btn btn-sm rounded-pill px-3 text-white" style="background:#2D2677;">Open Full QR Hub</a></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Mobile PWA Bottom Tab Bar -->
    <nav class="bb-bottom-nav">
        <a href="{{ route('user.dashboard') }}" class="bb-bottom-item active"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="{{ url('/services') }}" class="bb-bottom-item"><i class="fas fa-compass"></i><span>Book</span></a>
        <a href="{{ route('user.refer-earn') }}" class="bb-bottom-item"><span class="bb-bottom-qr"><i class="fas fa-qrcode"></i></span><span>QR</span></a>
        <a href="{{ route('user.wallets.deposit') }}" class="bb-bottom-item"><i class="fas fa-wallet"></i><span>Wallets</span></a>
        <a href="{{ route('user.ekyc') }}" class="bb-bottom-item"><i class="fas fa-user"></i><span>Profile</span></a>
    </nav>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.QRCode) {
                new QRCode(document.getElementById('bb-preview-qr'), {
                    text: "{{ url('/join?ref=BB-PREVIEW') }}",
                    width: 140,
                    height: 140,
                    colorDark: '#2D2677',
                    colorLight: '#ffffff'
                });
            }
        });
    </script>
</body>
</html>
