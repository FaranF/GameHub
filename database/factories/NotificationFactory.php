<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'actor_user_id' => User::factory(),
            'type' => fake()->randomElement(['review_reply', 'game_vote', 'review_vote']),
            'game_id' => Game::factory(),
            'review_id' => Review::factory(),
            'is_read' => false,
        ];
    }
}
