<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Main database seeder — seeds demo users, destinations, and reviews.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo users
        User::create([
            'name'     => 'Alex Traveler',
            'email'    => 'alex@travelmate.com',
            'password' => Hash::make('password'),
            'bio'      => 'Adventure enthusiast and solo traveler. Always looking for the next hidden gem! 🌍',
        ]);

        User::create([
            'name'     => 'Sarah Explorer',
            'email'    => 'sarah@travelmate.com',
            'password' => Hash::make('password'),
            'bio'      => 'Culture lover and photography nerd. I travel for food, art, and unforgettable sunsets. 📸',
        ]);

        // Seed destinations
        $this->call(DestinationSeeder::class);

        // Seed reviews
        $this->call(ReviewSeeder::class);

        // Seed holiday packages
        $this->call(HolidayPackageSeeder::class);
    }
}
