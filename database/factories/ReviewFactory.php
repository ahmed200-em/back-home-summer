<?php

namespace Database\Factories;

use App\Models\Review;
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
        $ratings = [1, 2, 3, 4, 5];

        return [
            'booking_id' => Booking::factory(),
            'user_id' => User::factory(),
            'rating' => fake->randomElement($ratings),
            'comment' => fake->sentence(),
            'owner_reply' => null,
        ];
    }
};