@extends('layouts.app')

@section('content')
<section id="hero" class="relative rounded-2xl overflow-hidden mb-12 md:mb-16">
    <img src="{{ Vite::asset('resources/img/archviz-phi-v0.jpg') }}" alt="Luxury hotel" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/10"></div>
    <div class="relative z-10">
        <div class="max-w-screen-xl mx-auto px-6 md:px-8 min-h-[68vh] md:min-h-[72vh] flex items-center">
            <div class="text-white max-w-2xl" data-animate>
                <h1 class="mt-4 font-serif text-4xl md:text-6xl leading-tight tracking-wide">Modern Filipino Luxury</h1>
                <p class="mt-4 text-white/80 text-lg md:text-xl">Warm hospitality, refined spaces, and curated experiences.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-6 py-3 rounded-xl bg-gold text-brown shadow-soft transition hover:scale-105">Book Now</a>
                    <a href="#rooms-listing" class="inline-flex items-center px-6 py-3 rounded-xl bg-white/20 text-white ring-1 ring-white/30 transition hover:bg-white/30">View Rooms</a>
                </div>
            </div>
        </div>
    </div>
</section>

 

 
<section id="rooms-listing" class="mt-16 md:mt-24">
    <div class="max-w-screen-xl mx-auto px-6 md:px-8">
        <div class="flex items-end justify-between mb-6">
            <h2 class="font-serif text-3xl md:text-4xl text-brown">Rooms & Suites</h2>
            <a href="{{ route('rooms.index') }}" class="text-brown/70 hover:text-brown text-sm">Browse all</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-8">
            @forelse($listedRooms as $room)
                <div class="group rounded-2xl overflow-hidden bg-white shadow-soft ring-1 ring-gray-200/60 transition">
                    <div class="overflow-hidden">
                        @if($room->image)
                            <img src="{{ Storage::disk('public')->url($room->image) }}" alt="{{ $room->room_number }}" class="w-full aspect-[16/9] md:aspect-[4/3] object-cover object-center">
                        @else
                            <img src="https://images.unsplash.com/photo-1505692794403-34d4982f3e4b?q=80&w=1600&auto=format&fit=crop" alt="Room" class="w-full aspect-[16/9] md:aspect-[4/3] object-cover object-center">
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="text-xs text-brown/60">Hotel: {{ optional($room->hotel)->name ?? '—' }}</div>
                        <div class="font-serif text-xl text-brown mt-1">{{ ucfirst($room->room_type) }}</div>
                        <div class="mt-2 text-sm text-brown/70">{{ $room->description ? \Illuminate\Support\Str::limit($room->description, 120) : 'Luxurious and spacious.' }}</div>
                        @php
                            $type = strtolower($room->room_type);
                            $bedType = str_contains($type,'twin') ? '2 Single Beds' : (str_contains($type,'king') ? 'King-sized Bed' : ucfirst($room->room_type));
                        @endphp
                        <div class="mt-4 space-y-2 text-sm">
                            <div class="flex items-center gap-2 text-gray-500"><span>📐</span><span>{{ $room->size_sq_mt ?? '41 to 47 sq mt' }}</span></div>
                            <div class="flex items-center gap-2 text-gray-500"><span>👥</span><span>Up to {{ $room->max_guests }} guests</span></div>
                            <div class="flex items-center gap-2 text-gray-500"><span>🛏️</span><span>{{ $bedType }}</span></div>
                        </div>
                        <div class="mt-6 pt-5 border-t border-gray-200">
                            <div class="text-xs text-gray-500">Starting Rate/Night</div>
                            <div class="text-3xl font-bold text-brown">@currency($room->price_per_night)</div>
                            <a href="{{ route('rooms.show', $room) }}" class="mt-5 inline-flex w-full items-center justify-center px-5 py-3 rounded-xl text-white" style="background-color:#5A0F2C">Learn More</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 bg-white rounded-2xl shadow-soft text-brown/80">No rooms available at the moment.</div>
            @endforelse
        </div>
    </div>
</section>

<section id="amenities" class="mt-24">
    <div class="max-w-screen-xl mx-auto px-8">
        <h2 class="font-serif text-3xl md:text-4xl text-brown">Amenities</h2>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Infinity Pool -->
            <div class="rounded-2xl bg-white p-6 shadow-soft" data-animate>
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img 
                        src="{{ Vite::asset('resources/img/woman-sitting-in-an-infinity-pool.jpg') }}" 
                        alt="Infinity Pool" 
                        class="w-full h-40 object-cover"
                    >
                </div>
                <div class="w-12 h-12 rounded-full bg-cream flex items-center justify-center text-2xl">🏊</div>
                <div class="mt-3 font-serif text-xl text-brown">Infinity Pool</div>
                <p class="mt-2 text-brown/70">Panoramic views with luxe cabanas.</p>
            </div>

            <!-- Spa -->
            <div class="rounded-2xl bg-white p-6 shadow-soft" data-animate>
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img 
                        src="{{ Vite::asset('resources/img/erica-grenci-view-01-0000b.jpg') }}" 
                        alt="Spa" 
                        class="w-full h-40 object-cover"
                    >
                </div>
                <div class="w-12 h-12 rounded-full bg-cream flex items-center justify-center text-2xl">🌸</div>
                <div class="mt-3 font-serif text-xl text-brown">Spa</div>
                <p class="mt-2 text-brown/70">Signature therapies inspired by Filipino wellness.</p>
            </div>

            <!-- Dining -->
            <div class="rounded-2xl bg-white p-6 shadow-soft" data-animate>
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img 
                        src="{{ Vite::asset('resources/img/erica-grenci-restaurant-view-01.jpg') }}" 
                        alt="Dining" 
                        class="w-full h-40 object-cover"
                    >
                </div>
                <div class="w-12 h-12 rounded-full bg-cream flex items-center justify-center text-2xl">🍽️</div>
                <div class="mt-3 font-serif text-xl text-brown">Dining</div>
                <p class="mt-2 text-brown/70">Curated culinary experiences and premium lounges.</p>
            </div>

        </div>
    </div>
</section>


<section id="about" class="mt-24">
    <div class="max-w-screen-xl mx-auto px-8">
        <div class="rounded-2xl overflow-hidden bg-white relative">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,rgba(212,167,98,0.3),transparent_60%)]"></div>
            <div class="relative grid grid-cols-1 md:grid-cols-2">
                <div class="p-8 md:p-12" data-animate>
                    <h2 class="font-serif text-3xl text-brown">About the Collection</h2>
                    <p class="mt-4 text-brown/80 text-lg">Craftsmanship, culture, and hospitality in harmony. Warm earth tones and subtle gold accents compose serene spaces.</p>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl border p-4">
                            <div class="text-brown font-semibold">Curated Experiences</div>
                            <div class="text-brown/70 text-sm mt-1">Signature stays tailored per destination.</div>
                        </div>
                        <div class="rounded-xl border p-4">
                            <div class="text-brown font-semibold">Authentic Hospitality</div>
                            <div class="text-brown/70 text-sm mt-1">Warm service inspired by Filipino values.</div>
                        </div>
                    </div>
                </div>
                <div class="h-72 md:h-full">
                    <img src="{{ Vite::asset('resources/img/satchit-basu-final.jpg') }}" alt="Lobby" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="mt-24 mb-16">
    <div class="max-w-screen-xl mx-auto px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="rounded-2xl overflow-hidden">
                <img src="{{ Vite::asset('resources/img/daria-kologreeva-bajo-jardin-cycles-final-lr2.jpg') }}" alt="Seaview" class="w-full h-64 md:h-full object-cover">
            </div>
            <div class="bg-white rounded-2xl shadow-soft p-8" data-animate>
                <h2 class="font-serif text-3xl text-brown">Contact & Booking</h2>
                <form class="mt-6 space-y-4" action="{{ route('rooms.index') }}" method="GET">
                    <input type="text" name="name" placeholder="Name" class="w-full px-4 py-3 border rounded-xl" required>
                    <input type="email" name="email" placeholder="Email" class="w-full px-4 py-3 border rounded-xl" required>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="date" name="checkin" class="w-full px-4 py-3 border rounded-xl" required>
                        <input type="date" name="checkout" class="w-full px-4 py-3 border rounded-xl" required>
                    </div>
                    <button type="submit" class="inline-flex items-center px-6 py-3 rounded-xl bg-gold text-brown shadow-soft transition hover:scale-105">Book Now</button>
                    <div class="text-sm text-brown/70 mt-2">+63 123 456 7890 · Cebu, Philippines</div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection