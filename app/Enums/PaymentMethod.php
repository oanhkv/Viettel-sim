<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case Store = 'store';
    case Vnpay = 'vnpay';
    case Momo = 'momo';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'Thanh toán khi nhận hàng',
            self::Store => 'Thanh toán tại cửa hàng',
            self::Vnpay => 'VNPAY',
            self::Momo => 'Ví MoMo',
        };
    }

    public function isOffline(): bool
    {
        return in_array($this, [self::Cod, self::Store], true);
    }
}
