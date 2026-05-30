<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GameGenre;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameGenre>
 */
class GameGenreFactory extends Factory
{
    protected $model = GameGenre::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'genre_id' => Genre::factory(),
        ];
    }
}
