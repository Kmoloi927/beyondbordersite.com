<?php

namespace App\Services\FinancialGateway;

/**
 * Logical operations contract between Beyond Borders (Operational Ledger)
 * and Olympus Pay (Authoritative Wallet Issuer & Financial Ledger).
 * Aligned with Document 1 (v1.0), Section 5.2.
 */
interface WalletProviderInterface
{
    public function provisionWallet(array $customerPayload, string $idempotencyKey): array;

    public function verifyWallet(string $externalWalletId): array;

    public function getBalance(string $externalWalletId): array;

    public function initiateDeposit(string $externalWalletId, string $amount, string $currency, string $idempotencyKey, array $metadata = []): array;

    public function initiateWithdrawal(string $externalWalletId, string $amount, string $currency, string $idempotencyKey, array $metadata = []): array;

    public function initiatePayment(string $externalWalletId, string $amount, string $currency, string $bookingReference, string $idempotencyKey, array $metadata = []): array;

    public function getTransactionStatus(string $externalTransactionId): array;

    public function initiateRefund(string $externalTransactionId, string $amount, string $currency, string $reason, string $idempotencyKey): array;

    public function checkKycStatus(string $externalCustomerId): array;

    public function getSettlementReport(string $fromDate, string $toDate): array;

    public function verifyWebhookSignature(string $rawPayload, string $signatureHeader): bool;
}
