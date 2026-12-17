# Antigravity Agent Directives: Beyond Borders Travel Agency PWA

## 1. Authoritative Role & Architecture Boundary
This repository (`/Users/geraldmashonga/devops/Websites/beyond-borders-pwa`) is the **Beyond Borders Travel Agency** client-side PWA & travel commerce platform (Laravel 10 + Docker + GCP `africa-south1`).

### Strict Separation of Responsibilities
| Domain | Owner | Implementation Boundary |
| :--- | :--- | :--- |
| **Travel Commerce, Bookings, PWA UX, Rewards/Referrals, Corporate Portal, Partner Management** | **Beyond Borders (This Repo)** | Owns Cloud SQL operational DB (`beyond_borders_db`), GCP Cloud Run, Artifact Registry, Cloud Build, and all customer/merchant/admin interfaces. |
| **Wallets, eKYC/AML, Authoritative Balances, Flutterwave & Banking-as-a-Service (BaaS), Escrow, Financial Ledgers & Transactions** | **Olympus Pay (Partner)** | Wired **strictly server-to-server** via `App\Services\FinancialGateway\OlympusPayGateway` (`https://merchant.olympuspay.co/api/v1`, `Olympus-Version: 2026-11-20`) and HMAC-SHA256 signed webhooks (`POST /api/webhooks/olympus`). |

### Non-Negotiable Rules for All Agents
1. **White-Label / Partner Confidentiality in Customer UI**:
   - **NEVER display "Olympus Pay", "BoB Escrow", or internal webhook/custody/eKYC implementation details in customer-facing or merchant-facing UI.** Olympus Pay is a contracted B2B financial partner; end users only interact with **Beyond Borders**.
   - Never display `olympus_mirror_wallets.status_reason` to end users.
2. **Authoritative Ledger Integrity**:
   - Beyond Borders **never** independently mints, alters, or calculates authoritative electronic-money balances.
   - Wallet balances and transaction histories are mirrored solely via signed webhooks (`ProcessOlympusWebhookJob`) and targeted read-only API sweeps (`php artisan olympus:sync-mirror` using `OLYMPUS_MIRROR_KEY`) into `olympus_mirror_*` tables.
   - All API monetary amounts are **minor-unit integers**, except `POST /payment-links` and `POST /payouts` request bodies (which convert to major-unit decimals inside `OlympusPayGateway`).
3. **Pre-Production Regulatory Gate (Section 18)**:
   - Keep `OLYMPUS_PAY_ENABLED=false` in production until written NBFIRA / Bank of Botswana regulatory, safeguarding, and 8-stage go-live sign-offs are complete.
4. **No Partner Access to Beyond Borders Infrastructure**:
   - Olympus Pay never receives access to Beyond Borders' GCP project, Cloud SQL, Git repo, Docker builds, or Cloud Build pipeline.

## 2. Security & Auth Invariants
- **Unified Login**: `/login` (`/user/login` → `POST /user/store-login`) authenticates Super Admin (`admins` → `/admin/dashboard`), Merchant (`users.is_seller=1` → `/agency/dashboard`), and Member (`users.is_seller=0` → `/user/dashboard`) with `throttle:5,1` rate limiting and session regeneration.
- **No Public Admin Registration**: `POST /admin/store-register` is permanently removed. Provision Super Admins exclusively via CLI: `php artisan beyondborders:create-admin`.
- **Password Integrity**: Never HTML-encode or strip `password`, `password_confirmation`, `current_password`, or `_token` in `HtmlSpecialchars` or `XSSProtect`. Enforce `Password::min(12)->mixedCase()->numbers()->symbols()`.
- **File Uploads**: Every upload must validate MIME/extension allowlists and file size, use server-detected `$file->extension()`, and randomize filenames (`Str::uuid()`). Nginx blocks PHP execution under `/uploads/`.

## 3. UI & Branding Standards
- **Palette**: Primary Royal Blue `#2D2677`, Deep Sidebar Blue `#1B164F`, Sky `#4CAEE3`, Magenta `#D62884`, Sunset Amber `#F58220`, Crisp White Dashboard Body `#FFFFFF`.
- **Logos** (`public/uploads/brand/`): Use `logo-agency-white.png` (white reverse) on dark/blue headers & footers; `logo-agency-color.png` on light surfaces.
- **Dashboard Layout**: Solid `#2D2677` top app bar with enlarged white reverse logo + user profile image on top right; solid `#1B164F` full-height left sidebar with white text & icons; crisp `#FFFFFF` main body; mobile-first bottom PWA tab bar on `< 992px`.

## 4. GCP Cloud Infrastructure & CI/CD Deployment Workflow (`africa-south1`)

### Target GCP Architecture (Johannesburg — `africa-south1`)
- **Compute**: **Google Cloud Run** (stateless Nginx + PHP 8.2-FPM container from `Dockerfile`, port `8080`) + **Cloud Run Jobs** for `php artisan migrate --force` and scheduled mirror reconciliation (`php artisan olympus:sync-mirror`).
- **Database**: **Cloud SQL for MySQL 8** (Private IP over VPC, Cloud KMS + Google-managed encryption, automated daily backups & documented restore tests).
- **Cache, Sessions & Queues**: **Memorystore for Redis** (zero local disk state inside containers).
- **Storage**: Two **Cloud Storage (GCS)** buckets — `bb-private-docs` (strict IAM, short-lived signed URLs for invoices/compliance) and `bb-public-media` (CDN-backed brand/destination assets).
- **Networking & Partner Allowlisting**: **VPC** + **Cloud NAT** (static outbound IP for Olympus Pay API allowlisting) + **Global HTTPS Load Balancer (TLS 1.2+)** + **Cloud Armor WAF** (OWASP rules + rate limiting; must NOT rewrite raw webhook request bodies on `POST /api/webhooks/olympus`).
- **Secrets & Observability**: **GCP Secret Manager** (`APP_KEY`, DB credentials, `OLYMPUS_API_KEY`, `OLYMPUS_MIRROR_KEY`, `OLYMPUS_WEBHOOK_SECRET`, SMTP) + **Cloud KMS** + **Cloud Logging / Monitoring / Cloud Audit Logs**.

### 3-Environment Promotion Workflow
1. **Development (Local Docker Compose)**:
   - Runs via `docker-compose.yml` (`beyond-borders-app` `:8080`, `beyond-borders-mysql` `:3307`, `beyond-borders-redis` `:6379`, `beyond-borders-mailpit` `:8025`) with `restart: unless-stopped`.
   - Uses test credentials only (`OLYMPUS_PAY_ENABLED=false` or sandbox `olp_test_` keys).
2. **Staging (GCP `africa-south1`)**:
   - Triggered from private Git repo via `cloudbuild.yaml` → Docker build → `composer audit` & PHPUnit (`OlympusWebhookSignatureTest`) → Artifact Registry (`africa-south1-docker.pkg.dev/$PROJECT_ID/beyond-borders/app`) → Cloud Run staging revision.
   - Connects strictly to **Olympus Pay Sandbox** (`olp_test_`) for full 8-stage integration, webhook, idempotency, and reconciliation validation.
3. **Production (GCP `africa-south1`)**:
   - Requires **manual deployment approval**, versioned Artifact Registry image tag (instant rollback capability), separate `olp_live_` credentials in Secret Manager, and completed **Section 18 regulatory & safeguarding sign-offs** before flipping `OLYMPUS_PAY_ENABLED=true`.
   - Olympus Pay has **zero IAM, repository, Artifact Registry, Cloud Build, or Cloud SQL access**.

## 7. Strict Mobile-First PWA Design & UX Policy (Mandatory)
Mobile users (`360px–430px` primary viewport) are the **primary target audience** of the Beyond Borders Travel Agency PWA. Every new screen, component, form, table, and layout modification MUST strictly enforce:
- **Zero Horizontal Overflow**: No element (headers, avatars, cards, forms, or modals) may clip or overflow `100vw` on any mobile viewport (`360px–1199px`).
- **Mobile Dashboard Architecture (`< 1200px`)**:
  - The `#1B164F` settings sidebar MUST remain hidden off-canvas by default and slide over a frosted backdrop only when triggered via the App Bar Hamburger (`≡`) or Bottom Nav **Menu** tab.
  - The `#2D2677` top App Bar stays compact (`68px`), displaying only the Hamburger trigger, truncated screen title, Overflow More (`⋮`) menu for secondary actions, and a fully visible, unclipped Profile Avatar.
  - A persistent thumb-zone **Bottom Navigation Bar** (`.bb-bottom-nav`) provides 1-tap access to primary actions across Member, Merchant, and Admin portals.
  - Desktop (`>= 1200px`) retains the approved fixed `264px` sidebar beneath the `#2D2677` top bar with the fixed 215px logo over scrollable tabs.
- **Touch Ergonomics & Accessibility**:
  - All interactive buttons, nav links, and toggles MUST maintain a minimum `44×44px` touch target.
  - All mobile form inputs/selects MUST use `font-size: 16px` to prevent iOS Safari auto-zoom on focus.
  - DataTables and financial ledgers MUST scroll smoothly horizontally (`-webkit-overflow-scrolling: touch`) inside their container without breaking viewport width.
- **PWA Offline & Cache Safety**:
  - The Service Worker (`public/sw.js`) caches static shell/brand assets only and MUST NEVER cache `/user/*`, `/agency/*`, `/admin/*`, `/api/*`, authentication, or wallet balance responses.
