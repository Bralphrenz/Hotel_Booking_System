<?php

namespace Database\Seeders;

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
        // Create admin + customers, rooms and sample bookings
        $this->call([
            AdminSeeder::class,
            UsersSeeder::class,
            RoomsSeeder::class,
            BookingsSeeder::class,
        ]);
    }
}
