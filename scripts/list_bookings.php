<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;

$bookings = Booking::with('room', 'user')->latest()->take(20)->get();
foreach ($bookings as $b) {
    echo "ID: {$b->id} | Room: {$b->room->room_number} | User: {$b->user->email} | {$b->check_in_date} -> {$b->check_out_date} | total: {$b->total_price} | status: {$b->booking_status} | payment: {$b->payment_status}\n";
}
