<?php

namespace Tests\Feature\Payments;

use App\Services\Payments\VnpayGateway;
use Tests\TestCase;

class VnpayGatewayTest extends TestCase
{
    public function test_verifies_known_hmac_sha512_callback_and_amount(): void
    {
        config(['services.vnpay.hash_secret' => 'TESTSECRET']);
        $payload = [
            'vnp_TxnRef' => 'VT001',
            'vnp_Amount' => '10000000',
            'vnp_ResponseCode' => '00',
            'vnp_TransactionStatus' => '00',
            'vnp_TransactionNo' => '123456',
            'vnp_SecureHash' => 'de9bfc1de63733e97d79de4042aea817c04d1e70324e6bdd326f2da60d75471c3e14e51463567f9b38b74720ce4f692af4cc1cba05ab08800da913ae5aafa265',
        ];

        $result = (new VnpayGateway)->verifyCallback($payload);

        $this->assertTrue($result->signatureValid);
        $this->assertTrue($result->successful);
        $this->assertSame(100000, $result->amount);
        $this->assertSame('123456', $result->transactionId);
    }

    public function test_rejects_tampered_vnpay_amount(): void
    {
        config(['services.vnpay.hash_secret' => 'TESTSECRET']);
        $payload = [
            'vnp_TxnRef' => 'VT001', 'vnp_Amount' => '20000000', 'vnp_ResponseCode' => '00',
            'vnp_TransactionStatus' => '00', 'vnp_TransactionNo' => '123456',
            'vnp_SecureHash' => 'de9bfc1de63733e97d79de4042aea817c04d1e70324e6bdd326f2da60d75471c3e14e51463567f9b38b74720ce4f692af4cc1cba05ab08800da913ae5aafa265',
        ];

        $result = (new VnpayGateway)->verifyCallback($payload);

        $this->assertFalse($result->signatureValid);
        $this->assertFalse($result->successful);
    }
}
