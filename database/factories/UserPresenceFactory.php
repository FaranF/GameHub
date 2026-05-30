<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserPresence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserPresence>
 */
class UserPresenceFactory extends Factory
{
    protected $model = UserPresence::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['online', 'offline']),
            'last_seen_at' => fake()->optional()->dateTime(),
        ];
    }
}
