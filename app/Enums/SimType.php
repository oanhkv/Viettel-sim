<?php

namespace App\Enums;

enum SimType: string
{
    case Prepaid = 'prepaid';
    case Postpaid = 'postpaid';
    case Data = 'data';
    case Esim = 'esim';

    public function label(): string
    {
        return match ($this) {
            self::Prepaid => 'Trả trước',
            self::Postpaid => 'Trả sau',
            self::Data => 'SIM Data',
            self::Esim => 'eSIM',
        };
    }

    public function isEsim(): bool
    {
        return $this === self::Esim;
    }
}
