<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
// bootstrap kernel
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use App\Models\Room;

$room = Room::first();
if (! $room) {
    echo "NO_ROOM\n";
    exit;
}

echo "ROOM: {$room->id} {$room->room_number}\n";
$bookings = Booking::where('room_id', $room->id)->get();
foreach ($bookings as $b) {
    echo "ID: {$b->id} | check_in: {$b->check_in_date} | check_out: {$b->check_out_date} | status: {$b->booking_status} | payment: {$b->payment_status}\n";
}
