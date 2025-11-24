<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

$room = Room::first();
if (! $room) {
    echo "NO_ROOM\n";
    exit;
}

// Test date ranges to try
$tests = [
    ['2025-11-25', '2025-11-26'],
    ['2025-11-24', '2025-11-25'],
    ['2025-12-08', '2025-12-09'],
    ['2026-02-01', '2026-02-05'],
    ['2025-11-21', '2025-11-22'],
];

foreach ($tests as $t) {
    $checkIn = Carbon::parse($t[0]);
    $checkOut = Carbon::parse($t[1]);
    $overlap = Booking::where('room_id', $room->id)
        ->where(function ($q) use ($checkIn, $checkOut) {
            $q->where('check_in_date', '<', $checkOut->toDateString())
                ->where('check_out_date', '>', $checkIn->toDateString());
        })->exists();

    echo "Testing {$t[0]} -> {$t[1]}: ".($overlap ? 'OVERLAP' : 'NO OVERLAP')."\n";
    if ($overlap) {
        $matches = Booking::where('room_id', $room->id)
            ->where('check_in_date', '<', $checkOut->toDateString())
            ->where('check_out_date', '>', $checkIn->toDateString())
            ->get();
        foreach ($matches as $m) {
            echo "  Match ID {$m->id}: {$m->check_in_date} -> {$m->check_out_date}\n";
        }
    }
}
