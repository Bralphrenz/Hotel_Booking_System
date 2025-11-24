<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

// pick a user who is not admin
$user = User::where('role', 'customer')->first();
if (! $user) {
    // fallback to any user
    $user = User::first();
}

$room = Room::first();
if (! $room) {
    echo "NO_ROOM\n";
    exit;
}

$newCheckIn = Carbon::parse($argv[1] ?? '2025-11-25');
$newCheckOut = Carbon::parse($argv[2] ?? '2025-11-26');

echo "Simulating booking as user {$user->id} ({$user->email}) for room {$room->room_number} from {$newCheckIn->toDateString()} to {$newCheckOut->toDateString()}\n";

$overlap = Booking::where('room_id', $room->id)
    ->whereDate('check_in_date', '<', $newCheckOut->toDateString())
    ->whereDate('check_out_date', '>', $newCheckIn->toDateString())
    ->exists();

if ($overlap) {
    echo "Overlap detected: cannot create booking\n";
    $matches = Booking::where('room_id', $room->id)
        ->whereDate('check_in_date', '<', $newCheckOut->toDateString())
        ->whereDate('check_out_date', '>', $newCheckIn->toDateString())
        ->get();
    foreach ($matches as $m) {
        echo "  Match ID {$m->id}: {$m->check_in_date} -> {$m->check_out_date}\n";
    }
    exit(1);
}

$nights = $newCheckIn->diffInDays($newCheckOut);
if ($nights <= 0) {
    echo "Invalid nights ($nights)\n";
    exit(1);
}

$total = $nights * $room->price_per_night;

$booking = Booking::create([
    'user_id' => $user->id,
    'room_id' => $room->id,
    'check_in_date' => $newCheckIn->toDateString(),
    'check_out_date' => $newCheckOut->toDateString(),
    'total_price' => $total,
    'guests' => 1,
    'booking_status' => Booking::STATUS_PENDING,
    'payment_status' => Booking::PAYMENT_UNPAID,
]);

echo "Booking created ID: {$booking->id}\n";
