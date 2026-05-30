<?php

namespace Database\Factories;

use App\Models\Publisher;
use App\Models\User;
use App\Models\UserFavoritePublisher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserFavoritePublisher>
 */
class UserFavoritePublisherFactory extends Factory
{
    protected $model = UserFavoritePublisher::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'publisher_id' => Publisher::factory(),
        ];
    }
}
