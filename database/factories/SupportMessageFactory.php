<?php

namespace Database\Factories;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SupportMessage> */
class SupportMessageFactory extends Factory
{
    public function definition(): array
    {
        return ['support_conversation_id' => SupportConversation::factory(), 'user_id' => User::factory(), 'sender_type' => 'customer', 'message' => fake()->paragraph(), 'attachments' => null, 'is_internal' => false];
    }
}
