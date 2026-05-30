<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GamePlatform;
use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GamePlatform>
 */
class GamePlatformFactory extends Factory
{
    protected $model = GamePlatform::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'platform_id' => Platform::factory(),
        ];
    }
}
