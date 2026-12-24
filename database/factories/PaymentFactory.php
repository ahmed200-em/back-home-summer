<?php

namespace Database\Factories;

use App\Models\Payment;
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
        $types = ['deposit', 'balance'];
        $methods = ['cash', 'transfer', 'card'];

        return [
            'booking_id' => Booking::factory(),
            'amount' => fake->randomNumber(4, true),
            'type' => fake->randomElement($types),
            'method' => fake->randomElement($methods),
            'paid_at' => fake->date_time_this_year(),
        ];
    }
};