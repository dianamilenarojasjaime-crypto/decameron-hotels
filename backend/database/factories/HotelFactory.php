<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    public function definition(): array
    {
        return [
            'name' => 'HOTEL '.$this->faker->unique()->company(),
            'address' => $this->faker->streetAddress(),
            'city_id' => City::factory(),
            'nit' => (string) $this->faker->unique()->numberBetween(1000000, 9999999).'-'.rand(0, 9),
            'max_rooms' => $this->faker->numberBetween(10, 200),
        ];
    }
}
