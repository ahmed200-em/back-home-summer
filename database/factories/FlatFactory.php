<?php

namespace Database\Factories;

use App\Models\Flat;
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
        $users = ['admin@test.com', 'owner@test.com', 'client@test.com'];
        $countries = ['Morocco', 'Belgium', 'Netherlands', 'Spain', 'France'];

        return [
            'user_id' => User::factory(),
            'neighborhood_id' => Neighborhood::factory(),
            'title' => fake()->sentence(3),
            'description' => fake->paragraph(),
            'address' => fake->streetAddress(),
            'rooms' => fake->numberBetween(1, 5),
            'beds' => fake->numberBetween(1, 6),
            'bathrooms' => fake->numberBetween(1, 3),
            'max_guests' => fake->numberBetween(2, 8),
            'price_per_night' => fake->randomNumber(3, true),
            'cleaning_fee' => fake->randomNumber(50, true),
            'min_nights' => fake->numberBetween(1, 7),
            'is_published' => fake->boolean(),
        ];
    }
};