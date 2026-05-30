<?php

namespace Database\Factories;

use App\Models\Publisher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Publisher>
 */
class PublisherFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'country' => fake()->country(),
            'founding_year' => fake()->optional()->numberBetween(1970, (int) date('Y')),
            'website_url' => fake()->optional()->url(),
            'image_url' => fake()->optional()->imageUrl(),
        ];
    }
}
