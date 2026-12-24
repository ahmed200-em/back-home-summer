<?php

namespace Database\Factories;

use App\Models\Neighborhood;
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
        $names = ['Calabonita', 'Quemado', 'Sabadia', 'Sfiha', 'City centre', 'Ajdir', 'Imzouren'];

        return [
            'name' => fake->randomElement($names),
            'description' => fake->sentence(),
            'beach_distance_km' => fake->randomFloat(1, 0, 5),
            'photo' => null,
        ];
    }
};