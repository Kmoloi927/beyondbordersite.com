<?php

namespace App\Services\FinancialGateway;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Olympus Pay API v1 Client (Ref: OLP / 2026 / 1450, Version 2026-11-20).
 *
 * - Base URL: https://merchant.olympuspay.co/api/v1 (sandbox via olp_test_*, live via olp_live_*)
 * - Auth: Authorization: Bearer <key>
 * - Version pin: Olympus-Version: 2026-11-20
 * - Logs X-Request-Id on errors without logging secrets or PII.
 */
class OlympusPayGateway implements WalletProviderInterface
{
    private function client(?string $idempotencyKey = null, bool $useMirrorKey = false): PendingRequest
    {
        if (!config('olympus_pay.enabled')) {
            throw new RuntimeException('Olympus Pay integration is disabled (OLYMPUS_PAY_ENABLED=false).');
        }

        $apiKey = $useMirrorKey
            ? (string) config('olympus_pay.mirror_key')
            : (string) config('olympus_pay.api_key');

        if ($apiKey === '') {
            throw new RuntimeException('Olympus Pay API key is not configured.');
        }

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Olympus-Version' => (string) config('olympus_pay.api_version', '2026-11-20'),
        ];

        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }

        return Http::baseUrl((string) config('olympus_pay.base_url'))
            ->withToken($apiKey)
            ->withHeaders($headers)
            ->timeout((int) config('olympus_pay.timeout_seconds', 15));
    }

    private function handleResponse(Response $response, string $operation): array
    {
        $requestId = $response->header('X-Request-Id') ?: ($response->json('request_id') ?? 'unknown');

        if ($response->header('Deprecation') === 'true') {
            Log::warning('Olympus Pay API deprecation notice', [
                'operation' => $operation,
                'sunset' => $response->header('Sunset'),
                'latest_version' => $response->header('Olympus-Latest-Version'),
                'request_id' => $requestId,
            ]);
        }

        if ($response->failed()) {
            Log::error('Olympus Pay API error', [
                'operation' => $operation,
                'status' => $response->status(),
                'code' => $response->json('code'),
                'reason' => $response->json('reason'),
                'retry_after' => $response->header('Retry-After'),
                'request_id' => $requestId,
            ]);
            $response->throw();
        }

        $data = $response->json();
        return is_array($data) ? array_merge($data, ['_http_status' => $response->status(), '_request_id' => $requestId]) : ['_http_status' => $response->status(), '_request_id' => $requestId];
    }

    public function createPaymentLink(array $payload, ?string $idempotencyKey = null): array
    {
        // Spec: POST /payment-links takes amount in MAJOR units (decimals)
        if (isset($payload['amount_minor'])) {
            $payload['amount'] = round(((int) $payload['amount_minor']) / 100, 2);
            unset($payload['amount_minor']);
        }
        if ($idempotencyKey !== null && empty($payload['idempotencyKey'])) {
            $payload['idempotencyKey'] = $idempotencyKey;
        }

        return $this->handleResponse(
            $this->client($idempotencyKey)->post('/payment-links', $payload),
            'createPaymentLink'
        );
    }

    public function getPaymentLink(string $linkId): array
    {
        return $this->handleResponse(
            $this->client()->get("/payment-links/{$linkId}"),
            'getPaymentLink'
        );
    }

    public function closePaymentLink(string $linkId): array
    {
        return $this->handleResponse(
            $this->client()->post("/payment-links/{$linkId}/close"),
            'closePaymentLink'
        );
    }

    public function createQrCode(array $payload): array
    {
        // Spec: POST /qr-codes takes amount in MINOR units (integer)
        return $this->handleResponse(
            $this->client()->post('/qr-codes', $payload),
            'createQrCode'
        );
    }

    public function listPayments(array $filters = []): array
    {
        return $this->handleResponse(
            $this->client()->get('/payments', $filters),
            'listPayments'
        );
    }

    public function getPayment(string $paymentId): array
    {
        return $this->handleResponse(
            $this->client()->get("/payments/{$paymentId}"),
            'getPayment'
        );
    }

    public function cancelPayment(string $paymentId): array
    {
        return $this->handleResponse(
            $this->client()->post("/payments/{$paymentId}/cancel"),
            'cancelPayment'
        );
    }

    public function refundPayment(string $paymentId, ?int $amountMinor, string $idempotencyKey): array
    {
        // Empty body = full refund (refunds:create_full); { amount: minorUnits } = partial refund
        $body = $amountMinor !== null ? ['amount' => $amountMinor] : [];

        return $this->handleResponse(
            $this->client($idempotencyKey)->post("/payments/{$paymentId}/refund", $body),
            'refundPayment'
        );
    }

    public function listRefunds(string $paymentId): array
    {
        return $this->handleResponse(
            $this->client()->get("/payments/{$paymentId}/refunds"),
            'listRefunds'
        );
    }

    public function createSplitRecipient(array $payload): array
    {
        return $this->handleResponse(
            $this->client()->post('/split-recipients', $payload),
            'createSplitRecipient'
        );
    }

    public function listSplitRecipients(): array
    {
        return $this->handleResponse(
            $this->client()->get('/split-recipients'),
            'listSplitRecipients'
        );
    }

    public function updateSplitRecipient(string $recipientId, array $payload): array
    {
        return $this->handleResponse(
            $this->client()->patch("/split-recipients/{$recipientId}", $payload),
            'updateSplitRecipient'
        );
    }

    public function getSettlements(string $fromDate, string $toDate, ?string $splitRecipientId = null): array
    {
        $query = array_filter([
            'from' => $fromDate,
            'to' => $toDate,
            'splitRecipientId' => $splitRecipientId,
        ]);

        return $this->handleResponse(
            $this->client()->get('/settlements', $query),
            'getSettlements'
        );
    }

    public function createPayout(int $amountMinor, string $currency, string $destinationType, string $idempotencyKey, ?array $bankDetails = null): array
    {
        // Spec: POST /payouts takes amount in MAJOR units (decimals), live keys only
        $payload = [
            'amount' => round($amountMinor / 100, 2),
            'currency' => strtoupper($currency),
            'destinationType' => $destinationType,
        ];
        if ($bankDetails !== null) {
            $payload['bankDetails'] = $bankDetails;
        }

        return $this->handleResponse(
            $this->client($idempotencyKey)->post('/payouts', $payload),
            'createPayout'
        );
    }

    public function getPayout(string $payoutId): array
    {
        return $this->handleResponse(
            $this->client()->get("/payouts/{$payoutId}"),
            'getPayout'
        );
    }

    public function cancelPayout(string $payoutId): array
    {
        return $this->handleResponse(
            $this->client()->post("/payouts/{$payoutId}/cancel"),
            'cancelPayout'
        );
    }

    public function getAccount(): array
    {
        return $this->handleResponse(
            $this->client()->get('/account'),
            'getAccount'
        );
    }

    public function startAccountVerification(): array
    {
        return $this->handleResponse(
            $this->client()->post('/account/verification'),
            'startAccountVerification'
        );
    }

    public function openWallet(string $externalReference, string $holderType, string $holderName, string $currency = 'BWP', ?string $sandboxScenario = null): array
    {
        $payload = [
            'externalReference' => $externalReference,
            'holderType' => $holderType,
            'holderName' => $holderName,
            'currency' => strtoupper($currency),
        ];
        if ($sandboxScenario !== null) {
            $payload['scenario'] = $sandboxScenario;
        }

        return $this->handleResponse(
            $this->client()->post('/wallets', $payload),
            'openWallet'
        );
    }

    public function listWallets(array $filters = []): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get('/wallets', $filters),
            'listWallets'
        );
    }

    public function getWallet(string $walletId): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get("/wallets/{$walletId}"),
            'getWallet'
        );
    }

    public function getWalletEntries(string $walletId, array $filters = []): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get("/wallets/{$walletId}/entries", $filters),
            'getWalletEntries'
        );
    }

    public function listWalletTransactions(array $filters = []): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get('/wallet-transactions', $filters),
            'listWalletTransactions'
        );
    }

    public function fundWallet(string $walletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array
    {
        $payload = array_filter([
            'amount' => $amountMinor,
            'currency' => strtoupper($currency),
            'reference' => $reference,
        ], fn ($v) => $v !== null);

        return $this->handleResponse(
            $this->client($idempotencyKey)->post("/wallets/{$walletId}/fund", $payload),
            'fundWallet'
        );
    }

    public function withdrawWallet(string $walletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array
    {
        $payload = array_filter([
            'amount' => $amountMinor,
            'currency' => strtoupper($currency),
            'reference' => $reference,
        ], fn ($v) => $v !== null);

        return $this->handleResponse(
            $this->client($idempotencyKey)->post("/wallets/{$walletId}/withdraw", $payload),
            'withdrawWallet'
        );
    }

    public function transferBetweenWallets(string $fromWalletId, string $toWalletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array
    {
        $payload = array_filter([
            'fromWalletId' => $fromWalletId,
            'toWalletId' => $toWalletId,
            'amount' => $amountMinor,
            'currency' => strtoupper($currency),
            'reference' => $reference,
        ], fn ($v) => $v !== null);

        return $this->handleResponse(
            $this->client($idempotencyKey)->post('/wallet-transfers', $payload),
            'transferBetweenWallets'
        );
    }

    public function getBalances(): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get('/balances'),
            'getBalances'
        );
    }

    public function getLedgerEntries(array $filters = []): array
    {
        return $this->handleResponse(
            $this->client(null, true)->get('/ledger/entries', $filters),
            'getLedgerEntries'
        );
    }

    /**
     * Verifies X-Olympus-Signature per OLP/2026/1450:
     * lowercase hex HMAC-SHA256 of "{X-Olympus-Timestamp}.{rawBody}" with whsec_...
     * and rejects timestamps older/newer than 300 seconds (5 minutes).
     */
    public function verifyWebhookSignature(string $rawPayload, string $timestampHeader, string $signatureHeader, ?int $now = null, ?string $secretOverride = null): bool
    {
        $secret = $secretOverride ?? (string) config('olympus_pay.webhook_secret', '');
        $ts = trim($timestampHeader);
        $sig = strtolower(trim($signatureHeader));

        if ($secret === '' || $ts === '' || !ctype_digit($ts) || $sig === '') {
            return false;
        }

        $currentTime = $now ?? time();
        $tolerance = (int) config('olympus_pay.webhook_tolerance_seconds', 300);
        if (abs($currentTime - (int) $ts) > $tolerance) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$ts}.{$rawPayload}", $secret);

        return hash_equals($expected, $sig);
    }
}
