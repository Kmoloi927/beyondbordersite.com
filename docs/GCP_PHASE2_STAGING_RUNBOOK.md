# Beyond Borders Travel Agency — Phase 2: GCP Staging Deployment Runbook (`africa-south1`)

This runbook guides the transition from verified local Docker development to **Google Cloud Platform (GCP) Staging** in **Johannesburg, South Africa (`africa-south1`)**, adhering strictly to our approved Architecture Plan and `AGENTS.md`.

---

## 1. Prerequisites on Your Workstation
1. **Install Google Cloud CLI (`gcloud`)**:
   ```bash
   brew install --cask google-cloud-sdk
   ```
2. **Authenticate & Select Beyond Borders GCP Project**:
   ```bash
   gcloud auth login
   gcloud projects list
   gcloud config set project <YOUR_GCP_PROJECT_ID>
   ```
3. Ensure the GCP billing account is linked to `<YOUR_GCP_PROJECT_ID>` (the `$300` new-account GCP credits cover initial staging & onboarding infrastructure).

---

## 2. Provision Staging Infrastructure (`africa-south1`)
Run the idempotent provisioning script included in this repository:
```bash
chmod +x scripts/gcp/provision_staging.sh
./scripts/gcp/provision_staging.sh <YOUR_GCP_PROJECT_ID>
```
This creates:
- **Dedicated Cloud Run Service Account** (`bb-cloudrun-staging@...`) with least-privilege IAM roles.
- **VPC + Subnet + Cloud NAT Static Outbound IP** (record the printed static IP and share it with Olympus Pay for API allowlisting).
- **Artifact Registry** (`africa-south1-docker.pkg.dev/<PROJECT_ID>/beyond-borders/app`).
- **Cloud SQL MySQL 8** (`bb-staging-mysql`) with SSL enforcement, SSD auto-increase, binary logging, and 14-day automated backups.
- **Two Cloud Storage Buckets**: private (`bb-private-docs-staging`, public-access-prevention enforced for merchant invoices & compliance records) and public (`bb-public-media-staging`).
- **Secret Manager Containers** pinned to `africa-south1`.

---

## 3. Populate Staging Secrets in Secret Manager
Never commit secrets to Git or Docker images. Add each secret version directly via CLI or GCP Console:
```bash
printf '%s' "base64:$(openssl rand -base64 32)" | gcloud secrets versions add bb-staging-app-key --data-file=-
printf '%s' "<STRONG_DB_PASSWORD>"             | gcloud secrets versions add bb-staging-db-password --data-file=-
printf '%s' "olp_test_..."                     | gcloud secrets versions add bb-staging-olympus-api-key --data-file=-
printf '%s' "olp_test_..."                     | gcloud secrets versions add bb-staging-olympus-mirror-key --data-file=-
printf '%s' "<OLYMPUS_SANDBOX_WEBHOOK_SECRET>" | gcloud secrets versions add bb-staging-olympus-webhook-secret --data-file=-
printf '%s' "<SMTP_RELAY_PASSWORD>"            | gcloud secrets versions add bb-staging-mail-password --data-file=-
```

---

## 4. Build, Push & Deploy Staging Container via Cloud Build
Submit the first staging build using `cloudbuild.yaml`:
```bash
gcloud builds submit \
  --config=cloudbuild.yaml \
  --substitutions=_REGION=africa-south1,_SERVICE=beyond-borders-pwa-staging,_REPOSITORY=beyond-borders,_IMAGE_NAME=app,SHORT_SHA=$(git rev-parse --short HEAD) \
  .
```
Then connect your GitHub repository (`https://github.com/Kmoloi927/beyondbordersite.com`) in **GCP Cloud Build → Triggers** so pushes to `staging` (or tagged releases) deploy automatically, while **Production (`main`)** requires manual approval.

---

## 5. Post-Deploy Verification Checklist (Staging)
- [ ] Run migrations & seeder via Cloud Run Job (`php artisan migrate --force && php artisan db:seed --class=BeyondBordersBrandingSeeder`).
- [ ] Create Super Admin via CLI (`php artisan beyondborders:create-admin`).
- [ ] Register Staging Webhook URL (`https://<STAGING_DOMAIN>/api/webhooks/olympus`) in Olympus Pay Sandbox.
- [ ] Verify Cloud Armor WAF passes raw JSON body unmodified on `POST /api/webhooks/olympus` (required for HMAC-SHA256 signature verification).
- [ ] Run full 8-stage Olympus Pay Sandbox test (Deposit Link → Webhook → Funding Hold Check → Wallet Fund → Booking → Check-In QR → Merchant Payout → Refund & Referral Clawback).
- [ ] Verify branded compliance emails deliver with SPF, DKIM, and DMARC (`p=reject`) to `info@`, `sales@`, `operations@`, `support@`, and `admin@beyondbordersite.com`.
- [ ] **Section 18 Production Gate**: Keep `OLYMPUS_PAY_ENABLED=false` in Production until all Bank of Botswana safeguarding, contractual, and sandbox sign-offs are formally approved.
