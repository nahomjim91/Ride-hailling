<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\DriverCoordinate;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverCoordinateFactory extends Factory
{
    protected $model = DriverCoordinate::class;

    public function definition(): array
    {
        return [
            'driver_id' => Driver::factory(), // Create a driver and use its ID
            'latitude' => fake()->randomFloat(8, 8.985, 8.996), // Latitude near 8.9909
            'longitude' => fake()->randomFloat(8, 38.745, 38.756), // Longitude near 38.7508
        ];
    }
}

