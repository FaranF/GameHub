<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'parent_review_id' => null,
            'rating' => fake()->numberBetween(1, 10),
            'content' => fake()->paragraph(),
            'is_pinned' => false,
            'upvotes_count' => 0,
            'downvotes_count' => 0,
            'score' => 0,
        ];
    }

    public function reply(Review $parent): static
    {
        return $this->state(fn (array $attributes): array => [
            'game_id' => $parent->game_id,
            'parent_review_id' => $parent->id,
            'rating' => null,
        ]);
    }
}
