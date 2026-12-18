# Beyond Borders Travel Agency — Complete PWA Sitemap & Pages Inventory

**Platform:** Beyond Borders Travel Agency PWA (`beyondbordersite.com`)  
**Company:** Beyond Borders Travel Agency PTY LTD (Reg: `BW000660606`)  
**Office:** Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Republic of Botswana  
**Target Infrastructure:** Google Cloud Platform (`africa-south1`, Johannesburg)  
**Total Active User-Facing Pages:** **54 Public PWA Pages** + **231 Dashboard Screens** across 3 role-based portals (**285 active screens total**).

---

## 1. Visual Architecture & Navigation Sitemap

```mermaid
flowchart TD
    HOME["Home Page (/)"]
    HOME --> DEST["Destinations (/destinations)"]
    HOME --> SRV["Services (/travel-services)"]
    HOME --> WAL["Funds / Wallets (/wallets)"]
    HOME --> REW["Rewards & Referrals (/rewards-referrals)"]
    HOME --> MEM["Member Profile / QR (/join)"]
    HOME --> CORE["Core Pages (/about-us, /faq, /contact-us)"]
    HOME --> LEGAL["Legal & Compliance Center (/legal)"]
    HOME --> AUTH["Universal Login (/user/login)"]

    DEST --> D1["Dubai (/destinations/dubai)"]
    DEST --> D2["Zanzibar (/destinations/zanzibar)"]
    DEST --> D3["South Africa (/destinations/south-africa)"]
    DEST --> D4["Botswana Lodges (/destinations/botswana-lodges)"]

    SRV --> S1["Hotels (/travel-services/hotels)"]
    SRV --> S2["Car Rentals (/travel-services/car-rentals)"]
    SRV --> S3["Flights (/travel-services/flights)"]
    SRV --> S4["Medical Travel (/travel-services/medical-travel)"]
    SRV --> S5["Education (/travel-services/education)"]
    SRV --> S6["Investment Trips (/travel-services/investment-trips)"]
    SRV --> S7["Safari & Tours (/travel-services/safari-tours)"]
    SRV --> S8["Safari Shop (/shop)"]
    SRV --> S9["Corporate Portal (/corporate-portal)"]

    AUTH -->|Member| MD["Member Dashboard (/user/dashboard)"]
    AUTH -->|Merchant| AD["Merchant Dashboard (/agency/dashboard)"]
    AUTH -->|Super Admin| SAD["Super Admin Dashboard (/admin/dashboard)"]
```

---

## 2. Public PWA Pages (54 Active User-Facing Pages)

### A. Core Brand Pages (5 Pages)
| Page | Route / URL | Purpose |
| :--- | :--- | :--- |
| **Home / Landing Page** | `/` | Hero + live booking search, signature destinations, curated services, live DB packages, 4 travel pillars, 6-step connected journey, corporate highlight, core values, partner CTA. |
| **About Us** | `/about-us` | Beyond Borders story, What We Do, Vision, Mission, and 6 Core Values. |
| **Frequently Asked Questions** | `/faq` | 10 verified Beyond Borders & mobile-money FAQs (`docs/FAQs-content.md`). |
| **Contact Us** | `/contact-us` | Gaborone iTowers contacts, 5 compliance mailboxes, map, and smart-routed inquiry form with instant branded email acknowledgement (`BB-INQ-YYYY-XXXXX`). |
| **Custom CMS Pages** | `/custom-page/{slug}` | Super Admin editable dynamic pages. |

### B. Beyond Borders Dedicated Menu Pages (17 Pages)
| Section | Page | Route / URL |
| :--- | :--- | :--- |
| **Destinations** | Destinations Hub | `/destinations` |
| | Dubai | `/destinations/dubai` |
| | Zanzibar | `/destinations/zanzibar` |
| | South Africa (SA) | `/destinations/south-africa` |
| | Botswana Lodges | `/destinations/botswana-lodges` |
| **Services** | Services Ecosystem Hub | `/travel-services` |
| | Hotels & Lodges | `/travel-services/hotels` |
| | Car Rentals & Transfers | `/travel-services/car-rentals` |
| | Flights & Air Travel | `/travel-services/flights` |
| | Medical Travel | `/travel-services/medical-travel` |
| | Education Travel | `/travel-services/education` |
| | Investment Trips | `/travel-services/investment-trips` |
| | Safari & Tours | `/travel-services/safari-tours` |
| **Ecosystem** | Centralized Corporate Travel Portal | `/corporate-portal` |
| | Funds & Wallets Overview | `/wallets` |
| | Rewards & Referrals Guide | `/rewards-referrals` |
| | Member Profile / QR Onboarding | `/join` (supports `?ref=CODE`) |

### C. Legal & Compliance Center (9 Pages — Botswana Regulatory Suite)
| Page | Route / URL | Source Document |
| :--- | :--- | :--- |
| **Legal & Compliance Center Hub** | `/legal` | All 8 policies + 5-mailbox directory |
| **Terms & Conditions (Terms of Use)** | `/legal/terms-and-conditions` (`/terms-conditions`) | `docs/legal/01_terms_and_conditions.md` |
| **Privacy Policy & Data Protection** | `/legal/privacy-policy` (`/privacy-policy`) | `docs/legal/02_privacy_and_data_protection_policy.md` |
| **Cancellation, Return & Refund Policy** | `/legal/cancellation-and-refund-policy` | `docs/legal/03_cancellation_return_and_refund_policy.md` |
| **Digital Wallet & Escrow Safeguarding** | `/legal/wallet-and-escrow-policy` | `docs/legal/04_wallet_and_escrow_safeguarding_policy.md` |
| **KYC, AML & Fraud Prevention Policy** | `/legal/kyc-aml-policy` | `docs/legal/05_kyc_aml_and_fraud_prevention_policy.md` |
| **Referral & Rewards Program Rules** | `/legal/referral-and-rewards-policy` | `docs/legal/06_referral_and_rewards_program_rules.md` |
| **Complaints & Dispute Resolution** | `/legal/complaints-and-disputes` | `docs/legal/07_complaints_and_dispute_resolution_procedure.md` |
| **Cookie & PWA Local Storage Policy** | `/legal/cookie-policy` | `docs/legal/08_cookie_and_pwa_storage_policy.md` |

### D. Active Marketplace, Booking Engine & Safari Shop (19 Pages)
- **TourBooking Marketplace**: `/tour-booking`, `/tour-booking/search`, `/tour-booking/services`, `/tour-booking/service/{slug}`, `/tour-booking/types`, `/tour-booking/types/{slug}`, `/tour-booking/tours`, `/tour-booking/hotels`, `/tour-booking/restaurants`, `/tour-booking/rentals`, `/tour-booking/activities`, `/tour-booking/destinations`, `/tour-booking/destinations/{slug}`, `/tour-booking/book/checkout/view`, `/tourbookings`, `/tourbookings/{slug}`
- **Safari Shop (Ecommerce)**: `/shop`, `/product/{slug}`, `/checkout/view`

### E. Unified Authentication (4 Pages)
| Page | Route / URL | Behavior |
| :--- | :--- | :--- |
| **Universal Sign In** | `/user/login` (`/login` & `/admin/login` redirect here) | Single source of truth: routes Super Admin → `/admin/dashboard`, Merchant → `/agency/dashboard`, Member → `/user/dashboard` (`throttle:5,1`). |
| **Register Account** | `/user/register` | Account Type selector (Member vs Merchant), Referral Code capture, 12+ char strong password enforcement. |
| **Forgot Password** | `/user/forget-password` | Password reset request. |
| **Reset Password** | `/user/reset-password` | Tokenized password reset confirmation. |

---

## 3. Role-Based Dashboards (231 Active Screens)

### A. Member Dashboard (`/user/*` — 31 Screens)
- **Beyond Borders Core Wallet & QR Screens (6)**:
  - `/user/wallets/deposit` — Deposit Wallet (balances, funding, history)
  - `/user/wallets/rewards` — Rewards Wallet (loyalty points & redemption)
  - `/user/wallets/travel-card` — Travel Card Wallet (mobile money ready)
  - `/user/invoices` — Merchant Invoices & Receipts
  - `/user/refer-earn` — Personal Referral QR, Share Link & Check-In QR Hub
  - `/user/ekyc` — Permanent Profile & eKYC Verification Status
- **Bookings, Orders, Profile & Support (25)**:
  - `/user/dashboard`, `/user/edit-profile`, `/user/change-password`, `/user/create-agency`, `/user/account-delete`
  - `/user/bookings`, `/user/bookings/details/{id}`
  - `/user/orders`, `/user/order/details/{order_id}`, `/user/transactions/history`, `/user/order/all/transactions/history`, `/user/order/my/reviews`
  - `/user/support-ticket` (index, create, show, edit), `/user/agency-support` (index, create, show, edit)
  - `/user/wishlist` (index, create, show, edit), `/user/service-wishlist`

### B. Merchant / Partner Dashboard (`/agency/*` — 34 Screens)
- **Beyond Borders Partner Operations (4)**:
  - `/agency/access-system` — Member Check-In QR Verification System
  - `/agency/invoices` — Upload Customer VAT Invoices
  - `/agency/settlements` — Settlement History & Reconciliation
  - `/agency/payouts` — Partner Payouts & Withdrawals
- **Listings, Bookings, Destinations & Support (30)**:
  - `/agency/dashboard`, `/agency/agency-profile`, `/agency/edit-profile`, `/agency/change-password`, `/agency/account-delete`
  - `/agency/tourbooking/services` (CRUD + Media, Itineraries, Extra Charges, Availability)
  - `/agency/tourbooking/bookings` (CRUD + Invoice, Download PDF, Status Filters)
  - `/agency/tourbooking/destinations` (CRUD)
  - `/agency/support-ticket` (CRUD), `/agency/agency-supports`, `/agency/agency-support/{id}`

### C. Super Admin Dashboard (`/admin/*` — 166 Screens)
- **Core Control Panel**: `/admin/dashboard` (KPI gradient cards & analytics)
- **Travel Marketplace CMS**: Services, Service Types, Destinations, Amenities, Bookings, Invoices, Reviews, Coupons
- **Safari Shop Ecommerce**: Products, Categories, Shipping, Orders, Transactions
- **Users & Partners**: Members, Merchants/Agencies, Pending Partner Approvals, Withdrawals & Payout Methods
- **Communications & Compliance**: Contact Messages, Support Tickets, Email Templates, Newsletter Subscribers
- **Platform Configuration**: General Settings, SEO Settings, Currencies, Languages, Frontend CMS Sections, Custom Pages, Roles & Admins

---

## 4. API, Webhooks & Compliance Email Routing
- **Signed Webhook Receiver**: `POST /api/webhooks/olympus` (HMAC-SHA256 verified, 300s replay guard, queued via `ProcessOlympusWebhookJob`).
- **Official Compliance Mailboxes** (internal copies always sent via hidden `BCC` and logged in `bb_email_audit_logs`):
  - `info@beyondbordersite.com` — Welcome, QR onboarding, general inquiries
  - `sales@beyondbordersite.com` — Bookings, corporate travel, partner onboarding, referrals
  - `operations@beyondbordersite.com` — Deposits, settlements, invoices, refunds, ledger reconciliation
  - `support@beyondbordersite.com` — Customer care, cancellations, date changes, disputes (24h SLA)
  - `admin@beyondbordersite.com` — Security alerts, webhook anomalies, compliance escalations
