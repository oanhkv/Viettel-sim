<?php

namespace App\Exceptions;

use RuntimeException;

class SimUnavailableException extends RuntimeException
{
    public function __construct(string $phoneNumber)
    {
        parent::__construct("SIM {$phoneNumber} vừa được khách hàng khác giữ chỗ. Vui lòng chọn SIM khác.");
    }
}
