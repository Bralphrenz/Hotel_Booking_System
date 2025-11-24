<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Room $room)
    {
        $user = Auth::user();
        $userBookings = Booking::where('user_id', $user->id)
            ->where('room_id', $room->id)
            ->where('booking_status', '!=', Booking::STATUS_CANCELLED)
            ->get(['check_in_date', 'check_out_date']);

        return view('bookings.create', compact('room', 'userBookings'));
    }

    public function store(StoreBookingRequest $request)
    {
        $user = Auth::user();

        $room = Room::findOrFail($request->input('room_id'));

        $checkIn = Carbon::parse($request->input('check_in_date'));
        $checkOut = Carbon::parse($request->input('check_out_date'));

        // Prevent overlapping bookings for the same room.
        // Overlap exists when existing.check_in < new.check_out AND existing.check_out > new.check_in
        // Use strict comparisons so that a booking whose check_out == new check_in is allowed (no overlap).
        // Use whereDate to compare only the date portion to avoid time-of-day mismatches
        $overlap = Booking::where('room_id', $room->id)
            ->whereDate('check_in_date', '<', $checkOut->toDateString())
            ->whereDate('check_out_date', '>', $checkIn->toDateString())
            ->exists();

        if ($overlap) {
            // Log overlap details for debugging
            \Log::info('Booking overlap detected', [
                'room_id' => $room->id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'existing_overlaps' => Booking::where('room_id', $room->id)
                    ->where('check_in_date', '<', $checkOut->toDateString())
                    ->where('check_out_date', '>', $checkIn->toDateString())
                    ->get()->map(function ($b) {
                        return [$b->id, (string) $b->check_in_date, (string) $b->check_out_date];
                    })->toArray(),
            ]);

            return back()->withErrors(['dates' => 'The selected room is not available for the chosen dates.'])->withInput();
        }

        $nights = $checkIn->diffInDays($checkOut);
        if ($nights <= 0) {
            return back()->withErrors(['dates' => 'Check-out must be after check-in.'])->withInput();
        }

        $total = $nights * $room->price_per_night;

        $booking = Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => $total,
            'guests' => $request->input('guests', 1),
            'booking_status' => Booking::STATUS_PENDING,
            'payment_status' => Booking::PAYMENT_UNPAID,
        ]);

        return redirect()->route('bookings.show', $booking->id)->with('success', 'Booking created. Proceed to payment.');
    }

    public function show(Booking $booking)
    {
        $user = Auth::user();
        // Allow admins to view any booking, customers only their own
        if (! $user || (! $user->isAdmin() && $booking->user_id !== $user->id)) {
            abort(403, 'Unauthorized');
        }

        return view('bookings.show', compact('booking'));
    }

    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $bookings = Booking::with('room', 'user')->latest()->paginate(20);
        } else {
            $bookings = $user->bookings()
                ->with('room')
                ->where('booking_status', '!=', Booking::STATUS_CANCELLED)
                ->latest()
                ->paginate(20);
        }

        return view('bookings.index', compact('bookings'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = Auth::user();
        // Allow admins or the owner to cancel
        if (! $user || (! $user->isAdmin() && $booking->user_id !== $user->id)) {
            abort(403, 'Unauthorized');
        }

        if ($booking->booking_status === Booking::STATUS_CANCELLED) {
            return back()->with('info', 'Booking already cancelled.');
        }

        $reason = $request->input('reason');
        $wasPaid = $booking->payment_status === Booking::PAYMENT_PAID;

        DB::transaction(function () use ($booking, $wasPaid) {
            // If paid, simulate a refund by creating a negative payment record and marking refunded
            if ($wasPaid) {
                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => -1 * $booking->total_price,
                    'payment_method' => 'refund',
                    'payment_reference' => 'REFUND-'.strtoupper(Str::random(8)),
                    'paid_at' => now(),
                ]);

                $booking->payment_status = 'refunded';
            }

            $booking->booking_status = Booking::STATUS_CANCELLED;
            $booking->save();
        });

        \Log::info('Booking cancelled', [
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'was_paid' => $wasPaid,
            'reason' => $reason,
        ]);

        $message = $wasPaid ? 'Booking cancelled. You will be refunded.' : 'Booking cancelled successfully.';
        return redirect()->route('bookings.index')->with('success', $message);
    }
}
