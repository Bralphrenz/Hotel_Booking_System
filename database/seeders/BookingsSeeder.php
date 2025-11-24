<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BookingsSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', User::ROLE_CUSTOMER)->get();
        $rooms = Room::all();

        if ($users->isEmpty() || $rooms->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            // create 1-3 bookings per user
            $num = rand(1, 3);
            for ($i = 0; $i < $num; $i++) {
                $room = $rooms->random();
                $checkIn = Carbon::today()->addDays(rand(1, 60));
                $checkOut = (clone $checkIn)->addDays(rand(1, 7));
                $nights = $checkIn->diffInDays($checkOut);
                $total = $room->price_per_night * $nights;

                Booking::create([
                    'user_id' => $user->id,
                    'room_id' => $room->id,
                    'check_in_date' => $checkIn->toDateString(),
                    'check_out_date' => $checkOut->toDateString(),
                    'total_price' => $total,
                    'booking_status' => Booking::STATUS_PENDING,
                    'payment_status' => Booking::PAYMENT_UNPAID,
                ]);
            }
        }
    }
}
