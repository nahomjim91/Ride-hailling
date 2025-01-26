<?php

namespace Database\Seeders;

use App\Models\DriverCoordinate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // public function run(): void
    // {
    //     $this->call([
    //         DriverSeeder::class,
    //     ]);
    // }

    public function run(): void
    {
        // Generate 10 drivers and their corresponding coordinates
        \App\Models\Driver::factory()
        ->count(10)
        ->hasCoordinate(1) // Match the relationship name "coordinate"
        ->create();
    }
}



