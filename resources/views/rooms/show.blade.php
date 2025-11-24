@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto">
    <div class="mb-4 text-sm text-brown/70">
        <a href="{{ route('rooms.index') }}" class="hover:text-brown">Rooms</a>
        <span class="mx-2">›</span>
        <span>{{ ucfirst($room->room_type) }}</span>
        <span class="mx-2">›</span>
        <span>Room {{ $room->room_number }}</span>
    </div>

    <section id="hero" class="relative h-64 md:h-96 rounded-2xl overflow-hidden">
        @if($room->image)
            <img src="{{ Storage::disk('public')->url($room->image) }}" alt="{{ $room->room_number }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1505692794403-34d4982f3e4b?q=80&w=2400&auto=format&fit=crop" alt="Room" class="absolute inset-0 w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/20"></div>
        <div class="relative z-10 h-full flex items-end">
            <div class="p-6 md:p-8">
                <h1 class="font-serif text-3xl md:text-4xl text-white tracking-wide">{{ ucfirst($room->room_type) }} — Room {{ $room->room_number }}</h1>
                <div class="mt-3 flex items-center gap-4 text-white/90">
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30">@currency($room->price_per_night) / night</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30">Max {{ $room->max_guests }} guests</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white/20 ring-1 ring-white/30">{{ ucfirst($room->status) }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h2 class="font-serif text-2xl text-brown">Overview</h2>
                <p class="mt-4 text-brown/80">{{ $room->description ?: 'A thoughtfully appointed space balancing Filipino elegance and modern comfort.' }}</p>
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-xl bg-cream p-4 text-brown">Type: {{ ucfirst($room->room_type) }}</div>
                    <div class="rounded-xl bg-cream p-4 text-brown">Max guests: {{ $room->max_guests }}</div>
                    <div class="rounded-xl bg-cream p-4 text-brown">Rate: @currency($room->price_per_night) / night</div>
                </div>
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
                <div class="text-brown text-lg">@currency($room->price_per_night) / night</div>
                <div class="mt-4 flex flex-col gap-3">
                    @auth
                        <a href="{{ route('bookings.create', $room) }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-gold text-brown">Book Now</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-gold text-brown">Log in to Book</a>
                    @endauth
                    <a href="{{ route('rooms.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-cream text-brown border">Browse other rooms</a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-soft p-6" data-animate>
                <h3 class="font-serif text-xl text-brown">Highlights</h3>
                <ul class="mt-3 space-y-2 text-brown/80 text-sm">
                    <li>Spacious layout with warm earth tones</li>
                    <li>Serif headings and refined accents</li>
                    <li>Crafted for comfort and Filipino hospitality</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
