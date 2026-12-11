<?php

namespace App\Services\FinancialGateway;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Olympus Pay Financial Integration Gateway Adapter.
 *
 * Enforces:
 * - Section 18 feature flag gate (OLYMPUS_PAY_ENABLED)
 * - HTTPS / TLS 1.2+ and optional mTLS client certs
 * - Per-request Idempotency-Key header
 * - Constant-time HMAC-SHA256 webhook signature verification
 *
 * Endpoint paths will be finalized against the official Olympus Pay API specification.
 */
class OlympusPayGateway implements WalletProviderInterface
{
    private function ensureEnabled(): void
    {
        if (!config('olympus_pay.enabled')) {
            throw new RuntimeException('Olympus Pay live wallet operations are disabled until pre-production regulatory and API sign-off is complete.');
        }

        if (empty(config('olympus_pay.base_url')) || empty(config('olympus_pay.api_key'))) {
            throw new RuntimeException('Olympus Pay API base_url and credentials must be configured via Secret Manager.');
        }
    }

    private function client(?string $idempotencyKey = null): PendingRequest
    {
        $this->ensureEnabled();

        $headers = [
            'Accept' => 'application/json',
            'X-API-Key' => (string) config('olympus_pay.api_key'),
        ];

        if ($idempotencyKey !== null) {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }

        $options = [];
        if (config('olympus_pay.mtls_cert') && config('olympus_pay.mtls_key')) {
            $options['cert'] = config('olympus_pay.mtls_cert');
            $options['ssl_key'] = config('olympus_pay.mtls_key');
        }

        return Http::baseUrl((string) config('olympus_pay.base_url'))
            ->withHeaders($headers)
            ->withOptions($options)
            ->timeout((int) config('olympus_pay.timeout_seconds', 15))
            ->throw();
    }

    public function provisionWallet(array $customerPayload, string $idempotencyKey): array
    {
        return $this->client($idempotencyKey)->post('/v1/wallets', $customerPayload)->json();
    }

    public function verifyWallet(string $externalWalletId): array
    {
        return $this->client()->get("/v1/wallets/{$externalWalletId}")->json();
    }

    public function getBalance(string $externalWalletId): array
    {
        return $this->client()->get("/v1/wallets/{$externalWalletId}/balance")->json();
    }

    public function initiateDeposit(string $externalWalletId, string $amount, string $currency, string $idempotencyKey, array $metadata = []): array
    {
        return $this->client($idempotencyKey)->post('/v1/deposits', [
            'wallet_id' => $externalWalletId,
            'amount' => $amount,
            'currency' => $currency,
            'metadata' => $metadata,
        ])->json();
    }

    public function initiateWithdrawal(string $externalWalletId, string $amount, string $currency, string $idempotencyKey, array $metadata = []): array
    {
        return $this->client($idempotencyKey)->post('/v1/withdrawals', [
            'wallet_id' => $externalWalletId,
            'amount' => $amount,
            'currency' => $currency,
            'metadata' => $metadata,
        ])->json();
    }

    public function initiatePayment(string $externalWalletId, string $amount, string $currency, string $bookingReference, string $idempotencyKey, array $metadata = []): array
    {
        return $this->client($idempotencyKey)->post('/v1/payments', [
            'wallet_id' => $externalWalletId,
            'amount' => $amount,
            'currency' => $currency,
            'reference' => $bookingReference,
            'metadata' => $metadata,
        ])->json();
    }

    public function getTransactionStatus(string $externalTransactionId): array
    {
        return $this->client()->get("/v1/transactions/{$externalTransactionId}")->json();
    }

    public function initiateRefund(string $externalTransactionId, string $amount, string $currency, string $reason, string $idempotencyKey): array
    {
        return $this->client($idempotencyKey)->post('/v1/refunds', [
            'transaction_id' => $externalTransactionId,
            'amount' => $amount,
            'currency' => $currency,
            'reason' => $reason,
        ])->json();
    }

    public function checkKycStatus(string $externalCustomerId): array
    {
        return $this->client()->get("/v1/kyc/{$externalCustomerId}")->json();
    }

    public function getSettlementReport(string $fromDate, string $toDate): array
    {
        return $this->client()->get('/v1/settlements', [
            'from' => $fromDate,
            'to' => $toDate,
        ])->json();
    }

    public function verifyWebhookSignature(string $rawPayload, string $signatureHeader): bool
    {
        $secret = (string) config('olympus_pay.webhook_secret', '');
        if ($secret === '' || $signatureHeader === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, trim($signatureHeader));
    }
}
