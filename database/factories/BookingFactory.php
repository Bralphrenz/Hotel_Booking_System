<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $user = User::factory()->create();
        $room = Room::factory()->create();
        $checkIn = Carbon::today()->addDays(rand(1, 60));
        $checkOut = (clone $checkIn)->addDays(rand(1, 5));
        $nights = $checkIn->diffInDays($checkOut);

        return [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => $room->price_per_night * $nights,
            'booking_status' => Booking::STATUS_PENDING,
            'payment_status' => Booking::PAYMENT_UNPAID,
        ];
    }
}
