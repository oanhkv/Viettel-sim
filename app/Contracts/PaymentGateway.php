<?php

namespace App\Contracts;

use App\Data\PaymentCallbackResult;
use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGateway
{
    public function createPaymentUrl(Payment $payment, Request $request): string;

    /** @param array<string, mixed> $payload */
    public function verifyCallback(array $payload): PaymentCallbackResult;
}
