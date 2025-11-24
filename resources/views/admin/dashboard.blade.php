@extends('layouts.app')

@section('content')
  <section id="admin-hero" class="relative h-40 md:h-48 rounded-2xl overflow-hidden">
    <img src="{{ Vite::asset('resources/img/anngelica-parent-theoffice-04.jpg') }}" alt="Admin" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/20"></div>
    <div class="relative z-10 h-full flex items-end">
      <div class="p-6 md:p-8">
        <h1 class="font-serif text-3xl text-white tracking-wide">Admin Dashboard</h1>
        <div class="mt-2 text-white/90">Overview and recent activity</div>
      </div>
    </div>
  </section>

  <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-2xl shadow-soft p-5">
      <div class="text-sm text-brown/70">Hotels</div>
      <div class="mt-1 text-3xl font-bold text-brown">{{ $totalHotels }}</div>
      <div class="mt-1 text-xs text-brown/60">Active {{ $activeHotels }}</div>
    </div>
    <div class="bg-white rounded-2xl shadow-soft p-5">
      <div class="text-sm text-brown/70">Rooms</div>
      <div class="mt-1 text-3xl font-bold text-brown">{{ $totalRooms }}</div>
      <div class="mt-1 text-xs text-brown/60">Available {{ $roomsAvailable }} · Unavailable {{ $roomsUnavailable }}</div>
    </div>
    <div class="bg-white rounded-2xl shadow-soft p-5">
      <div class="text-sm text-brown/70">Bookings</div>
      <div class="mt-1 text-3xl font-bold text-brown">{{ $totalBookings }}</div>
      <div class="mt-1 text-xs text-brown/60">Pending {{ $pending }} · Confirmed {{ $bookingsConfirmed }} · Cancelled {{ $bookingsCancelled }}</div>
    </div>
    <div class="bg-white rounded-2xl shadow-soft p-5">
      <div class="text-sm text-brown/70">Revenue</div>
      <div class="mt-1 text-3xl font-bold text-brown">@currency($revenueNet)</div>
      <div class="mt-1 text-xs text-brown/60">Paid @currency($revenuePaid) · Refunds @currency($revenueRefunds)</div>
    </div>
  </div>

  <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-soft p-6">
      <div class="flex items-center justify-between">
        <h2 class="font-serif text-2xl text-brown">Recent Bookings</h2>
        <a href="{{ route('admin.bookings.index') }}" class="text-brown/70 hover:text-brown text-sm">View all</a>
      </div>
      <div class="mt-4 overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="text-left text-brown/60">
              <th class="py-2 pr-4">#</th>
              <th class="py-2 pr-4">Guest</th>
              <th class="py-2 pr-4">Room</th>
              <th class="py-2 pr-4">Dates</th>
              <th class="py-2 pr-4">Status</th>
              <th class="py-2 pr-4">Total</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentBookings as $b)
              <tr class="border-t border-cream">
                <td class="py-2 pr-4">{{ $b->id }}</td>
                <td class="py-2 pr-4">{{ $b->user->name }}</td>
                <td class="py-2 pr-4">{{ $b->room->room_number }}</td>
                <td class="py-2 pr-4">{{ $b->check_in_date->toDateString() }} → {{ $b->check_out_date->toDateString() }}</td>
                <td class="py-2 pr-4">{{ ucfirst($b->booking_status) }}</td>
                <td class="py-2 pr-4">@currency($b->total_price)</td>
              </tr>
            @empty
              <tr><td class="py-3 text-brown/60" colspan="6">No recent bookings</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-soft p-6">
      <div class="flex items-center justify-between">
        <h2 class="font-serif text-2xl text-brown">Recent Rooms</h2>
        <a href="{{ route('admin.rooms.index') }}" class="text-brown/70 hover:text-brown text-sm">View all</a>
      </div>
      <div class="mt-4 space-y-3">
        @forelse($recentRooms as $r)
          <div class="flex items-center justify-between py-2 border-b border-cream">
            <div>
              <div class="text-brown font-medium">{{ $r->room_number }} — {{ ucfirst($r->room_type) }}</div>
              <div class="text-xs text-brown/60">Hotel: {{ optional($r->hotel)->name ?? '—' }}</div>
            </div>
            <div class="text-brown/80">@currency($r->price_per_night)</div>
          </div>
        @empty
          <div class="text-brown/60">No recent rooms</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="mt-8">
    <h2 class="text-xl font-semibold">Quick Actions</h2>
    <div class="mt-4 flex flex-col sm:flex-row gap-3">
      <a href="{{ route('admin.hotels.index') }}" class="inline-flex items-center px-4 py-2 bg-brown text-white rounded shadow">Manage Hotels</a>
      <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded shadow">Manage Rooms</a>
      <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded shadow">Manage Bookings</a>
      <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded shadow">View Public Site</a>
    </div>
  </div>
@endsection
