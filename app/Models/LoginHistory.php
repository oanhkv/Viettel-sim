<?php

namespace App\Models;

use App\Enums\LoginStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'email', 'status', 'ip_address', 'user_agent', 'device', 'browser',
    'platform', 'logged_in_at',
])]
class LoginHistory extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'status' => LoginStatus::class,
            'logged_in_at' => 'datetime',
        ];
    }
}
