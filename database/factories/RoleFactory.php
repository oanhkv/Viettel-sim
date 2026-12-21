<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Role> */
class RoleFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->jobTitle();

        return ['name' => $name, 'slug' => fake()->unique()->slug(2), 'description' => fake()->sentence(), 'is_system' => false, 'is_active' => true];
    }
}
