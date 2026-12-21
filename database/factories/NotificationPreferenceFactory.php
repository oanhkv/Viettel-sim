<?php

namespace Database\Factories;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NotificationPreference> */
class NotificationPreferenceFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'in_app' => true, 'email' => true, 'sms' => false, 'zalo' => false, 'categories' => ['orders', 'support']];
    }
}
