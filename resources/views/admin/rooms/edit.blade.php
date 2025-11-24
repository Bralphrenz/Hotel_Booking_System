@extends('layouts.app')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold">Edit Room</h2>
      <a href="{{ route('admin.rooms.index') }}" class="text-sm text-indigo-600">Back to rooms</a>
    </div>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
      <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div>
          <label class="block text-sm font-medium text-gray-700">Hotel</label>
          <select name="hotel_id" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm" required>
            @foreach($hotels as $hotel)
              <option value="{{ $hotel->id }}" {{ old('hotel_id', $room->hotel_id) == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
            @endforeach
          </select>
          @error('hotel_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Room Number</label>
            <input name="room_number" value="{{ old('room_number', $room->room_number) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm" required>
            @error('room_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Room Type</label>
            <input name="room_type" value="{{ old('room_type', $room->room_type) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm" placeholder="single/double/suite">
            @error('room_type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Price Per Night</label>
            <input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
            @error('price_per_night') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Max Guests</label>
            <input type="number" name="max_guests" value="{{ old('max_guests', $room->max_guests) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
            @error('max_guests') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">{{ old('description', $room->description) }}</textarea>
            @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
              <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
              <option value="unavailable" {{ old('status', $room->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Image</label>
            <input type="file" name="image" class="mt-1 block w-full">
            @if($room->image)
              <div class="mt-2">
                <img src="{{ Storage::disk('public')->url($room->image) }}" alt="room" class="w-32 h-20 object-cover rounded">
              </div>
            @endif
            @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="mt-6 flex items-center justify-end">
          <a href="{{ route('admin.rooms.index') }}" class="mr-3 text-sm text-gray-600">Cancel</a>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Update Room</button>
        </div>
      </form>
    </div>
  </div>
@endsection
@extends('layouts.app')

@section('content')
  <h1 class="text-2xl font-bold">Edit Room {{ $room->room_number }}</h1>

  <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="mt-4 max-w-lg">
    @csrf @method('PUT')
    <label class="block">Room number</label>
    <input name="room_number" value="{{ $room->room_number }}" class="w-full p-2 border rounded" />

    <label class="block mt-2">Type</label>
    <input name="room_type" value="{{ $room->room_type }}" class="w-full p-2 border rounded" />

    <label class="block mt-2">Price per night</label>
    <input name="price_per_night" value="{{ $room->price_per_night }}" class="w-full p-2 border rounded" />

    <label class="block mt-2">Max guests</label>
    <input name="max_guests" value="{{ $room->max_guests }}" class="w-full p-2 border rounded" />

    <label class="block mt-2">Image</label>
    <input type="file" name="image" class="w-full" />

    <div class="mt-4">
      <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
    </div>
  </form>
@endsection
