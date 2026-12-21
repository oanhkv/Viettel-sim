<?php

namespace App\Models;

use Database\Factories\CustomerMembershipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'membership_tier_id', 'points', 'lifetime_spend', 'yearly_spend',
    'total_orders', 'joined_at', 'upgraded_at', 'expires_at',
])]
class CustomerMembership extends Model
{
    /** @use HasFactory<CustomerMembershipFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(MembershipTier::class, 'membership_tier_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(LoyaltyTransaction::class)->latest('id');
    }

    protected function casts(): array
    {
        return [
            'points' => 'integer', 'lifetime_spend' => 'integer', 'yearly_spend' => 'integer',
            'total_orders' => 'integer', 'joined_at' => 'datetime', 'upgraded_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
