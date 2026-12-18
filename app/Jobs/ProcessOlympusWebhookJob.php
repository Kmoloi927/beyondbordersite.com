<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\ComplianceMailService;
use App\Services\FinancialGateway\OlympusPayGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessOlympusWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public array $backoff = [10, 30, 120, 300];

    public function __construct(public string $eventKey)
    {
    }

    public function handle(OlympusPayGateway $gateway, ComplianceMailService $complianceMail): void
    {
        $row = DB::table('olympus_webhook_events')->where('event_key', $this->eventKey)->first();
        if (!$row || $row->processed_at !== null) {
            return;
        }

        $payload = json_decode($row->payload, true);
        if (!is_array($payload)) {
            return;
        }

        $type = (string) ($payload['type'] ?? $row->type);
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];

        match ($type) {
            'payment.succeeded', 'payment.failed' => $this->handlePaymentEvent($gateway, $complianceMail, $data),
            'payment.refunded' => $this->handleRefundEvent($complianceMail, $data),
            'payout.completed', 'payout.failed' => $this->handlePayoutEvent($complianceMail, $data),
            'wallet.created', 'wallet.status_changed' => $this->handleWalletEvent($gateway, $data),
            'wallet.transaction.posted' => $this->handleWalletMovementEvent($gateway, $data),
            default => Log::info('Acknowledged unhandled Olympus Pay webhook event type', ['type' => $type, 'event_key' => $this->eventKey]),
        };

        DB::table('olympus_webhook_events')
            ->where('event_key', $this->eventKey)
            ->update(['processed_at' => now()]);
    }

    private function handlePaymentEvent(OlympusPayGateway $gateway, ComplianceMailService $complianceMail, array $data): void
    {
        $paymentId = (string) ($data['id'] ?? '');
        if ($paymentId === '') {
            return;
        }

        // Spec: always perform targeted GET /payments/{id} before releasing value
        $payment = config('olympus_pay.enabled') ? $gateway->getPayment($paymentId) : $data;
        $status = (string) ($payment['status'] ?? $data['status'] ?? 'unknown');
        $amountMinor = (int) ($payment['amount'] ?? $data['amount'] ?? 0);
        $currency = strtoupper((string) ($payment['currency'] ?? $data['currency'] ?? 'BWP'));
        $linkId = $payment['payment_link_id'] ?? $data['payment_link_id'] ?? null;

        DB::table('olympus_mirror_payments')->updateOrInsert(
            ['source_id' => $paymentId],
            [
                'link_id' => $linkId,
                'status' => $status,
                'amount_minor' => $amountMinor,
                'currency' => $currency,
                'fee_minor' => (int) ($payment['fee_amount'] ?? $data['fee_amount'] ?? 0),
                'net_minor' => (int) ($payment['net_amount'] ?? $data['net_amount'] ?? 0),
                'refunded_minor' => (int) ($payment['refunded_amount'] ?? 0),
                'source_created_at' => isset($payment['created_at']) ? date('Y-m-d H:i:s', strtotime($payment['created_at'])) : now(),
                'raw' => json_encode($payment),
                'last_synced_at' => now(),
            ]
        );

        if ($status === 'succeeded' && $linkId) {
            $link = DB::table('olympus_links')->where('payment_link_id', $linkId)->first();
            if (!$link) {
                return;
            }

            if ((int) $link->amount_minor !== $amountMinor || strtoupper($link->currency) !== $currency) {
                Log::error('Olympus Pay payment amount/currency mismatch against olympus_links', [
                    'payment_id' => $paymentId,
                    'link_id' => $linkId,
                    'expected_minor' => $link->amount_minor,
                    'actual_minor' => $amountMinor,
                    'expected_currency' => $link->currency,
                    'actual_currency' => $currency,
                ]);
                $complianceMail->sendComplianceAlert(
                    $this->eventKey,
                    'Payment Amount / Currency Mismatch Detected',
                    'A settled payment did not match the expected operational link record and was held for manual reconciliation.',
                    [
                        'Payment Ref' => $paymentId,
                        'Link Ref' => (string) $linkId,
                        'Expected' => strtoupper($link->currency) . ' ' . number_format(((int) $link->amount_minor) / 100, 2),
                        'Received' => $currency . ' ' . number_format($amountMinor / 100, 2),
                    ]
                );
                return;
            }

            // Guard against rare double-payment on a link (setOnce semantics)
            $updated = DB::table('olympus_links')
                ->where('payment_link_id', $linkId)
                ->whereNull('confirmed_payment_id')
                ->update([
                    'confirmed_payment_id' => $paymentId,
                    'updated_at' => now(),
                ]);

            if ($updated === 0 && $link->confirmed_payment_id !== $paymentId) {
                Log::warning('Duplicate payment detected on already-confirmed olympus_link; manual/auto refund required', [
                    'link_id' => $linkId,
                    'confirmed_payment_id' => $link->confirmed_payment_id,
                    'duplicate_payment_id' => $paymentId,
                ]);
                $complianceMail->sendComplianceAlert(
                    $this->eventKey . ':dup',
                    'Duplicate Payment Detected on Confirmed Link',
                    'A second payment succeeded on an already-confirmed payment link. Review for refund processing.',
                    [
                        'Link Ref' => (string) $linkId,
                        'Original Payment' => (string) $link->confirmed_payment_id,
                        'Duplicate Payment' => $paymentId,
                    ]
                );
                return;
            }

            // Dispatch verified branded email receipt with hidden compliance BCC
            $member = !empty($link->user_id) ? User::find($link->user_id) : null;
            if ($member) {
                $complianceMail->sendDepositConfirmed($member, [
                    'event_id' => $this->eventKey,
                    'tx_ref' => $paymentId,
                    'currency' => $currency,
                    'amount_major' => $amountMinor / 100,
                    'wallet_mask' => 'Deposit Wallet',
                ]);
            }
        }
    }

    private function handleRefundEvent(ComplianceMailService $complianceMail, array $data): void
    {
        $paymentId = (string) ($data['id'] ?? $data['payment_id'] ?? '');
        $refundId = (string) ($data['refund_id'] ?? '');
        $refundAmountMinor = (int) ($data['refund_amount'] ?? 0);
        $currency = strtoupper((string) ($data['currency'] ?? 'BWP'));

        if ($refundId !== '' && $paymentId !== '') {
            DB::table('olympus_mirror_refunds')->updateOrInsert(
                ['id' => $refundId],
                [
                    'payment_id' => $paymentId,
                    'amount_minor' => $refundAmountMinor,
                    'currency' => $currency,
                    'status' => 'completed',
                    'fully_refunded' => (bool) ($data['fully_refunded'] ?? false),
                    'created_at_src' => $data['created_at'] ?? null,
                    'completed_at_src' => now()->toIso8601String(),
                    'last_synced_at' => now(),
                ]
            );
        }

        if ($paymentId !== '' && isset($data['refunded_amount'])) {
            DB::table('olympus_mirror_payments')
                ->where('source_id', $paymentId)
                ->update([
                    'refunded_minor' => (int) $data['refunded_amount'],
                    'status' => !empty($data['fully_refunded']) ? 'refunded' : 'partially_refunded',
                    'last_synced_at' => now(),
                ]);
        }

        if ($paymentId !== '') {
            $link = DB::table('olympus_links')->where('confirmed_payment_id', $paymentId)->first();
            $member = ($link && !empty($link->user_id)) ? User::find($link->user_id) : null;
            if ($member) {
                $complianceMail->sendRefundProcessed($member, [
                    'event_id' => $this->eventKey,
                    'refund_ref' => $refundId ?: $paymentId,
                    'currency' => $currency,
                    'amount_major' => $refundAmountMinor / 100,
                    'fully_refunded' => !empty($data['fully_refunded']),
                ]);
            }
        }
    }

    private function handlePayoutEvent(ComplianceMailService $complianceMail, array $data): void
    {
        $payoutId = (string) ($data['id'] ?? '');
        if ($payoutId === '') {
            return;
        }

        $status = (string) ($data['status'] ?? 'unknown');
        $amountMinor = (int) ($data['amount'] ?? 0);
        $currency = strtoupper((string) ($data['currency'] ?? 'BWP'));

        DB::table('olympus_mirror_payouts')->updateOrInsert(
            ['source_id' => $payoutId],
            [
                'status' => $status,
                'amount_minor' => $amountMinor,
                'currency' => $currency,
                'failure_reason' => $data['failure_reason'] ?? null,
                'raw' => json_encode($data),
                'last_synced_at' => now(),
            ]
        );

        // Update matching Beyond Borders Mobile Money disbursement ledger & notify member
        if (\Illuminate\Support\Facades\Schema::hasTable('bb_mobile_money_transfers')) {
            $mmTransfer = DB::table('bb_mobile_money_transfers')->where('olympus_payout_id', $payoutId)->first();
            if ($mmTransfer) {
                $mappedStatus = $status === 'completed' ? 'completed' : ($status === 'failed' ? 'failed' : 'processing');
                DB::table('bb_mobile_money_transfers')->where('id', $mmTransfer->id)->update([
                    'status' => $mappedStatus,
                    'failure_reason' => $data['failure_reason'] ?? null,
                    'completed_at' => $mappedStatus === 'completed' ? now() : null,
                    'updated_at' => now(),
                ]);

                if ($mappedStatus === 'completed') {
                    $member = User::find($mmTransfer->user_id);
                    if ($member) {
                        $complianceMail->sendMerchantPayoutSettled($member, [
                            'event_id' => $this->eventKey,
                            'payout_ref' => $mmTransfer->reference,
                            'currency' => $currency,
                            'amount_major' => $amountMinor / 100,
                        ]);
                    }
                }
            }
        }

        if ($status === 'failed') {
            $complianceMail->sendComplianceAlert(
                $this->eventKey . ':payout_failed',
                'Partner Payout Settlement Failed',
                'A merchant payout returned failed status and requires Operations review.',
                [
                    'Payout Ref' => $payoutId,
                    'Amount' => $currency . ' ' . number_format($amountMinor / 100, 2),
                    'Status' => $status,
                ]
            );
        }
    }

    private function handleWalletEvent(OlympusPayGateway $gateway, array $data): void
    {
        $walletId = (string) ($data['id'] ?? '');
        if ($walletId === '') {
            return;
        }

        $wallet = config('olympus_pay.enabled') ? $gateway->getWallet($walletId) : $data;

        DB::table('olympus_mirror_wallets')->updateOrInsert(
            ['id' => $walletId],
            [
                'external_reference' => (string) ($wallet['external_reference'] ?? $wallet['externalReference'] ?? ''),
                'holder_type' => (string) ($wallet['holder_type'] ?? $wallet['holderType'] ?? 'individual'),
                'currency' => strtoupper((string) ($wallet['currency'] ?? 'BWP')),
                'status' => (string) ($wallet['status'] ?? 'pending_approval'),
                'status_reason' => $wallet['status_reason'] ?? null,
                'balance_minor' => (int) ($wallet['balance'] ?? $wallet['balance_minor'] ?? 0),
                'per_transaction_limit' => isset($wallet['per_transaction_limit']) ? (int) $wallet['per_transaction_limit'] : null,
                'max_balance' => isset($wallet['max_balance']) ? (int) $wallet['max_balance'] : null,
                'last_synced_at' => now(),
            ]
        );
    }

    private function handleWalletMovementEvent(OlympusPayGateway $gateway, array $data): void
    {
        $movementId = (string) ($data['id'] ?? '');
        if ($movementId !== '') {
            DB::table('olympus_mirror_wallet_movements')->insertOrIgnore([
                'id' => $movementId,
                'kind' => (string) ($data['kind'] ?? $data['type'] ?? 'transaction'),
                'amount_minor' => (int) ($data['amount'] ?? 0),
                'currency' => strtoupper((string) ($data['currency'] ?? 'BWP')),
                'from_wallet_id' => $data['from_wallet_id'] ?? $data['wallet_id'] ?? null,
                'to_wallet_id' => $data['to_wallet_id'] ?? null,
                'reference' => $data['reference'] ?? null,
                'created_at_src' => $data['created_at'] ?? null,
            ]);
        }

        foreach (array_filter([$data['wallet_id'] ?? null, $data['from_wallet_id'] ?? null, $data['to_wallet_id'] ?? null]) as $wid) {
            $this->handleWalletEvent($gateway, ['id' => $wid]);
        }
    }
}
