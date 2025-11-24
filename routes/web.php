<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public room browsing
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/room-types/{type}', [RoomController::class, 'type'])->name('rooms.type');

// Authenticated routes (profile, bookings, payments)
Route::middleware('auth')->group(function () {
    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer booking routes
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/rooms/{room}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

    // Payments
    Route::post('/bookings/{booking}/pay', [PaymentController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

// Admin area (requires isAdmin middleware)
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // Hotels
    Route::get('/hotels', [AdminController::class, 'hotelsIndex'])->name('admin.hotels.index');
    Route::get('/hotels/create', [AdminController::class, 'hotelsCreate'])->name('admin.hotels.create');
    Route::post('/hotels', [AdminController::class, 'hotelsStore'])->name('admin.hotels.store');
    Route::get('/hotels/{hotel}', [AdminController::class, 'hotelsShow'])->name('admin.hotels.show');
    Route::get('/hotels/{hotel}/edit', [AdminController::class, 'hotelsEdit'])->name('admin.hotels.edit');
    Route::put('/hotels/{hotel}', [AdminController::class, 'hotelsUpdate'])->name('admin.hotels.update');
    Route::delete('/hotels/{hotel}', [AdminController::class, 'hotelsDestroy'])->name('admin.hotels.destroy');
    Route::get('/rooms', [AdminController::class, 'roomsIndex'])->name('admin.rooms.index');
    Route::get('/rooms/create', [AdminController::class, 'roomsCreate'])->name('admin.rooms.create');
    Route::post('/rooms', [AdminController::class, 'roomsStore'])->name('admin.rooms.store');
    Route::get('/rooms/{room}', [AdminController::class, 'roomsShow'])->name('admin.rooms.show');
    Route::get('/rooms/{room}/edit', [AdminController::class, 'roomsEdit'])->name('admin.rooms.edit');
    Route::put('/rooms/{room}', [AdminController::class, 'roomsUpdate'])->name('admin.rooms.update');
    Route::delete('/rooms/{room}', [AdminController::class, 'roomsDestroy'])->name('admin.rooms.destroy');

    Route::get('/bookings', [AdminController::class, 'bookingsIndex'])->name('admin.bookings.index');
    Route::post('/bookings/{booking}/status', [AdminController::class, 'bookingsUpdateStatus'])->name('admin.bookings.update_status');
});

require __DIR__.'/auth.php';
