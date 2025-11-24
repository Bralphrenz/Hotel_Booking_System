<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Simulate a payment process. In production, wire up Stripe or other gateway.
    public function pay(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        if ($booking->payment_status === Booking::PAYMENT_PAID) {
            return back()->with('info', 'Booking already paid.');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['nullable', 'string', 'in:card,cash,bank,other'],
        ]);

        $alreadyPaid = Payment::where('booking_id', $booking->id)
            ->where('payment_method', '!=', 'refund')
            ->sum('amount');
        $remaining = max(0, $booking->total_price - $alreadyPaid);
        if ((float) $data['amount'] !== (float) $remaining) {
            return back()->withErrors(['amount' => 'Amount must equal the remaining balance.'])->withInput();
        }

        DB::transaction(function () use ($booking, $data) {
            // Create payment record for the submitted amount
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount' => $data['amount'],
                'payment_method' => $data['method'] ?? 'card',
                'payment_reference' => 'SIM-'.uniqid(),
                'paid_at' => now(),
            ]);

            // Calculate net paid (exclude refund entries which are recorded as negative amounts)
            $paid = Payment::where('booking_id', $booking->id)
                ->where('payment_method', '!=', 'refund')
                ->sum('amount');

            // If paid covers or exceeds total_price, mark paid and confirm booking
            if ($paid >= $booking->total_price) {
                $booking->payment_status = Booking::PAYMENT_PAID;
                $booking->booking_status = Booking::STATUS_CONFIRMED;
            } elseif ($paid > 0) {
                // Partial payment
                $booking->payment_status = Booking::PAYMENT_PARTIAL;
            } else {
                $booking->payment_status = Booking::PAYMENT_UNPAID;
            }

            $booking->save();
        });

        return redirect()->route('bookings.show', $booking->id)->with('success', 'Payment recorded.');
    }
}
