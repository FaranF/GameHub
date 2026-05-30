<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GameVote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameVote>
 */
class GameVoteFactory extends Factory
{
    protected $model = GameVote::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'vote' => fake()->randomElement([1, -1]),
        ];
    }
}
