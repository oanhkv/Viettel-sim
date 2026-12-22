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
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'latitude' => 10.7769000,
            'longitude' => 106.7009000,
            'opening_hours' => '08:00–20:00, Thứ Hai–Chủ nhật',
            'is_pickup_point' => true,
            'is_active' => true,
        ];
    }
}
