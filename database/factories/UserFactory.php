<?php

namespace Database\Factories;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'avatar_url' => fake()->optional()->imageUrl(),
            'bio' => fake()->optional()->sentence(),
            'role' => UserRole::USER,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::ADMIN,
        ]);
    }

    public function moderator(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::MODERATOR,
        ]);
    }
}
