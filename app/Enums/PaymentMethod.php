<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case Vnpay = 'vnpay';
    case Momo = 'momo';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'Thanh toán khi nhận hàng',
            self::Vnpay => 'VNPAY',
            self::Momo => 'Ví MoMo',
        };
    }
}
