<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Promotion> */
class PromotionFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return ['title' => $title, 'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999), 'badge' => 'ƯU ĐÃI', 'description' => fake()->paragraph(), 'discount_type' => 'percent', 'discount_value' => 10, 'target_type' => 'all', 'rules' => ['details' => ['Áp dụng theo điều kiện chương trình']], 'starts_at' => now()->subDay(), 'ends_at' => now()->addMonth(), 'is_featured' => false, 'is_active' => true, 'sort_order' => 1];
    }
}
