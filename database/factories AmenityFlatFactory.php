<?php

namespace Database\Factories;

use App\Models\Amenity;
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
        return [
            'amenity_id' => Amenity::factory(),
            'flat_id' => Flat::factory(),
        ];
    }
};