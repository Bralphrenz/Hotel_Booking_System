@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Rooms</h1>
    <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-md">Create Room</a>
  </div>

  <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($rooms as $room)
      <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <div class="font-semibold">{{ $room->room_number }} — {{ ucfirst($room->room_type) }}</div>
            <div class="text-xs text-gray-500">Hotel: {{ optional($room->hotel)->name ?? '—' }}</div>
            <div class="text-sm text-gray-600">@currency($room->price_per_night) / night</div>
          </div>
          <div class="text-right">
            <a href="{{ route('admin.rooms.show', $room) }}" class="text-gray-700 mr-3">View</a>
            <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600">Edit</a>
            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline">@csrf @method('DELETE')
              <button class="ml-3 text-red-600">Delete</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-6">{{ $rooms->links() }}</div>
@endsection
