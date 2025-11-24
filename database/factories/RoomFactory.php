<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        $types = ['single', 'double', 'deluxe', 'suite'];

        return [
            'room_number' => 'R'.$this->faker->unique()->numberBetween(100, 999),
            'room_type' => $this->faker->randomElement($types),
            'description' => $this->faker->sentence(),
            'price_per_night' => $this->faker->numberBetween(50, 350),
            'max_guests' => $this->faker->numberBetween(1, 4),
            'status' => Room::STATUS_AVAILABLE,
        ];
    }
}
