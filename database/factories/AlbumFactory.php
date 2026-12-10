<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Space;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'space_id' => Space::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(),
            'taken_on' => fake()->date(),
            'is_public' => false,
            'access_code' => 'secret42',
        ];
    }
}
