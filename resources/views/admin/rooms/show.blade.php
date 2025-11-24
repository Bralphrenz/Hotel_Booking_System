@extends('layouts.app')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-semibold">Room {{ $room->room_number }}</h2>
        <div class="text-sm text-gray-600">{{ ucfirst($room->room_type) }} • @currency($room->price_per_night) / night</div>
      </div>
      <div class="flex items-center space-x-3">
        <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600">Edit</a>
        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Delete this room?');">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </div>
    </div>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
      @if($room->image)
        <img src="{{ Storage::disk('public')->url($room->image) }}" alt="room image" class="w-full h-56 object-cover rounded">
      @endif

      <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <h3 class="font-semibold">Description</h3>
          <p class="mt-2 text-gray-700">{{ $room->description }}</p>
        </div>

        <div>
          <h3 class="font-semibold">Details</h3>
          <ul class="mt-2 text-gray-700 space-y-1">
            <li>Hotel: {{ optional($room->hotel)->name ?? '—' }}</li>
            <li>Max Guests: {{ $room->max_guests }}</li>
            <li>Status: {{ ucfirst($room->status) }}</li>
            <li>Created: {{ $room->created_at->toDateString() }}</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
@endsection
