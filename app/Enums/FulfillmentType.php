<?php

namespace App\Enums;

enum FulfillmentType: string
{
    case Physical = 'physical';
    case Esim = 'esim';
    case Mixed = 'mixed';

    public function label(): string
    {
        return match ($this) {
            self::Physical => 'Giao SIM vật lý',
            self::Esim => 'Kích hoạt eSIM trực tuyến',
            self::Mixed => 'Giao SIM vật lý và kích hoạt eSIM',
        };
    }
}
