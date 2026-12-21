<?php

namespace App\Models;

use Database\Factories\PromotionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title', 'slug', 'badge', 'description', 'banner_image', 'discount_type',
    'discount_value', 'coupon_code', 'target_type', 'target_value', 'minimum_tier_slug',
    'rules', 'starts_at', 'ends_at', 'is_featured', 'is_active', 'sort_order',
])]
class Promotion extends Model
{
    /** @use HasFactory<PromotionFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $inner) => $inner->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $inner) => $inner->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2', 'rules' => 'array', 'starts_at' => 'datetime',
            'ends_at' => 'datetime', 'is_featured' => 'boolean', 'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
