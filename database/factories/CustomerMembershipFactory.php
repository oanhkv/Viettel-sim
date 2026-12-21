<?php

namespace Database\Factories;

use App\Models\CustomerMembership;
use App\Models\MembershipTier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CustomerMembership> */
class CustomerMembershipFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'membership_tier_id' => MembershipTier::factory(), 'points' => 0, 'lifetime_spend' => 0, 'yearly_spend' => 0, 'total_orders' => 0, 'joined_at' => now()];
    }
}
