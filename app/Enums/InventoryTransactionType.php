<?php

namespace App\Enums;

enum InventoryTransactionType: string
{
    case Import = 'import';
    case Reserve = 'reserve';
    case Release = 'release';
    case Sale = 'sale';
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::Import => 'Nhập kho',
            self::Reserve => 'Giữ hàng',
            self::Release => 'Trả hàng',
            self::Sale => 'Xuất bán',
            self::Adjustment => 'Điều chỉnh',
        };
    }
}
