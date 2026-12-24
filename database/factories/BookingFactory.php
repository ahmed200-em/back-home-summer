<?php

namespace Database\Factories;

use App\Models\Booking;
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
        $statuses = ['pending', 'confirmed', 'refused', 'cancelled', 'completed'];

        return [
            'flat_id' => Flat::factory(),
            'user_id' => User::factory(),
            'start_date' => fake->date_time_this_year(),
            'end_date' => fake->date_time_this_year(),
            'guests' => fake->numberBetween(1, 8),
            'nights' => fake->numberBetween(1, 14),
            'subtotal' => fake->randomNumber(4, true),
            'cleaning_fee' => fake->randomNumber(3, true),
            'discount' => fake->randomNumber(2, true),
            'total' => fake->randomNumber(4, true),
            'deposit' => fake->randomNumber(3, true),
            'message' => fake->sentence(),
            'status' => fake->randomElement($statuses),
        ];
    }
};