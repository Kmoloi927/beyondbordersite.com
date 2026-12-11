<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessOlympusWebhookJob;
use App\Services\FinancialGateway\OlympusPayGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OlympusWebhookController extends Controller
{
    public function handle(Request $request, OlympusPayGateway $gateway): JsonResponse
    {
        $rawBody = $request->getContent();
        $maxBytes = (int) config('olympus_pay.webhook_max_bytes', 262144);

        if (strlen($rawBody) > $maxBytes) {
            return response()->json(['error' => 'Payload too large'], 413);
        }

        $timestamp = (string) $request->header('X-Olympus-Timestamp', '');
        $signature = (string) $request->header('X-Olympus-Signature', '');

        if (!$gateway->verifyWebhookSignature($rawBody, $timestamp, $signature)) {
            Log::warning('Rejected Olympus Pay webhook with invalid signature or stale timestamp', [
                'event_header' => $request->header('X-Olympus-Event'),
                'event_id_header' => $request->header('X-Olympus-Event-Id'),
            ]);

            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            return response()->json(['error' => 'Invalid JSON payload'], 400);
        }

        $type = (string) ($payload['type'] ?? $request->header('X-Olympus-Event', 'unknown'));
        $eventKey = $this->deriveEventKey($request, $payload, $type);

        // Idempotent receipt storage BEFORE returning 200 (must return within 8s)
        $inserted = DB::table('olympus_webhook_events')->insertOrIgnore([
            'event_key' => $eventKey,
            'type' => $type,
            'payload' => $rawBody,
            'received_at' => now(),
            'processed_at' => null,
        ]);

        if ($inserted > 0) {
            ProcessOlympusWebhookJob::dispatch($eventKey);
        }

        return response()->json(['received' => true], 200);
    }

    private function deriveEventKey(Request $request, array $payload, string $type): string
    {
        $eventId = $request->header('X-Olympus-Event-Id') ?: ($payload['id'] ?? null);
        if (is_string($eventId) && $eventId !== '') {
            return $eventId;
        }

        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
        $dataId = (string) ($data['id'] ?? 'no-id');

        if ($type === 'payment.refunded') {
            $refundedAmount = (string) ($data['refunded_amount'] ?? '0');
            return "{$type}:{$dataId}:{$refundedAmount}";
        }

        if ($type === 'wallet.status_changed') {
            $status = (string) ($data['status'] ?? '');
            $prev = (string) ($data['previous_status'] ?? '');
            return "{$type}:{$dataId}:{$status}:{$prev}";
        }

        return "{$type}:{$dataId}";
    }
}
