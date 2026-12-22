<?php

namespace App\Enums;

enum LoginStatus: string
{
    case Success = 'success';
    case Failed = 'failed';
    case Blocked = 'blocked';

    public function label(): string
    {
        return match ($this) {
            self::Success => 'Đăng nhập thành công',
            self::Failed => 'Sai thông tin đăng nhập',
            self::Blocked => 'Tài khoản bị tạm khóa',
        };
    }
}
