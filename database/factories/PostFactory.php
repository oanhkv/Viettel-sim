<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return ['author_id' => User::factory(), 'title' => $title, 'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999), 'category' => 'Tin Viettel', 'excerpt' => fake()->paragraph(), 'content' => fake()->paragraphs(4, true), 'status' => 'published', 'is_featured' => false, 'views' => 0, 'published_at' => now()->subDay()];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft', 'published_at' => null]);
    }
}
