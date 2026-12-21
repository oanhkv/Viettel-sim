<?php

namespace Database\Factories;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AuditLog> */
class AuditLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'action' => 'created',
            'auditable_type' => 'App\\Models\\Sim',
            'auditable_id' => fake()->numberBetween(1, 100),
            'new_values' => ['status' => 'available'],
            'ip_address' => fake()->ipv4(),
        ];
    }
}
