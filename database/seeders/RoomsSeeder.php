<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomsSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['single', 'double', 'deluxe', 'suite'];

        for ($i = 1; $i <= 12; $i++) {
            $roomNumber = sprintf('R%03d', $i);
            Room::updateOrCreate(
                ['room_number' => $roomNumber],
                [
                    'room_type' => $types[array_rand($types)],
                    'description' => 'Comfortable room with modern amenities.',
                    'price_per_night' => rand(50, 300),
                    'max_guests' => rand(1, 4),
                    'status' => Room::STATUS_AVAILABLE,
                ]
            );
        }
    }
}
