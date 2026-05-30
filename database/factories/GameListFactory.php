<?php

namespace Database\Factories;

use App\ListType;
use App\Models\GameList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameList>
 */
class GameListFactory extends Factory
{
    protected $model = GameList::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->words(3, true),
            'type' => ListType::Custom,
            'is_public' => true,
        ];
    }
}
