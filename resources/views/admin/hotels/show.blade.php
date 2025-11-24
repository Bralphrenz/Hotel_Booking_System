@extends('layouts.app')

@section('content')
  <div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-semibold">{{ $hotel->name }}</h2>
        <div class="text-sm text-gray-600">{{ $hotel->address }}</div>
      </div>
      <div class="flex items-center space-x-3">
        <a href="{{ route('admin.hotels.edit', $hotel) }}" class="text-indigo-600">Edit</a>
        <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" onsubmit="return confirm('Delete this hotel?');">
          @csrf @method('DELETE')
          <button class="text-red-600">Delete</button>
        </form>
      </div>
    </div>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
      @if($hotel->image)
        <img src="{{ Storage::disk('public')->url($hotel->image) }}" alt="hotel image" class="w-full h-56 object-cover rounded">
      @endif

      <div class="mt-4">
        <h3 class="font-semibold">Description</h3>
        <p class="mt-2 text-gray-700">{{ $hotel->description }}</p>
      </div>
    </div>

    <div class="mt-8">
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-semibold">Rooms</h3>
        <a href="{{ route('admin.rooms.create') }}?hotel_id={{ $hotel->id }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-md">Add Room</a>
      </div>

      <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
          <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
              <div>
                <div class="font-semibold">{{ $room->room_number }} — {{ ucfirst($room->room_type) }}</div>
                <div class="text-sm text-gray-600">@currency($room->price_per_night) / night</div>
              </div>
              <div class="text-right">
                <a href="{{ route('admin.rooms.show', $room) }}" class="text-gray-700 mr-3">View</a>
                <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600">Edit</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4">{{ $rooms->links() }}</div>
    </div>
  </div>
@endsection