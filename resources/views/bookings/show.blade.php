@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto">
    <div class="mb-4 text-sm text-brown/70">
        <a href="{{ route('bookings.index') }}" class="hover:text-brown">My Bookings</a>
        <span class="mx-2">›</span>
        <span>Booking #{{ $booking->id }}</span>
    </div>

    <section id="hero" class="relative h-48 md:h-64 rounded-2xl overflow-hidden">
        @if($booking->room->image)
            <img src="{{ Storage::disk('public')->url($booking->room->image) }}" alt="{{ $booking->room->room_number }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=2400&auto=format&fit=crop" alt="Room" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/20"></div>
        <div class="relative z-10 h-full flex items-end">
            <div class="p-6 md:p-8">
                <h1 class="font-serif text-2xl md:text-3xl text-white tracking-wide">{{ ucfirst($booking->room->room_type) }} — Room {{ $booking->room->room_number }}</h1>
                <div class="mt-2 flex items-center gap-3 text-white/90">
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30">@currency($booking->total_price) total</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30">{{ ucfirst($booking->payment_status) }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h2 class="font-serif text-2xl text-brown">Booking Summary</h2>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-xl bg-cream p-4 text-brown">Check-in: {{ $booking->check_in_date->toDateString() }}</div>
                    <div class="rounded-xl bg-cream p-4 text-brown">Check-out: {{ $booking->check_out_date->toDateString() }}</div>
                    <div class="rounded-xl bg-cream p-4 text-brown">Guests: {{ $booking->guests ?? '—' }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h2 class="font-serif text-2xl text-brown">Payments</h2>
                @php($paid = $booking->payments()->where('payment_method','!=','refund')->sum('amount'))
                @php($remaining = max(0, $booking->total_price - $paid))
                <div class="mt-2 text-sm text-brown/80">Total: <strong>@currency($booking->total_price)</strong> · Paid: <strong>@currency($paid)</strong> · Remaining: <strong>@currency($remaining)</strong></div>

                @if(session('success'))
                    <div class="mt-3 p-3 bg-green-50 text-green-700 rounded-xl">{{ session('success') }}</div>
                @endif
                @if(session('info'))
                    <div class="mt-3 p-3 bg-blue-50 text-blue-700 rounded-xl">{{ session('info') }}</div>
                @endif
                @if($errors->any())
                    <div class="mt-3 p-3 bg-red-50 text-red-700 rounded-xl">{{ $errors->first() }}</div>
                @endif

                @if($booking->payment_status !== 'paid')
                    <form method="POST" action="{{ route('bookings.pay', $booking) }}" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4" id="payForm">
                        @csrf
                        <div>
                            <label class="block text-sm text-brown/80">Amount (PHP)</label>
                            <input type="number" step="0.01" min="{{ $remaining }}" max="{{ $remaining }}" name="amount" value="{{ old('amount', $remaining) }}" class="mt-1 w-full px-4 py-3 border rounded-xl" required>
                            <div class="mt-1 text-xs text-brown/70">Remaining: @currency($remaining)</div>
                            @error('amount')
                                <div class="mt-2 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm text-brown/80">Method</label>
                            <select name="method" class="mt-1 w-full px-4 py-3 border rounded-xl" required>
                                <option value="card" {{ old('method')==='card'?'selected':'' }}>Card</option>
                                <option value="cash" {{ old('method')==='cash'?'selected':'' }}>Cash</option>
                                <option value="bank" {{ old('method')==='bank'?'selected':'' }}>Bank Transfer</option>
                                <option value="other" {{ old('method')==='other'?'selected':'' }}>Other</option>
                            </select>
                            @error('method')
                                <div class="mt-2 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="flex items-end justify-end">
                            <button class="px-6 py-3 rounded-xl bg-gold text-brown disabled:opacity-50" id="payButton">Pay</button>
                        </div>
                    </form>
                @else
                    <div class="mt-3 text-sm text-green-700">This booking is fully paid.</div>
                @endif

                <div class="mt-6">
                    <h3 class="font-serif text-xl text-brown">Payment History</h3>
                    <ul class="mt-2 text-sm text-brown/80">
                        @forelse($booking->payments()->orderBy('created_at', 'desc')->get() as $p)
                            <li class="py-2 border-b border-cream">{{ $p->paid_at->toDateTimeString() }} — {{ ucfirst($p->payment_method) }} — @currency($p->amount) @if($p->payment_method === 'refund') (refund) @endif</li>
                        @empty
                            <li class="text-brown/60">No payments yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h3 class="font-serif text-xl text-brown">Actions</h3>
                @if($booking->booking_status !== 'cancelled')
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-3" onsubmit="return handleCancelShow(event, {{ $booking->payment_status==='paid' ? 'true' : 'false' }})">
                        @csrf
                        <input type="hidden" name="reason">
                        <button class="inline-flex items-center px-5 py-3 rounded-xl bg-red-600 text-white">Cancel Booking</button>
                    </form>
                @else
                    <div class="mt-3 text-sm text-red-700">Booking cancelled</div>
                @endif
                <a href="{{ route('rooms.show', $booking->room) }}" class="mt-3 inline-flex items-center justify-center w-full px-5 py-3 rounded-xl bg-cream text-brown border">View Room</a>
            </div>
        </aside>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const amount = document.querySelector('input[name="amount"]');
  const button = document.getElementById('payButton');
  function validate() {
    const val = parseFloat(amount.value || '0');
    const min = parseFloat(amount.min || '0');
    const max = parseFloat(amount.max || '0');
    button.disabled = !(val >= min && val <= max);
  }
  amount.addEventListener('input', validate);
  validate();
});

function handleCancelShow(e, paid) {
  if (!confirm('Cancel this booking and remove it from your list?')) { e.preventDefault(); return false; }
  if (paid) {
    var r = prompt('Please tell us why you want to cancel:');
    if (!r) { e.preventDefault(); return false; }
    var f = e.target; var inp = f.querySelector('input[name="reason"]'); if (inp) inp.value = r;
  }
  return true;
}
</script>
@endsection
