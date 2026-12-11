<?php

namespace Tests\Unit;

use App\Services\FinancialGateway\OlympusPayGateway;
use PHPUnit\Framework\TestCase;

class OlympusWebhookSignatureTest extends TestCase
{
    private const SECRET = 'whsec_TEST_VECTOR_ONLY';
    private const TIMESTAMP = '1790000000';
    private const RAW_BODY = '{"type":"payment.succeeded","created_at":"2026-12-01T10:15:04.512Z","data":{"id":"6f0c1a52-3f3a-4b6e-9b0e-6d0a1c2f9a11","amount":485000,"currency":"BWP","fee_amount":14550,"net_amount":470450,"status":"succeeded","qr_code_id":null,"payment_link_id":"b3a4e1c8-7d52-4a53-8c0b-2f1a9d44e8aa"}}';
    private const EXPECTED_SIG = '14c6b344098da22e6dee92dde79a5adb83c58481b83712f00a32810eeae5b721';

    public function test_official_olympus_pay_worked_test_vector_passes(): void
    {
        $gateway = new OlympusPayGateway();

        $this->assertTrue(
            $gateway->verifyWebhookSignature(self::RAW_BODY, self::TIMESTAMP, self::EXPECTED_SIG, 1790000010, self::SECRET)
        );
    }

    public function test_stale_timestamp_beyond_300_seconds_is_rejected(): void
    {
        $gateway = new OlympusPayGateway();

        $this->assertFalse(
            $gateway->verifyWebhookSignature(self::RAW_BODY, self::TIMESTAMP, self::EXPECTED_SIG, 1790000301, self::SECRET)
        );
    }

    public function test_tampered_body_is_rejected(): void
    {
        $gateway = new OlympusPayGateway();
        $tampered = str_replace('485000', '485001', self::RAW_BODY);

        $this->assertFalse(
            $gateway->verifyWebhookSignature($tampered, self::TIMESTAMP, self::EXPECTED_SIG, 1790000010, self::SECRET)
        );
    }
}
