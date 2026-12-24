<?php

namespace Database\Factories;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @var \Illuminate\Support\Collection
 */
return new class extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $paths = [
            'pool.jpg',
            'bedroom.jpg',
            'kitchen.jpg',
            'bathroom.jpg',
            'living_room.jpg',
            'terrace.jpg',
            'garden.jpg',
            'beach.jpg',
            'outside.jpg',
            'gym.jpg',
        ];

        return [
            'flat_id' => Flat::factory(),
            'path' => 'storage/app/public/photos/' . fake->randomElement($paths),
            'position' => fake->numberBetween(1, 6),
        ];
    }
};