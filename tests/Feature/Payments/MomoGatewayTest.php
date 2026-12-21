<?php

namespace Tests\Feature\Payments;

use App\Services\Payments\MomoGateway;
use Tests\TestCase;

class MomoGatewayTest extends TestCase
{
    public function test_verifies_known_momo_hmac_sha256_callback(): void
    {
        config(['services.momo.access_key' => 'ACCESS', 'services.momo.secret_key' => 'SECRET']);
        $payload = [
            'partnerCode' => 'MOMO', 'orderId' => 'ORDER001', 'requestId' => 'REQ001',
            'amount' => '100000', 'orderInfo' => 'Thanh toan', 'orderType' => 'momo_wallet',
            'transId' => '123456789', 'resultCode' => '0', 'message' => 'Successful.',
            'payType' => 'qr', 'responseTime' => '1700000000', 'extraData' => '',
            'signature' => '25c80ebaa680f5c9400f03222691bc6312021aed4e362ba9189d0f1973dfc5fb',
        ];

        $result = (new MomoGateway)->verifyCallback($payload);

        $this->assertTrue($result->signatureValid);
        $this->assertTrue($result->successful);
        $this->assertSame(100000, $result->amount);
    }

    public function test_rejects_momo_callback_with_invalid_signature(): void
    {
        config(['services.momo.access_key' => 'ACCESS', 'services.momo.secret_key' => 'SECRET']);
        $payload = [
            'partnerCode' => 'MOMO', 'orderId' => 'ORDER001', 'requestId' => 'REQ001',
            'amount' => '100000', 'orderInfo' => 'Thanh toan', 'orderType' => 'momo_wallet',
            'transId' => '123456789', 'resultCode' => '0', 'message' => 'Successful.',
            'payType' => 'qr', 'responseTime' => '1700000000', 'extraData' => '', 'signature' => 'invalid',
        ];

        $result = (new MomoGateway)->verifyCallback($payload);

        $this->assertFalse($result->signatureValid);
        $this->assertFalse($result->successful);
    }
}
