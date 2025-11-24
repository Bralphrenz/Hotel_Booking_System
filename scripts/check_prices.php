<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;

$bookingId = $argv[1] ?? null;
if (! $bookingId) {
    echo "Usage: php scripts/check_prices.php <bookingId>\n";
    exit(1);
}

$booking = Booking::with('room')->find($bookingId);
if (! $booking) {
    echo "Booking not found\n";
    exit(1);
}

$room = $booking->room;

echo "Room ID: {$room->id}, room_number: {$room->room_number}\n";
echo "price_per_night (DB): {$room->price_per_night}\n";
echo "booking total_price (DB): {$booking->total_price}\n";
$exchange = config('currency.exchange_rate');
echo "Exchange rate (unused): {$exchange}\n";
echo 'Displayed price (PHP): '.config('currency.symbol').number_format((float) $room->price_per_night, 2)."\n";
echo 'Displayed booking total (PHP): '.config('currency.symbol').number_format((float) $booking->total_price, 2)."\n";
