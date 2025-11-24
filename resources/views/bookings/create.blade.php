@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto">
    <div class="mb-4 text-sm text-brown/70">
        <a href="{{ route('rooms.index') }}" class="hover:text-brown">Rooms</a>
        <span class="mx-2">›</span>
        <a href="{{ route('rooms.show', $room) }}" class="hover:text-brown">{{ ucfirst($room->room_type) }} — {{ $room->room_number }}</a>
        <span class="mx-2">›</span>
        <span>Book</span>
    </div>

    <section id="hero" class="relative h-48 md:h-64 rounded-2xl overflow-hidden">
        @if($room->image)
            <img src="{{ Storage::disk('public')->url($room->image) }}" alt="{{ $room->room_number }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=2400&auto=format&fit=crop" alt="Room" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/20"></div>
        <div class="relative z-10 h-full flex items-end">
            <div class="p-6 md:p-8">
                <h1 class="font-serif text-2xl md:text-3xl text-white tracking-wide">Book {{ ucfirst($room->room_type) }} — Room {{ $room->room_number }}</h1>
                <div class="mt-2 inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30 text-white/90">@currency($room->price_per_night) / night</div>
            </div>
        </div>
    </section>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h2 class="font-serif text-2xl text-brown">Your Stay</h2>
                @if($errors->any())
                    <div class="mt-4 p-4 bg-red-50 text-red-700 rounded-xl">{{ $errors->first() }}</div>
                @endif
                @if($errors->has('dates'))
                    <div class="mt-2 p-3 bg-red-50 text-red-700 rounded-xl">{{ $errors->first('dates') }}</div>
                @endif
                <form method="POST" action="{{ route('bookings.store') }}" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}" />
                    <div>
                        <label class="block text-sm text-brown/80">Check-in</label>
                        <input type="date" name="check_in_date" value="{{ old('check_in_date') }}" min="{{ now()->toDateString() }}" class="mt-1 w-full px-4 py-3 border rounded-xl" required />
                        @error('check_in_date')
                            <div class="mt-2 text-sm text-red-700">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm text-brown/80">Check-out</label>
                        <input type="date" name="check_out_date" value="{{ old('check_out_date') }}" min="{{ old('check_in_date') ?: now()->toDateString() }}" class="mt-1 w-full px-4 py-3 border rounded-xl" required />
                        @error('check_out_date')
                            <div class="mt-2 text-sm text-red-700">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm text-brown/80">Guests</label>
                        <input type="number" name="guests" min="1" max="{{ $room->max_guests }}" value="{{ old('guests', 1) }}" class="mt-1 w-full px-4 py-3 border rounded-xl" />
                        <div class="mt-1 text-xs text-brown/70">Max {{ $room->max_guests }} guests</div>
                        @error('guests')
                            <div class="mt-2 text-sm text-red-700">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="flex items-end justify-end">
                        <button class="px-6 py-3 rounded-xl bg-gold text-brown">Continue to Payment</button>
                    </div>
                </form>
                @if(isset($userBookings) && $userBookings->count())
                    <div class="mt-6">
                        <div class="text-sm text-brown/80">Your existing bookings for this room:</div>
                        <ul class="mt-2 text-sm text-brown/70">
                            @foreach($userBookings as $ub)
                                <li class="py-1">{{ $ub->check_in_date->toDateString() }} → {{ $ub->check_out_date->toDateString() }}</li>
                            @endforeach
                        </ul>
                        <div id="overlapWarning" class="mt-2 p-3 bg-red-50 text-red-700 rounded-xl hidden">Selected dates overlap with your existing booking.</div>
                    </div>
                @endif
            </div>

            @if($room->images && $room->images->count())
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h2 class="font-serif text-2xl text-brown">Gallery</h2>
                <div class="mt-4 grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($room->images as $img)
                        <div class="rounded-xl overflow-hidden">
                            <img src="{{ Storage::disk('public')->url($img->image_path) }}" alt="{{ $room->room_number }} image" class="w-full h-40 object-cover">
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h3 class="font-serif text-xl text-brown">Summary</h3>
                <div class="mt-3 text-sm text-brown/80">Type: {{ ucfirst($room->room_type) }}</div>
                <div class="mt-1 text-sm text-brown/80">Room {{ $room->room_number }}</div>
                <div class="mt-1 text-sm text-brown/80">Max {{ $room->max_guests }} guests</div>
                <div class="mt-4 text-brown font-semibold">@currency($room->price_per_night) / night</div>
                <a href="{{ route('rooms.show', $room) }}" class="mt-4 inline-flex items-center justify-center w-full px-5 py-3 rounded-xl bg-cream text-brown border">View details</a>
                <a href="{{ route('rooms.index') }}" class="mt-2 inline-flex items-center justify-center w-full px-5 py-3 rounded-xl bg-cream text-brown border">Browse other rooms</a>
                <div id="pricePreview" class="mt-3 text-sm text-brown/80"></div>
            </div>
        </aside>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const checkIn = document.querySelector('input[name="check_in_date"]');
  const checkOut = document.querySelector('input[name="check_out_date"]');
  const pricePreview = document.getElementById('pricePreview');
  const nightly = {{ (int) $room->price_per_night }};
  const continueBtn = document.getElementById('continueBtn');
  const overlapWarning = document.getElementById('overlapWarning');
  const existing = @json(($userBookings ?? collect())->map(fn($b) => [
    'in' => $b->check_in_date->toDateString(),
    'out' => $b->check_out_date->toDateString(),
  ]));
  function updateMin() {
    if (checkIn.value) checkOut.min = checkIn.value;
  }
  function updatePrice() {
    if (checkIn.value && checkOut.value) {
      const inDate = new Date(checkIn.value);
      const outDate = new Date(checkOut.value);
      const diff = (outDate - inDate) / (1000*60*60*24);
      if (diff > 0) {
        const total = diff * nightly;
        pricePreview.textContent = `${diff} night${diff>1?'s':''} · total ${new Intl.NumberFormat().format(total)}`;
      } else {
        pricePreview.textContent = '';
      }
    } else {
      pricePreview.textContent = '';
    }
  }
  function overlapsSelected() {
    if (!checkIn.value || !checkOut.value) return false;
    const inDate = new Date(checkIn.value);
    const outDate = new Date(checkOut.value);
    for (const r of existing) {
      const rin = new Date(r.in);
      const rout = new Date(r.out);
      if (inDate < rout && outDate > rin) return true;
    }
    return false;
  }
  function updateOverlapUI() {
    const hasOverlap = overlapsSelected();
    if (overlapWarning) overlapWarning.classList.toggle('hidden', !hasOverlap);
    checkIn.classList.toggle('border-red-500', hasOverlap);
    checkOut.classList.toggle('border-red-500', hasOverlap);
    if (continueBtn) continueBtn.disabled = hasOverlap;
  }
  checkIn.addEventListener('change', () => { updateMin(); updatePrice(); updateOverlapUI(); });
  checkOut.addEventListener('change', () => { updatePrice(); updateOverlapUI(); });
  updateMin();
  updatePrice();
  updateOverlapUI();
});
</script>
@endsection
