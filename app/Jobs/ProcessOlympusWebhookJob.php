<?php

namespace App\Jobs;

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

    public function handle(OlympusPayGateway $gateway): void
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
            'payment.succeeded', 'payment.failed' => $this->handlePaymentEvent($gateway, $data),
            'payment.refunded' => $this->handleRefundEvent($data),
            'payout.completed', 'payout.failed' => $this->handlePayoutEvent($data),
            'wallet.created', 'wallet.status_changed' => $this->handleWalletEvent($gateway, $data),
            'wallet.transaction.posted' => $this->handleWalletMovementEvent($gateway, $data),
            default => Log::info('Acknowledged unhandled Olympus Pay webhook event type', ['type' => $type, 'event_key' => $this->eventKey]),
        };

        DB::table('olympus_webhook_events')
            ->where('event_key', $this->eventKey)
            ->update(['processed_at' => now()]);
    }

    private function handlePaymentEvent(OlympusPayGateway $gateway, array $data): void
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
            }
        }
    }

    private function handleRefundEvent(array $data): void
    {
        $paymentId = (string) ($data['id'] ?? $data['payment_id'] ?? '');
        $refundId = (string) ($data['refund_id'] ?? '');

        if ($refundId !== '' && $paymentId !== '') {
            DB::table('olympus_mirror_refunds')->updateOrInsert(
                ['id' => $refundId],
                [
                    'payment_id' => $paymentId,
                    'amount_minor' => (int) ($data['refund_amount'] ?? 0),
                    'currency' => strtoupper((string) ($data['currency'] ?? 'BWP')),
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
    }

    private function handlePayoutEvent(array $data): void
    {
        $payoutId = (string) ($data['id'] ?? '');
        if ($payoutId === '') {
            return;
        }

        DB::table('olympus_mirror_payouts')->updateOrInsert(
            ['source_id' => $payoutId],
            [
                'status' => (string) ($data['status'] ?? 'unknown'),
                'amount_minor' => (int) ($data['amount'] ?? 0),
                'currency' => strtoupper((string) ($data['currency'] ?? 'BWP')),
                'failure_reason' => $data['failure_reason'] ?? null,
                'raw' => json_encode($data),
                'last_synced_at' => now(),
            ]
        );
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
