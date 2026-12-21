<?php

namespace App\Models;

use Database\Factories\MembershipTierFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'slug', 'rank', 'minimum_spend', 'minimum_orders', 'point_multiplier',
    'discount_percent', 'free_shipping', 'priority_support', 'benefits', 'color', 'is_active',
])]
class MembershipTier extends Model
{
    /** @use HasFactory<MembershipTierFactory> */
    use HasFactory;

    public function memberships(): HasMany
    {
        return $this->hasMany(CustomerMembership::class);
    }

    protected function casts(): array
    {
        return [
            'rank' => 'integer', 'minimum_spend' => 'integer', 'minimum_orders' => 'integer',
            'point_multiplier' => 'decimal:2', 'discount_percent' => 'decimal:2',
            'free_shipping' => 'boolean', 'priority_support' => 'boolean', 'benefits' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
