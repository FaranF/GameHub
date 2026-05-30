<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GameList;
use App\Models\GameListItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameListItem>
 */
class GameListItemFactory extends Factory
{
    protected $model = GameListItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'list_id' => GameList::factory(),
            'game_id' => Game::factory(),
        ];
    }
}
