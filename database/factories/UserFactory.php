<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'code' => 'KH'.fake()->unique()->numerify('######'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '09'.fake()->unique()->numerify('########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (): array => [
            'code' => 'NV'.fake()->unique()->numerify('####'),
            'role' => UserRole::Admin,
            'department' => 'Công nghệ thông tin',
            'position' => 'Quản trị hệ thống',
            'hired_at' => now()->subYears(2),
        ]);
    }

    public function employee(UserRole $role = UserRole::Sales): static
    {
        return $this->state(fn (): array => [
            'code' => 'NV'.fake()->unique()->numerify('####'),
            'role' => $role,
            'department' => $role === UserRole::Warehouse ? 'Kho vận' : 'Kinh doanh',
            'position' => $role->label(),
            'hired_at' => now()->subMonths(fake()->numberBetween(2, 48)),
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (): array => ['email_verified_at' => null]);
    }
}
