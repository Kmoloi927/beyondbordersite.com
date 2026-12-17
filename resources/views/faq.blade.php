@extends('layout_inner_page')

@section('title')
    <title>Frequently Asked Questions (FAQ) - Beyond Borders Travel Agency</title>
    <meta name="title" content="Frequently Asked Questions (FAQ) - Beyond Borders Travel Agency">
    <meta name="description" content="Verified answers about Beyond Borders Travel Agency bookings, permanent digital profiles, Deposit/Rewards/Travel Card wallets, escrow protection, QR check-in, referrals, refunds, and corporate travel.">
@endsection

@section('front-content')
<section style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 62%, #4CAEE3 100%); padding: 138px 0 64px;">
    <div class="container">
        <div class="text-center text-white mx-auto" style="max-width: 760px;">
            <span class="bb-hero-badge">HELP &amp; TRANSPARENCY CENTER</span>
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(28px, 5vw, 42px);">Frequently Asked Questions</h1>
            <p class="mb-0" style="color: rgba(255,255,255,0.90); font-size: 15.5px; line-height: 1.65;">
                Clear, verified answers covering bookings, permanent digital profiles, digital wallets, escrow protection, QR check-in, referrals, refunds, and corporate travel under Beyond Borders Travel Agency PTY LTD (Reg: BW000660606).
            </p>
        </div>
    </div>
</section>

<section class="bb-section bb-bg-tint">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @php
                    $bbFaqs = [
                        [
                            'q' => 'What is Beyond Borders Travel Agency and how does the platform work?',
                            'a' => 'Beyond Borders Travel Agency PTY LTD (Reg: BW000660606) is a connected travel-commerce and digital wallet platform headquartered in Gaborone, Botswana. Our 6-step connected journey unites: (1) Registering a permanent digital profile (including via QR code), (2) Loading funds into your Deposit Wallet, (3) Booking verified hotels, cars, flights, safaris, medical, education, investment, or sports travel, (4) Presenting your Check-In QR code upon arrival, (5) Automated partner settlement after verified service delivery, and (6) Earning loyalty and referral rewards.',
                        ],
                        [
                            'q' => 'What is a Permanent Digital Profile and why do I need eKYC verification?',
                            'a' => 'Your Permanent Digital Profile stores your traveler details, booking history, invoices, wallet summaries, and referral activity so you never have to re-enter your details on future trips. Electronic Know-Your-Customer (eKYC) verification is performed securely through our regulated financial settlement partner in line with Botswana’s Financial Intelligence Act (FIA) to unlock full wallet funding, Travel Card mobile-money transfers, and higher transaction tiers.',
                        ],
                        [
                            'q' => 'How are my Deposit Wallet funds protected? Is Beyond Borders a bank?',
                            'a' => 'Beyond Borders Travel Agency operates the travel commerce PWA and booking platform — we do not independently issue electronic money or act as a commercial bank. All customer wallet funds and escrow balances are held and safeguarded by a regulated independent third-party financial settlement partner under applicable Bank of Botswana (BoB) frameworks, backed by daily reconciliation and immutable email & audit records.',
                        ],
                        [
                            'q' => 'What is the difference between the Deposit Wallet, Rewards Wallet, and Travel Card Wallet?',
                            'a' => 'Your Deposit Wallet holds primary travel funds used to pay for escrow-protected bookings. Your Rewards Wallet records loyalty points earned on qualifying accommodation and travel bookings (redeemable toward eligible travel expenses; not cash). Your Travel Card Wallet supports travel-card allocations and eligible third-party mobile money transfers (such as Orange Money, Smega, and MyZaka) subject to eKYC verification and partner limits.',
                        ],
                        [
                            'q' => 'How does QR Check-In protect both travelers and travel partners?',
                            'a' => 'Once your booking payment is verified, Beyond Borders issues a unique Check-In QR code in your Member Dashboard. When you arrive at the hotel, lodge, or car rental partner, they scan your QR code through the Merchant Access System and upload the final VAT invoice. This verifies real service delivery before partner settlement is released, protecting travelers from non-delivery and partners from payment disputes.',
                        ],
                        [
                            'q' => 'How does the Referral Program work — do I earn rewards when someone signs up or deposits?',
                            'a' => 'No — simply registering a new member or loading a deposit into a wallet does NOT earn a referral reward. Under our Referral & Rewards Program Rules, a referral reward is earned ONLY when your referred member completes a qualifying, paid travel booking through Beyond Borders. Rewards accrue after validation and are credited on the published settlement schedule. If a qualifying booking is cancelled or refunded, the associated reward is automatically reversed.',
                        ],
                        [
                            'q' => 'How do cancellations, date changes, and refunds work?',
                            'a' => 'You can request a cancellation or date change directly from Member Dashboard → My Bookings → Support, or by emailing support@beyondbordersite.com with your Booking Reference. Each partner’s cancellation policy applies. Approved refunds on escrow-protected bookings are credited back to your original funding wallet (typically 1–3 business days after approval) or card/mobile-money rail (5–10 business days). Refunds are confirmed by branded email only once settlement verification completes.',
                        ],
                        [
                            'q' => 'How does the Centralized Corporate Travel Portal work for companies?',
                            'a' => 'Companies register once with compliance verification, invite employees with Traveler, Approver, and Finance roles, set departmental budgets and spending thresholds, and fund employee trips from a single escrow-protected Corporate Wallet. All hotels, flights, and car rentals consolidate into one monthly VAT-compliant invoice with CSV/PDF accounting exports.',
                        ],
                        [
                            'q' => 'How can my hotel, lodge, car rental, or tour company become a Beyond Borders Partner?',
                            'a' => 'Select "Merchant / Travel Partner" during registration on our Sign Up page, or email partners@beyondbordersite.com / sales@beyondbordersite.com. All partners undergo business verification and onboarding before listings go live on the marketplace.',
                        ],
                        [
                            'q' => 'How do I contact support or escalate a transaction dispute?',
                            'a' => 'Email support@beyondbordersite.com or call +267 7441 2898 (or visit us at Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Botswana). Frontline support acknowledges all inquiries within 24 hours; financial ledger investigations are handled by operations@beyondbordersite.com within 5–10 business days, with formal compliance escalation via admin@beyondbordersite.com under our Complaints & Dispute Resolution Procedure.',
                        ],
                    ];
                @endphp

                <div class="accordion" id="bbFaqAccordion">
                    @foreach ($bbFaqs as $index => $item)
                        <div class="accordion-item mb-3 rounded-4 overflow-hidden border-0 shadow-sm">
                            <h2 class="accordion-header" id="bbFaqHeading{{ $index }}">
                                <button class="accordion-button fw-bold {{ $index > 0 ? 'collapsed' : '' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#bbFaqCollapse{{ $index }}"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-controls="bbFaqCollapse{{ $index }}"
                                    style="color: #1B164F; background: #ffffff; padding: 18px 22px; font-size: 15.5px;">
                                    <span class="me-3 d-inline-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"
                                        style="width: 28px; height: 28px; font-size: 12px; background: {{ ['#2D2677', '#4CAEE3', '#D62884', '#F58220'][$index % 4] }};">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span>{{ $item['q'] }}</span>
                                </button>
                            </h2>
                            <div id="bbFaqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                aria-labelledby="bbFaqHeading{{ $index }}" data-bs-parent="#bbFaqAccordion">
                                <div class="accordion-body bg-white pt-0 pb-4 px-4" style="color: #4A5268; font-size: 14.5px; line-height: 1.72;">
                                    <div class="pt-3" style="border-top: 1px solid #F1F5F9;">
                                        {{ $item['a'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 p-4 p-md-5 rounded-4 text-white text-center" style="background: linear-gradient(135deg, #1B164F 0%, #2D2677 65%, #D62884 100%);">
                    <h3 class="text-white fw-bold mb-2">Still Have a Question?</h3>
                    <p class="mb-4" style="color: rgba(255,255,255,0.88); font-size: 14.5px;">
                        Explore our full regulatory policies or reach our Gaborone support desk directly.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('contact-us') }}" class="bb-pill-btn bb-pill-orange">
                            <i class="fa-solid fa-envelope me-2"></i> Contact Support Desk
                        </a>
                        <a href="{{ route('legal.index') }}" class="bb-pill-btn bb-pill-outline">
                            <i class="fa-solid fa-scale-balanced me-2"></i> View All 8 Legal Policies
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
