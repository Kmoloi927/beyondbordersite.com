# Beyond Borders Travel Agency — PWA & Digital Wallet Platform

**Beyond Borders PTY LTD** (`BW000660606`, Gaborone, Botswana) — One connected Progressive Web App (PWA) for travel commerce, bookings, corporate travel governance, rewards/referrals, and partner-backed digital wallets.

---

## Architecture Overview
- **Client-Side Platform (This Repo)**: Laravel 10 (PHP 8.2-FPM + Nginx) containerized for **Google Cloud Run (`africa-south1` — Johannesburg)**, backed by **Cloud SQL (MySQL 8)** and **Memorystore (Redis)**.
- **Financial Technology Partner (Olympus Pay)**: Handles regulated wallet issuance, eKYC/AML, authoritative balances, Flutterwave & Banking-as-a-Service (BaaS) rails, escrow, and financial ledgers. Wired strictly server-to-server via `App\Services\FinancialGateway\OlympusPayGateway` (`Olympus-Version: 2026-11-20`) and HMAC-SHA256 signed webhooks (`POST /api/webhooks/olympus`).
- **White-Label Boundary**: End users interact exclusively with **Beyond Borders**; Olympus Pay is never surfaced in customer or merchant UI. See [AGENTS.md](AGENTS.md) for full authoritative engineering directives.

---

## Local Development (Docker Compose)
Docker completely replaces XAMPP and mirrors production Cloud Run:

```bash
cp .env.example .env
docker compose up -d --build
docker exec beyond-borders-app php artisan migrate --force
docker exec beyond-borders-app php artisan db:seed --class=BeyondBordersBrandingSeeder --force
docker exec -it beyond-borders-app php artisan beyondborders:create-admin
```

- **PWA Frontend**: `http://localhost:8080/`
- **Unified Login** (Super Admin, Merchant, Member): `http://localhost:8080/login`
- **QR Onboarding**: `http://localhost:8080/join`
- **Corporate Travel Portal**: `http://localhost:8080/corporate-portal`
- **Local Mailpit Inbox**: `http://localhost:8025/`

---

## Key Security & BoB Compliance Controls
- Unified role-based auth with `throttle:5,1` brute-force protection, encrypted sessions, `Cache-Control: no-store` on authenticated routes, and 12+ character complex password enforcement.
- Public admin registration (`POST /admin/store-register`) permanently removed; CLI-only Super Admin provisioning.
- Strict MIME/extension allowlists and randomized UUID filenames on all uploads; Nginx blocks PHP execution in `/uploads/`.
- Append-only operational audit log (`bb_audit_logs`) and 12 authoritative Olympus Pay mirror tables (`olympus_*`).
- Section 18 Pre-Production Gate: `OLYMPUS_PAY_ENABLED=false` until regulatory & contractual sign-offs are completed.

See [docs/BOB_COMPLIANCE_AND_SECURITY_AUDIT.md](docs/BOB_COMPLIANCE_AND_SECURITY_AUDIT.md) for the full Bank of Botswana readiness checklist and GCP deployment pipeline (`cloudbuild.yaml`).
