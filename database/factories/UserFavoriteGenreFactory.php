<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\User;
use App\Models\UserFavoriteGenre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserFavoriteGenre>
 */
class UserFavoriteGenreFactory extends Factory
{
    protected $model = UserFavoriteGenre::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'genre_id' => Genre::factory(),
        ];
    }
}
