<?php

namespace App\Models;

use Database\Factories\CouponFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code', 'name', 'discount_type', 'discount_value', 'minimum_order',
    'maximum_discount', 'usage_limit', 'used_count', 'starts_at', 'ends_at', 'is_active',
])]
class Coupon extends Model
{
    /** @use HasFactory<CouponFactory> */
    use HasFactory;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isAvailable(int $subtotal): bool
    {
        return $this->is_active
            && $subtotal >= $this->minimum_order
            && ($this->usage_limit === null || $this->used_count < $this->usage_limit)
            && ($this->starts_at === null || $this->starts_at->isPast())
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }

    public function discountFor(int $subtotal): int
    {
        $discount = $this->discount_type === 'percent'
            ? (int) round($subtotal * ((float) $this->discount_value / 100))
            : (int) $this->discount_value;

        return min($discount, $this->maximum_discount ?? $discount, $subtotal);
    }

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'minimum_order' => 'integer',
            'maximum_discount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
