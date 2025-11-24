@extends('layouts.app')

@section('content')
<section id="rooms-hero" class="relative h-48 md:h-64 rounded-2xl overflow-hidden">
    <img src="{{ Vite::asset('resources/img/erica-grenci-restaurant-view-01.jpg') }}" alt="Rooms" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/20"></div>
    <div class="relative z-10 h-full flex items-end">
        <div class="p-6 md:p-8">
            <h1 class="font-serif text-3xl md:text-4xl text-white tracking-wide">Rooms & Suites</h1>
            <div class="mt-3 text-white/90">Showing {{ $rooms->total() }} rooms</div>
        </div>
    </div>
    </section>

    <div class="mt-8 bg-white rounded-2xl shadow-soft p-4 md:p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <form action="{{ route('rooms.index') }}" method="GET" class="flex-1 flex items-center gap-3">
                <input name="q" value="{{ request('q') }}" type="search" placeholder="Search rooms..." class="w-full px-4 py-3 border rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                <input name="min_price" value="{{ request('min_price') }}" type="number" min="0" placeholder="Min price" class="w-32 px-3 py-3 border rounded-xl">
                <input name="max_price" value="{{ request('max_price') }}" type="number" min="0" placeholder="Max price" class="w-32 px-3 py-3 border rounded-xl">
                <button type="submit" class="px-5 py-3 rounded-xl bg-gold text-brown">Filter</button>
            </form>
            <div class="flex items-center flex-wrap gap-2">
                <a href="{{ route('rooms.index') }}" class="px-3 py-2 rounded-xl {{ request()->filled('type') ? 'bg-cream text-brown border' : 'bg-brown text-white' }}">All</a>
                <a href="{{ route('rooms.type','deluxe-king') }}" class="px-3 py-2 rounded-xl bg-cream text-brown border">Deluxe King</a>
                <a href="{{ route('rooms.type','deluxe-twin') }}" class="px-3 py-2 rounded-xl bg-cream text-brown border">Deluxe Twin</a>
                <a href="{{ route('rooms.type','deluxe-seaview') }}" class="px-3 py-2 rounded-xl bg-cream text-brown border">Deluxe Seaview</a>
                <a href="{{ route('rooms.type','fili-suite') }}" class="px-3 py-2 rounded-xl bg-cream text-brown border">Fili Suite</a>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
            <div class="rounded-2xl overflow-hidden bg-white shadow-soft transition duration-300 hover:scale-105" data-animate>
                <div class="h-48 overflow-hidden">
                    @if($room->image)
                        <img src="{{ Storage::disk('public')->url($room->image) }}" alt="{{ $room->room_number }}" class="w-full h-full object-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1505692794403-34d4982f3e4b?q=80&w=1600&auto=format&fit=crop" alt="Room" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-5">
                    <h3 class="font-serif text-xl text-brown">{{ ucfirst($room->room_type) }}</h3>
                    <p class="mt-1 text-sm text-brown/70">Room {{ $room->room_number }} · Max {{ $room->max_guests }} guests</p>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="text-brown font-semibold">@currency($room->price_per_night) / night</div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-cream text-brown border">View</a>
                            @auth
                                <a href="{{ route('bookings.create', $room) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gold text-brown">Book</a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gold text-brown">Book</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">{{ $rooms->links() }}</div>
@endsection
