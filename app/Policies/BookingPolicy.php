<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Determine whether the user can update (pay/cancel) the booking.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Admins can update any booking; owners can update their own booking
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }

        return $booking->user_id === $user->id;
    }
}
