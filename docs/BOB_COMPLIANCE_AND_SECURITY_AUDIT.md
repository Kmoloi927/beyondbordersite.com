# Bank of Botswana (BoB) Mobile-Money Readiness & Security Audit Flags

**Project**: Beyond Borders Travel Agency PWA (`beyond-borders-pwa`)  
**Target Production Region**: Google Cloud Platform — `africa-south1` (Johannesburg)  
**Financial Partner**: Olympus Pay Proprietary Limited (`OLP / 2026 / 1450`)

---

## 1. Completed & Hardened Controls (In Codebase)

| Control Area | Status | Implementation |
| :--- | :--- | :--- |
| **Authoritative Ledger Separation** | **PASSED** | Beyond Borders never mints or mutates e-money balances. All 12 `olympus_*` mirror tables are updated exclusively via verified webhooks (`ProcessOlympusWebhookJob`) and read-only sweeps (`php artisan olympus:sync-mirror`). |
| **Webhook Cryptography & Replay Protection** | **PASSED** | `POST /api/webhooks/olympus` enforces 256 KB max body, lowercase hex `HMAC-SHA256` of `"{X-Olympus-Timestamp}.{rawBody}"`, 300s replay window, constant-time `hash_equals`, and idempotent receipt logging before HTTP 200. Verified against official worked test vector (`tests/Unit/OlympusWebhookSignatureTest.php`). |
| **Authentication & Brute-Force Protection** | **PASSED** | Unified login (`/login`), `throttle:5,1` rate limiting, session regeneration on login, eliminated account enumeration, 12+ char mixed-case/number/symbol password policy, CLI-only Super Admin creation (`beyondborders:create-admin`), `POST /admin/store-register` removed. |
| **File Upload RCE & IDOR Remediation** | **PASSED** | Patched all 5 SupportTicket/ServiceQuery controllers & `FileUploadHelper` with strict MIME allowlists, server-detected `$file->extension()`, `Str::uuid()` filenames, seller ownership scoping, and Nginx `/uploads/*.php` execution block. |
| **Financial Page Cache Prevention** | **PASSED** | `SecurityHeaders` enforces `Cache-Control: no-store, no-cache, must-revalidate, private`, `Pragma: no-cache`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, and HSTS in production. Service Worker (`sw.js` v2) never caches `/api/`, `/user`, `/agency`, `/admin`, or `/wallet`. |
| **Operational Audit Trail (BoB 5-Year Retention)** | **PASSED** | Append-only `bb_audit_logs` table + `App\Services\AuditLogger` recording actor, action, reference, IP, and user-agent with automatic secret redaction. |
| **White-Label Partner Boundary** | **PASSED** | Zero customer-facing mentions of Olympus Pay or internal webhook/custody mechanisms across Member & Merchant UI. |
| **Pre-Production Kill Switch (Section 18)** | **PASSED** | `OLYMPUS_PAY_ENABLED=false` default blocks all live money movement until regulatory sign-off. |

---

## 2. Flags Requiring Action Before Production Go-Live (Phase 2 — GCP & Legal)

| Priority | Flag | Required Action Before Enabling `OLYMPUS_PAY_ENABLED=true` |
| :--- | :--- | :--- |
| **P0 — Regulatory** | **BoB / NBFIRA Licensing & Safeguarding Evidence** | Obtain written confirmation of Olympus Pay's Botswana e-money / wallet issuance authorisation, safeguarding commercial bank arrangement, and Beyond Borders' NBFIRA/BoB scope (Document 1 Section 18). |
| **P0 — Security** | **2FA / MFA for Super Admin, Merchant Payouts & Corporate Finance** | Enforce TOTP (Authenticator App) or WhatsApp/SMS OTP step-up for Super Admin logins and all payout/refund approvals before production launch. |
| **P0 — Security** | **Private GCS Bucket for Sensitive Documents** | Route all merchant invoices, corporate compliance files, and support attachments to private GCS (`bb-private-docs`) via signed URLs instead of local disk in Cloud Run. |
| **P1 — Infrastructure** | **GCP `africa-south1` VPC, Cloud NAT & Cloud Armor** | Provision Cloud SQL Private IP + Cloud KMS encryption, static Cloud NAT outbound IP for Olympus Pay API allowlisting, Secret Manager for all keys (`olp_live_`, `whsec_`), and Cloud Armor WAF (with raw body preservation on `/api/webhooks/olympus`). |
| **P1 — Governance** | **Botswana Data Protection Act Cross-Border Review** | Confirm written legal sign-off on hosting Cloud SQL in `africa-south1` (Johannesburg) and document 5-year audit/transaction retention & DPA with Olympus Pay. |
| **P1 — Operations** | **8-Stage Joint Olympus Pay Sandbox & Live Sign-Off** | Execute the 35-case Core Test Plan + 30 Wallet Tests in Staging (`olp_test_`), followed by the joint `10.00 BWP` live payment + full refund + next-day reconciliation test. |
| **P2 — Dependencies** | **Pin `razorpay/razorpay` & Run `composer audit` in CI** | Remove unused legacy payment packages (`razorpay`, `mollie`, `paypal`, `stripe`) if Olympus Pay is the sole gateway, and gate Cloud Build on `composer audit`. |
