<?php

namespace App\Enums;

enum SimStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Sold = 'sold';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Sẵn sàng bán',
            self::Reserved => 'Đang giữ chỗ',
            self::Sold => 'Đã bán',
            self::Inactive => 'Ngừng kinh doanh',
        };
    }
}
