<?php

namespace App\Enums;

enum DeliveryMethod: string
{
    case Shipping = 'shipping';
    case StorePickup = 'store_pickup';
    case Digital = 'digital';

    public function label(): string
    {
        return match ($this) {
            self::Shipping => 'Giao tận nơi',
            self::StorePickup => 'Nhận tại cửa hàng',
            self::Digital => 'Nhận eSIM trực tuyến',
        };
    }
}
