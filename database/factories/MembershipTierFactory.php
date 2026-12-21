<?php

namespace Database\Factories;

use App\Models\MembershipTier;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MembershipTier> */
class MembershipTierFactory extends Factory
{
    public function definition(): array
    {
        $rank = fake()->unique()->numberBetween(1, 1000);

        return ['name' => 'Hạng '.$rank, 'slug' => 'tier-'.$rank, 'rank' => $rank, 'minimum_spend' => $rank * 100000, 'minimum_orders' => 0, 'point_multiplier' => 1, 'discount_percent' => 0, 'free_shipping' => false, 'priority_support' => false, 'benefits' => ['Tích điểm'], 'color' => '#64748b', 'is_active' => true];
    }
}
