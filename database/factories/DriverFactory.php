<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class DriverFactory extends Factory
{

    public function definition(): array
    {
        $vehicleMakes = ['Toyota', 'Honda', 'Ford', 'Nissan', 'Hyundai', 'Chevrolet'];
        $vehicleCategory = ['economy', 'family', 'luxury'];
        $vehicleModels = [
            'Toyota' => ['Camry', 'Corolla', 'RAV4'],
            'Honda' => ['Civic', 'Accord', 'CR-V'],
            'Ford' => ['Focus', 'Fusion', 'Escape'],
            'Nissan' => ['Altima', 'Sentra', 'Rogue'],
            'Hyundai' => ['Elantra', 'Sonata', 'Tucson'],
            'Chevrolet' => ['Malibu', 'Cruze', 'Equinox']
        ];

        $make = fake()->randomElement($vehicleMakes);

        return [
            'phone_number' => '0' . fake()->unique()->numerify('#########'), // Starts with 0 and has 10 digits
            'city' => fake()->city(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'profile_photo' => 'https://picsum.photos/200/200?random=' . fake()->numberBetween(1, 1000), // This will generate a random image
            'vehicle_make' => $make,
            'vehicle_category' => fake()->randomElement($vehicleCategory),
            'vehicle_model' => fake()->randomElement($vehicleModels[$make]),
            'vehicle_color' => fake()->safeColorName(),
            'vehicle_year' => fake()->numberBetween(2018, 2024),
            'license_plate' => fake()->unique()->bothify('???###'),
            'license_number' => fake()->unique()->bothify('DL########'),
            'license_country' => fake()->country(),
            'license_issue_date' => fake()->dateTimeBetween('-5 years', '-1 year')->format('Y-m-d'), // Convert to date string
            'license_expiry_date' => fake()->dateTimeBetween('+1 year', '+5 years')->format('Y-m-d'), // Convert to date string
            'password' => Hash::make('1234567890'), // Hash the password
        ];
    }
    public function hasCoordinate($count = 1)
    {
        return $this->has(
            \App\Models\DriverCoordinate::factory()->count($count),
            'coordinate' // Ensure this matches the relationship name in the Driver model
        );
    }
}
