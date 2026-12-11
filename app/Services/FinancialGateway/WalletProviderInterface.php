<?php

namespace App\Services\FinancialGateway;

/**
 * Contract for the Beyond Borders Financial Integration Gateway
 * backed by Olympus Pay API v1 (Ref: OLP / 2026 / 1450, Version 2026-11-20).
 *
 * Unit convention:
 * - All monetary amounts are minor-unit integers (e.g., 485000 = BWP 4,850.00),
 *   EXCEPT createPaymentLink() and createPayout() which convert to major-unit decimals
 *   for the Olympus Pay request body as required by the specification.
 */
interface WalletProviderInterface
{
    // Payment Links & QR Codes
    public function createPaymentLink(array $payload, ?string $idempotencyKey = null): array;
    public function getPaymentLink(string $linkId): array;
    public function closePaymentLink(string $linkId): array;
    public function createQrCode(array $payload): array;

    // Payments & Refunds
    public function listPayments(array $filters = []): array;
    public function getPayment(string $paymentId): array;
    public function cancelPayment(string $paymentId): array;
    public function refundPayment(string $paymentId, ?int $amountMinor, string $idempotencyKey): array;
    public function listRefunds(string $paymentId): array;

    // Split Recipients
    public function createSplitRecipient(array $payload): array;
    public function listSplitRecipients(): array;
    public function updateSplitRecipient(string $recipientId, array $payload): array;

    // Settlements & Payouts
    public function getSettlements(string $fromDate, string $toDate, ?string $splitRecipientId = null): array;
    public function createPayout(int $amountMinor, string $currency, string $destinationType, string $idempotencyKey, ?array $bankDetails = null): array;
    public function getPayout(string $payoutId): array;
    public function cancelPayout(string $payoutId): array;

    // Account & KYC
    public function getAccount(): array;
    public function startAccountVerification(): array;

    // Wallets (all minor-unit integers)
    public function openWallet(string $externalReference, string $holderType, string $holderName, string $currency = 'BWP', ?string $sandboxScenario = null): array;
    public function listWallets(array $filters = []): array;
    public function getWallet(string $walletId): array;
    public function getWalletEntries(string $walletId, array $filters = []): array;
    public function listWalletTransactions(array $filters = []): array;
    public function fundWallet(string $walletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array;
    public function withdrawWallet(string $walletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array;
    public function transferBetweenWallets(string $fromWalletId, string $toWalletId, int $amountMinor, string $currency, string $idempotencyKey, ?string $reference = null): array;

    // Mirror Sync (Read-Only Key)
    public function getBalances(): array;
    public function getLedgerEntries(array $filters = []): array;

    // Webhooks
    public function verifyWebhookSignature(string $rawPayload, string $timestampHeader, string $signatureHeader, ?int $now = null): bool;
}
