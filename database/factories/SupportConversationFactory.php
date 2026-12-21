<?php

namespace Database\Factories;

use App\Models\SupportConversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<SupportConversation> */
class SupportConversationFactory extends Factory
{
    public function definition(): array
    {
        return ['uuid' => Str::uuid(), 'user_id' => User::factory(), 'subject' => fake()->sentence(), 'customer_name' => fake()->name(), 'customer_email' => fake()->safeEmail(), 'customer_phone' => '09'.fake()->numerify('########'), 'channel' => 'web', 'status' => 'open', 'priority' => 'normal', 'last_message_at' => now()];
    }
}
