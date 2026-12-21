<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Sales = 'sales';
    case Warehouse = 'warehouse';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Quản trị viên',
            self::Manager => 'Quản lý',
            self::Sales => 'Nhân viên bán hàng',
            self::Warehouse => 'Nhân viên kho',
            self::Customer => 'Khách hàng',
        };
    }

    public function canAccessAdmin(): bool
    {
        return $this !== self::Customer;
    }
}
