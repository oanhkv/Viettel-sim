<?php

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Warehouse> */
class WarehouseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'KHO-'.fake()->unique()->numerify('###'),
            'name' => 'Kho Viettel '.fake()->city(),
            'phone' => '02'.fake()->numerify('########'),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}
