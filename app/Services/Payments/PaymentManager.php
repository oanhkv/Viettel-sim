<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGateway;
use App\Enums\PaymentMethod;
use InvalidArgumentException;

class PaymentManager
{
    public function __construct(
        private readonly VnpayGateway $vnpay,
        private readonly MomoGateway $momo,
    ) {}

    public function gateway(PaymentMethod|string $method): PaymentGateway
    {
        $method = $method instanceof PaymentMethod ? $method : PaymentMethod::from($method);

        return match ($method) {
            PaymentMethod::Vnpay => $this->vnpay,
            PaymentMethod::Momo => $this->momo,
            PaymentMethod::Cod, PaymentMethod::Store => throw new InvalidArgumentException(
                'Phương thức thanh toán ngoại tuyến không sử dụng cổng thanh toán trực tuyến.'
            ),
        };
    }
}
