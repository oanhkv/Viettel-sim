<?php

namespace Database\Factories;

use App\Models\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PageSection> */
class PageSectionFactory extends Factory
{
    public function definition(): array
    {
        return ['page' => 'home', 'type' => 'banner', 'name' => fake()->unique()->words(3, true), 'title' => fake()->sentence(5), 'subtitle' => fake()->sentence(), 'content' => ['text' => fake()->paragraph()], 'settings' => [], 'audience' => 'all', 'sort_order' => fake()->numberBetween(1, 20), 'is_active' => true];
    }
}
