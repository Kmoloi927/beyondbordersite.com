#!/usr/bin/env bash
# ==============================================================================
# Beyond Borders Travel Agency — Phase 2 GCP Staging Provisioning (africa-south1)
# Strictly owned & administered by Beyond Borders PTY LTD.
# Olympus Pay receives ZERO IAM, Cloud SQL, Artifact Registry, or Cloud Build access.
# ==============================================================================
set -euo pipefail

PROJECT_ID="${1:-${GCP_PROJECT_ID:-}}"
REGION="${GCP_REGION:-africa-south1}"
ENV_NAME="${GCP_ENV:-staging}"

if [[ -z "$PROJECT_ID" ]]; then
  echo "Usage: $0 <GCP_PROJECT_ID>"
  echo "Example: $0 beyond-borders-staging-2026"
  exit 1
fi

VPC_NAME="bb-${ENV_NAME}-vpc"
SUBNET_NAME="bb-${ENV_NAME}-subnet"
ROUTER_NAME="bb-${ENV_NAME}-router"
NAT_NAME="bb-${ENV_NAME}-nat"
NAT_IP_NAME="bb-${ENV_NAME}-outbound-ip"
SQL_INSTANCE="bb-${ENV_NAME}-mysql"
DB_NAME="beyond_borders_db"
DB_USER="bb_app_user"
REDIS_INSTANCE="bb-${ENV_NAME}-redis"
REPO_NAME="beyond-borders"
SERVICE_NAME="beyond-borders-pwa-${ENV_NAME}"
SA_NAME="bb-cloudrun-${ENV_NAME}"
SA_EMAIL="${SA_NAME}@${PROJECT_ID}.iam.gserviceaccount.com"
PRIVATE_BUCKET="${PROJECT_ID}-bb-private-docs-${ENV_NAME}"
PUBLIC_BUCKET="${PROJECT_ID}-bb-public-media-${ENV_NAME}"

echo "==> Setting active GCP project: ${PROJECT_ID} (${REGION})"
gcloud config set project "$PROJECT_ID"
gcloud config set run/region "$REGION"

echo "==> 1. Enabling required GCP APIs..."
gcloud services enable \
  run.googleapis.com \
  sqladmin.googleapis.com \
  redis.googleapis.com \
  secretmanager.googleapis.com \
  artifactregistry.googleapis.com \
  cloudbuild.googleapis.com \
  compute.googleapis.com \
  servicenetworking.googleapis.com \
  vpcaccess.googleapis.com \
  cloudkms.googleapis.com \
  logging.googleapis.com \
  monitoring.googleapis.com

echo "==> 2. Creating dedicated least-privilege Cloud Run Service Account..."
gcloud iam service-accounts describe "$SA_EMAIL" >/dev/null 2>&1 || \
  gcloud iam service-accounts create "$SA_NAME" \
    --display-name="Beyond Borders Cloud Run (${ENV_NAME})"

for role in \
  roles/cloudsql.client \
  roles/secretmanager.secretAccessor \
  roles/storage.objectAdmin \
  roles/logging.logWriter \
  roles/monitoring.metricWriter; do
  gcloud projects add-iam-policy-binding "$PROJECT_ID" \
    --member="serviceAccount:${SA_EMAIL}" \
    --role="$role" >/dev/null
done

echo "==> 3. Creating VPC, Subnet & Static Cloud NAT Outbound IP (for Olympus Pay Allowlisting)..."
gcloud compute networks describe "$VPC_NAME" >/dev/null 2>&1 || \
  gcloud compute networks create "$VPC_NAME" --subnet-mode=custom

gcloud compute networks subnets describe "$SUBNET_NAME" --region="$REGION" >/dev/null 2>&1 || \
  gcloud compute networks subnets create "$SUBNET_NAME" \
    --network="$VPC_NAME" \
    --region="$REGION" \
    --range="10.20.0.0/20" \
    --enable-private-ip-google-access

gcloud compute addresses describe "$NAT_IP_NAME" --region="$REGION" >/dev/null 2>&1 || \
  gcloud compute addresses create "$NAT_IP_NAME" --region="$REGION"

gcloud compute routers describe "$ROUTER_NAME" --region="$REGION" >/dev/null 2>&1 || \
  gcloud compute routers create "$ROUTER_NAME" --network="$VPC_NAME" --region="$REGION"

gcloud compute routers nats describe "$NAT_NAME" --router="$ROUTER_NAME" --region="$REGION" >/dev/null 2>&1 || \
  gcloud compute routers nats create "$NAT_NAME" \
    --router="$ROUTER_NAME" \
    --region="$REGION" \
    --nat-all-subnet-ip-ranges \
    --nat-external-ip-pool="$NAT_IP_NAME"

STATIC_IP=$(gcloud compute addresses describe "$NAT_IP_NAME" --region="$REGION" --format="value(address)")
echo "    -> Static Outbound IP (provide to Olympus Pay for API allowlisting): ${STATIC_IP}"

echo "==> 4. Creating Artifact Registry repository (${REGION})..."
gcloud artifacts repositories describe "$REPO_NAME" --location="$REGION" >/dev/null 2>&1 || \
  gcloud artifacts repositories create "$REPO_NAME" \
    --repository-format=docker \
    --location="$REGION" \
    --description="Beyond Borders Travel Agency PWA container images"

echo "==> 5. Creating Cloud Storage Buckets (Private Docs + Public Media)..."
gcloud storage buckets describe "gs://${PRIVATE_BUCKET}" >/dev/null 2>&1 || \
  gcloud storage buckets create "gs://${PRIVATE_BUCKET}" \
    --location="$REGION" \
    --uniform-bucket-level-access \
    --public-access-prevention

gcloud storage buckets describe "gs://${PUBLIC_BUCKET}" >/dev/null 2>&1 || \
  gcloud storage buckets create "gs://${PUBLIC_BUCKET}" \
    --location="$REGION" \
    --uniform-bucket-level-access

echo "==> 6. Provisioning Cloud SQL for MySQL 8 (Encrypted + Automated Daily Backups)..."
if ! gcloud sql instances describe "$SQL_INSTANCE" >/dev/null 2>&1; then
  gcloud sql instances create "$SQL_INSTANCE" \
    --database-version=MYSQL_8_0 \
    --tier=db-custom-2-7680 \
    --region="$REGION" \
    --storage-type=SSD \
    --storage-size=20GB \
    --storage-auto-increase \
    --backup-start-time="02:00" \
    --retained-backups-count=14 \
    --enable-bin-log \
    --require-ssl
fi

gcloud sql databases describe "$DB_NAME" --instance="$SQL_INSTANCE" >/dev/null 2>&1 || \
  gcloud sql databases create "$DB_NAME" --instance="$SQL_INSTANCE" --charset=utf8mb4 --collation=utf8mb4_unicode_ci

echo "==> 7. Creating Secret Manager Placeholders (populate values manually — never commit secrets)..."
for secret in \
  "bb-${ENV_NAME}-app-key" \
  "bb-${ENV_NAME}-db-password" \
  "bb-${ENV_NAME}-olympus-api-key" \
  "bb-${ENV_NAME}-olympus-mirror-key" \
  "bb-${ENV_NAME}-olympus-webhook-secret" \
  "bb-${ENV_NAME}-mail-password"; do
  gcloud secrets describe "$secret" >/dev/null 2>&1 || \
    gcloud secrets create "$secret" --replication-policy="user-managed" --locations="$REGION"
done

echo ""
echo "=============================================================================="
echo "Phase 2 GCP Staging Infrastructure Provisioned Successfully!"
echo "  Project:            ${PROJECT_ID}"
echo "  Region:             ${REGION}"
echo "  Static Outbound IP: ${STATIC_IP}"
echo "  Artifact Registry:  ${REGION}-docker.pkg.dev/${PROJECT_ID}/${REPO_NAME}/app"
echo "  Cloud SQL Instance: ${SQL_INSTANCE}"
echo "  Cloud Run SA:       ${SA_EMAIL}"
echo "  Private Docs GCS:   gs://${PRIVATE_BUCKET}"
echo "  Public Media GCS:   gs://${PUBLIC_BUCKET}"
echo "=============================================================================="
echo "Next: Populate secrets in Secret Manager and run Cloud Build via cloudbuild.yaml."
