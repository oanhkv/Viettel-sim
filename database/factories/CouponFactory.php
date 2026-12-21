<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Coupon> */
class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('VT####')),
            'name' => 'Ưu đãi khách hàng Viettel',
            'discount_type' => 'fixed',
            'discount_value' => 100000,
            'minimum_order' => 1000000,
            'maximum_discount' => 100000,
            'usage_limit' => 100,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }
}
