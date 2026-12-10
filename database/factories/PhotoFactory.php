<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'path' => 'albums/1/'.fake()->uuid().'.jpg',
            'original_name' => 'IMG_'.fake()->numberBetween(1000, 9999).'.jpg',
            'mime_type' => 'image/jpeg',
        ];
    }
}
