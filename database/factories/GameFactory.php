<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'publisher_id' => Publisher::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'release_date' => fake()->date(),
            'description' => fake()->optional()->paragraph(),
            'cover_image_url' => fake()->optional()->imageUrl(),
            'steam_page_url' => fake()->optional()->url(),
            'images' => [],
            'trailer_urls' => [],
            'upvotes_count' => 0,
            'downvotes_count' => 0,
            'score' => 0,
        ];
    }
}
