<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@parking.com',
            'password' => bcrypt('password'),
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        // Create Test User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@parking.com',
            'password' => bcrypt('password'),
            'phone' => '081234567891',
            'role' => 'user',
        ]);

        // Seed Parking Locations
        $this->call([
            ParkingLocationSeeder::class,
        ]);
    }
}
