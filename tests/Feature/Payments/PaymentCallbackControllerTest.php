<?php

namespace Tests\Feature\Payments;

use Tests\TestCase;

class PaymentCallbackControllerTest extends TestCase
{
    public function test_vnpay_ipn_rejects_invalid_signature_with_provider_response_code(): void
    {
        config(['services.vnpay.hash_secret' => 'TESTSECRET']);

        $this->getJson(route('payments.vnpay.ipn', [
            'vnp_TxnRef' => 'VT001',
            'vnp_Amount' => '10000000',
            'vnp_ResponseCode' => '00',
            'vnp_TransactionStatus' => '00',
            'vnp_SecureHash' => 'invalid',
        ]))->assertOk()->assertExactJson([
            'RspCode' => '97',
            'Message' => 'Invalid Signature',
        ]);
    }

    public function test_momo_ipn_rejects_invalid_signature(): void
    {
        config([
            'services.momo.access_key' => 'ACCESS',
            'services.momo.secret_key' => 'SECRET',
        ]);

        $this->postJson(route('payments.momo.ipn'), [
            'orderId' => 'ORDER001',
            'amount' => '100000',
            'resultCode' => '0',
            'signature' => 'invalid',
        ])->assertBadRequest()->assertExactJson([
            'message' => 'Invalid signature',
        ]);
    }

    public function test_invalid_return_signatures_are_redirected_safely(): void
    {
        config([
            'services.vnpay.hash_secret' => 'TESTSECRET',
            'services.momo.access_key' => 'ACCESS',
            'services.momo.secret_key' => 'SECRET',
        ]);

        $this->get(route('payments.vnpay.return', ['vnp_SecureHash' => 'invalid']))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');

        $this->post(route('payments.momo.return'), [
            'orderId' => 'ORDER001',
            'signature' => 'invalid',
        ])->assertRedirect(route('home'))->assertSessionHas('error');
    }
}
