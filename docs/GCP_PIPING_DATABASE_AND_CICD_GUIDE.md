# Beyond Borders PWA — GCP Piping, Database, Docker CI/CD & Git Update Guide

**Project:** Beyond Borders Travel Agency PWA & Digital Wallet  
**GCP Project ID:** `project-34d71bda-4ed2-45f8-835` (`Beyond Borders`, Project Number `68111330043`)  
**Primary Region:** `africa-south1` (Johannesburg, South Africa)  
**Live Staging URL:** https://beyond-borders-pwa-staging-68111330043.africa-south1.run.app  
**GitHub Repository:** https://github.com/Kmoloi927/beyondbordersite.com  
**Email Hosting:** Remains on your existing mail server (`info@`, `sales@`, `operations@`, `support@`, `admin@beyondbordersite.com`) via SMTP credentials stored in GCP Secret Manager.

---

## 1. How the GCP Piping & Request Flow Works

Every user request, database query, email dispatch, and Olympus Pay financial API call travels through isolated, encrypted pipes inside your dedicated GCP project:

```text
                       [ Desktop / Mobile Browser (PWA) ]
                                       │
                                  HTTPS (TLS 1.3)
                                       ▼
                 [ Google Frontend / Managed SSL / Cloud Armor ]
                  • Terminates HTTPS & enforces TLS
                  • Forwards X-Forwarded-Proto: https (trusted by Laravel)
                                       │
                                       ▼
          [ Cloud Run Service: beyond-borders-pwa-staging (africa-south1) ]
           • Runs immutable Docker container (Nginx + PHP-FPM 8.2 + Laravel 10)
           • Stateless & auto-scaling (0 → N instances on demand)
           • Injects secrets at runtime from GCP Secret Manager (never in code)
           • Runs as least-privilege SA: bb-cloudrun-staging@...
                    │                  │                  │
        ┌───────────┘                  │                  └───────────┐
        ▼                              ▼                              ▼
 (1) DATABASE PIPE              (2) FINANCIAL API PIPE         (3) STORAGE & EMAIL
  Strictly Private VPC           Fixed Static Outbound IP       GCS + Your Mail Server
        │                              │                              │
  Cloud SQL Auth Proxy           Direct VPC Egress              • Public media bucket
  (IAM + mTLS 1.3 socket)        (bb-staging-vpc)                 (bb-public-media-staging)
        │                              │                        • Private docs bucket
  VPC Peering                    Cloud NAT Gateway                (bb-private-docs-staging)
  (bb-staging-sql-peering)       Static IP: 34.35.68.92         • SMTP over TLS to your
        │                              │                          existing email server
        ▼                              ▼
  Cloud SQL MySQL 8              Olympus Pay API
  (bb-staging-mysql)             • Wallets, Balances, eKYC
  Private IP: 10.96.208.3        • Payouts & Splits
  Zero Public IP!                • Signed Webhooks back to:
                                   /api/webhooks/olympus
```

### Why This Architecture Meets Bank of Botswana (BoB) & Enterprise Standards
1. **Strict Separation of Concerns:** Beyond Borders owns the PWA, bookings, operational database, and GCP project. Olympus Pay owns regulated wallet custody, authoritative balances, and eKYC/AML. Olympus Pay has **zero** access to your GCP project, database, GitHub repo, or Docker pipeline.
2. **Zero-Trust Database Access:** Your MySQL database has **no public IP address**. It cannot be reached from the internet at all.
3. **Allowlisted Financial Egress:** All outbound API calls from Cloud Run exit through **Cloud NAT** using one static IP address (**`34.35.68.92`**), which Olympus Pay whitelists on their firewall.
4. **Zero Hardcoded Secrets:** `APP_KEY`, `DB_PASSWORD`, SMTP password, and Olympus Pay API/webhook secrets live exclusively in **GCP Secret Manager** (`africa-south1`) and are mounted into the container memory at startup.

---

## 2. How the Database Now Works

Unlike traditional cPanel/XAMPP hosting (where MySQL sits on `localhost` or an exposed port `3306`), your database now runs on **Google Cloud SQL for MySQL 8.0** as a managed, private service:

| Property | Configuration |
|---|---|
| **Instance Name** | `bb-staging-mysql` (`africa-south1-b`) |
| **Database Name** | `beyond_borders_db` (`utf8mb4_unicode_ci`) |
| **Application User** | `bb_app_user` (password synced in Secret Manager `bb-staging-db-password`) |
| **Network Exposure** | **Private IP Only (`10.96.208.3`)** — Public IP is disabled by GCP org policy |
| **Transport Security** | `--require-ssl` enforced; Cloud Run connects via **Cloud SQL Auth Proxy** Unix socket (`/cloudsql/project-34d71bda-4ed2-45f8-835:africa-south1:bb-staging-mysql`), which wraps every query in IAM-authenticated **mTLS 1.3** |
| **Automated Backups** | Daily automated backups with 14-day retention |

### Two-Ledger Separation (Operational vs. Financial)
* **Beyond Borders Cloud SQL (`beyond_borders_db`) — Operational Ledger:** Stores user profiles, bookings, destinations, travel packages, invoices, merchant records, email audit logs (`bb_email_audit_logs`), referral records, and Olympus Pay transaction references.
* **Olympus Pay — Authoritative Financial Ledger:** Holds real electronic-money wallet balances, deposits, withdrawals, escrow custody, and settlements. Beyond Borders never fabricates or alters authoritative balances locally.

### How Database Migrations Run on GCP
Because Cloud Run web containers are stateless and short-lived, schema changes do **not** run inside web requests. Instead, we use a dedicated **Cloud Run Job**:
* **Job Name:** `bb-staging-migrate`
* **What it runs:** `php artisan migrate --force && php artisan db:seed --class=BeyondBordersBrandingSeeder --force`
* **How it connects:** Uses the exact same Docker image, Secret Manager secrets, and Cloud SQL Auth Proxy socket as the live web service, runs once to completion, and exits cleanly.

---

## 3. Where Docker & CI/CD Actually Live

You do **not** need Docker Desktop running on your Mac to build or deploy to GCP. Everything in the cloud build & deployment lifecycle lives inside **GitHub + Google Cloud (`africa-south1`)**:

| Component | Where It Lives | Purpose |
|---|---|---|
| **Source Code & `Dockerfile`** | GitHub (`https://github.com/Kmoloi927/beyondbordersite.com`) | Single source of truth for Laravel code, Blade templates, CSS, brand assets, `Dockerfile`, `.gcloudignore`, and `cloudbuild.yaml`. |
| **Docker Image Builder (CI)** | **Google Cloud Build** (`africa-south1`) | Pulls your code, runs multi-stage Docker build (Stage 1: Node 20 Vite asset build; Stage 2: PHP 8.2-FPM + Nginx + Composer `--no-dev`), and packages an immutable container image in the cloud. |
| **Docker Image Storage** | **Google Artifact Registry** (`africa-south1-docker.pkg.dev/project-34d71bda-4ed2-45f8-835/beyond-borders/app:<git-sha>`) | Private Docker registry storing every versioned build tagged by its Git commit SHA (e.g. `app:93d54e7`). |
| **Live Runtime (CD)** | **Google Cloud Run** (`beyond-borders-pwa-staging`) | Runs the exact container image from Artifact Registry, serves HTTPS traffic, scales automatically, and keeps every previous revision ready for 1-click rollback. |
| **Secrets Vault** | **Google Secret Manager** (`africa-south1`) | Stores `bb-staging-app-key`, `bb-staging-db-password`, `bb-staging-mail-password`, and Olympus Pay API/webhook keys. |

---

## 4. Step-by-Step Update Process with Git

Whenever you (or the team) update code, UI, pages, or database migrations, follow this exact workflow:

### Step 1 — Make Changes & Commit to GitHub
```bash
cd /Users/geraldmashonga/devops/Websites/beyond-borders-pwa

# Review modified files
git status

# Stage and commit with a clear message
git add .
git commit -m "feat(pwa): describe your change clearly"

# Push to GitHub (main branch)
git push origin main
```

### Step 2 — Build & Push the New Docker Image to Artifact Registry
```bash
export PATH="$HOME/google-cloud-sdk/bin:$PATH"
SHORT_SHA=$(git rev-parse --short HEAD)
PROJECT="project-34d71bda-4ed2-45f8-835"
REGION="africa-south1"
IMAGE="africa-south1-docker.pkg.dev/$PROJECT/beyond-borders/app:$SHORT_SHA"

gcloud builds submit --project="$PROJECT" --region="$REGION" --tag="$IMAGE" .
```

### Step 3 — Run Database Migrations (Only if New Migrations/Seeders Were Added)
```bash
gcloud run jobs update bb-staging-migrate \
  --project="$PROJECT" --region="$REGION" --image="$IMAGE"

gcloud run jobs execute bb-staging-migrate \
  --project="$PROJECT" --region="$REGION" --wait
```

### Step 4 — Deploy the New Image to Cloud Run Staging (Zero-Downtime)
```bash
gcloud run services update beyond-borders-pwa-staging \
  --project="$PROJECT" --region="$REGION" --image="$IMAGE"
```
Cloud Run starts the new revision, verifies it responds on port `8080`, and atomically shifts 100% of HTTPS traffic to it.

### Step 5 — Instant Rollback (If Anything Ever Goes Wrong)
Every previous deployment is preserved as an immutable revision. To roll back in under 10 seconds:
```bash
# List recent revisions
gcloud run revisions list \
  --service=beyond-borders-pwa-staging \
  --project=project-34d71bda-4ed2-45f8-835 \
  --region=africa-south1

# Route 100% of traffic back to the last known good revision
gcloud run services update-traffic beyond-borders-pwa-staging \
  --to-revisions=<PREVIOUS_REVISION_NAME>=100 \
  --project=project-34d71bda-4ed2-45f8-835 \
  --region=africa-south1
```

---

## 5. Notes on Media Uploads & Email Hosting

* **Sitewide Brand & Seeded Images:** Stored in `public/uploads/{brand,home,custom-images,website-images}`, tracked in Git, and baked directly into every Cloud Run container image via `.gcloudignore`.
* **Runtime Uploads (Super Admin / Merchant Invoices):** Because Cloud Run containers are stateless (their local filesystem resets when a container scales down or redeploys), production runtime uploads (invoices, eKYC refs, newly uploaded Super Admin media) are targeted for your dedicated GCS buckets (`bb-public-media-staging` and `bb-private-docs-staging`).
* **Email Hosting:** Your existing mail server continues hosting `info@`, `sales@`, `operations@`, `support@`, and `admin@beyondbordersite.com`. Laravel sends transactional compliance emails from Cloud Run over authenticated TLS SMTP using `bb-staging-mail-password` in Secret Manager.

---

## 6. Monthly Cost Projections & Active Budget Alerts (`africa-south1`)

### Active GCP Billing Budget Alert
* **Billing Account:** `01F60F-DB5B6F-0D6588` (scoped to `project-34d71bda-4ed2-45f8-835` / `68111330043`)
* **Budget ID:** `34b437ea-23d7-427e-b56b-25d1e9be6019`
* **Monthly Cap:** **$150 USD / month**
* **Alert Triggers:** **50% ($75)**, **75% ($112.50)**, **90% ($135)**, **100% ($150)** actual spend, plus **100% forecasted spend**

### Optimized Staging Monthly Cost Estimate vs. $300 GCP Credits
| GCP Service | Optimized Staging Spec | Est. Monthly Cost (USD) |
|---|---|---:|
| **Cloud SQL MySQL 8** | `db-g1-small` (shared vCPU, 1.7 GB RAM, 20 GB PD-SSD, Zonal, 14-day backups) | $30 – $35 |
| **Cloud NAT + Static IP** | `bb-staging-nat` + Static IP `34.35.68.92` (Olympus Pay allowlist) | $35 – $40 |
| **Cloud Run** | `beyond-borders-pwa-staging` (1 vCPU, 1 GiB RAM, `min=0`, `max=5`) | $0 – $5 |
| **Artifact Registry** | `beyond-borders` repo with automated cleanup policy (keeps latest 5 images) | ~$0.50 |
| **Cloud Build** | 120 free build-minutes/day | $0 |
| **Secret Manager, GCS & Logs** | 6 secrets, 2 buckets, <50 GiB Cloud Logging | $1 – $3 |
| **TOTAL (Optimized Staging)** | | **~$67 – $84 / month** |
| **$300 GCP Credit Runway** | | **~3.5 – 4.5 months** |

*(Downsizing Cloud SQL from `db-custom-2-7680` to `db-g1-small` saves ~$95/month during staging without losing any data or private-VPC security controls.)*

---

## 7. Cost-Effective Regional Scaling Plan (Botswana → SADC → Pan-Africa & Dubai)

Because **`africa-south1` (Johannesburg)** sits ~15–25 ms from Gaborone and serves all of SADC cleanly, Beyond Borders scales **vertically + with global edge caching first** before adding multi-region compute (avoiding premature multi-region database replication costs):

| Growth Stage | Target Footprint & Load | Infrastructure Configuration | Est. Monthly Cost (USD) |
|---|---|---|---:|
| **Stage 1: Staging & Pilot** *(Active)* | 0 – 2,000 MAU (Botswana) | `africa-south1` · Cloud Run `min=0, max=5` · Cloud SQL `db-g1-small` (Zonal) · Cloud NAT (`34.35.68.92`) · Artifact Registry 5-image retention | **$65 – $85** |
| **Stage 2: Production Launch** | 2,000 – 25,000 MAU (Botswana, SA, SADC) | `africa-south1` · Cloud Run `min=1, max=15` (zero cold starts) · Cloud SQL `db-custom-2-7680` **Regional HA** + PITR backups · **Global HTTPS Load Balancer + Cloud CDN + Cloud Armor WAF** (caches PWA assets at Johannesburg, Cape Town, Nairobi & Dubai edge PoPs — cuts Cloud Run hits by ~70%) | **$240 – $340** *(within $200–$400 target)* |
| **Stage 3: Regional Growth** | 25,000 – 150,000 MAU (SADC + East Africa + Dubai corridor) | Single primary Cloud SQL in `africa-south1` + 1 **Read Replica** for dashboards/reconciliation · **Cloud Memorystore (Redis)** for Laravel sessions/cache/queues · Media uploads served from GCS + Cloud CDN | **$450 – $700** |
| **Stage 4: Multi-Region Scale** | 150,000+ MAU (Pan-Africa + International) | Add second stateless Cloud Run service in `me-central1` (Doha) or `europe-west1` behind the same Global Load Balancer + Cloud Armor to route international travelers to the nearest compute node while preserving single-ledger integrity | **$800 – $1,300+** |

