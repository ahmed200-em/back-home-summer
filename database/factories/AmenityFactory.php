<?php

namespace Database\Factories;

use App\Models\Amenity;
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
        $names = ['wifi', 'parking', 'sea view', 'air conditioning', 'washing machine', 'balcony', 'elevator', 'kitchen', 'TV', 'terrace'];

        return [
            'name' => fake->randomElement($names),
        ];
    }
};