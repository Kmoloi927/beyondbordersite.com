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

## 4. Local Docker & GCP Deployment (`africa-south1`)
- Local dev runs exclusively on **Docker Compose** (`beyond-borders-app` `:8080`, `beyond-borders-mysql` `:3307`, `beyond-borders-redis` `:6379`, `beyond-borders-mailpit` `:8025`) with `restart: unless-stopped`.
- Production deploys via `cloudbuild.yaml` → Artifact Registry (`africa-south1`) → Cloud Run + Cloud SQL Private IP + Secret Manager + Cloud Armor + Cloud NAT.
