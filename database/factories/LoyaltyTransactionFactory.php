<?php

namespace Database\Factories;

use App\Models\CustomerMembership;
use App\Models\LoyaltyTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LoyaltyTransaction> */
class LoyaltyTransactionFactory extends Factory
{
    public function definition(): array
    {
        return ['customer_membership_id' => CustomerMembership::factory(), 'user_id' => User::factory(), 'type' => 'earn', 'points' => 100, 'balance_after' => 100, 'description' => 'Tích điểm mẫu', 'metadata' => []];
    }
}
