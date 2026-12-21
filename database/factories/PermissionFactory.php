<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Permission> */
class PermissionFactory extends Factory
{
    public function definition(): array
    {
        $module = fake()->randomElement(['orders', 'sims', 'news', 'support']);
        $action = fake()->unique()->lexify('????');

        return ['name' => ucfirst($action).' '.ucfirst($module), 'slug' => $module.'.'.$action, 'module' => $module, 'description' => fake()->sentence()];
    }
}
