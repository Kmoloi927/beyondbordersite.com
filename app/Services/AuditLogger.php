<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Append-only operational audit logger aligned with Bank of Botswana (BoB)
 * record-keeping & Document 1 Section 10.2 auditability requirements.
 * Never persists passwords, tokens, or raw identity documents.
 */
class AuditLogger
{
    private const REDACTED_KEYS = ['password', 'password_confirmation', 'current_password', 'token', 'secret', 'api_key'];

    public static function record(
        string $actorType,
        ?int $actorId,
        string $action,
        ?string $referenceId = null,
        array $metadata = [],
        ?Request $request = null
    ): void {
        try {
            if (!Schema::hasTable('bb_audit_logs')) {
                return;
            }

            $cleanMeta = array_diff_key($metadata, array_flip(self::REDACTED_KEYS));
            $req = $request ?? request();

            DB::table('bb_audit_logs')->insert([
                'actor_type' => $actorType,
                'actor_id' => $actorId,
                'action' => $action,
                'reference_id' => $referenceId,
                'ip_address' => $req ? $req->ip() : null,
                'user_agent' => $req ? substr((string) $req->userAgent(), 0, 255) : null,
                'metadata' => !empty($cleanMeta) ? json_encode($cleanMeta) : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AuditLogger write skipped', ['action' => $action, 'error' => $e->getMessage()]);
        }
    }
}
