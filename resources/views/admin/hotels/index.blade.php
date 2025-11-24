@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Hotels</h1>
    <a href="{{ route('admin.hotels.create') }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-md">Create Hotel</a>
  </div>

  <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($hotels as $hotel)
      <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
          <div>
            <div class="font-semibold">{{ $hotel->name }}</div>
            <div class="text-sm text-gray-600">{{ $hotel->address }}</div>
            <div class="text-xs text-gray-500">Rooms: {{ $hotel->rooms_count }}</div>
          </div>
          <div class="text-right">
            <a href="{{ route('admin.hotels.show', $hotel) }}" class="text-gray-700 mr-3">View</a>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="text-indigo-600">Edit</a>
            <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" class="inline">@csrf @method('DELETE')
              <button class="ml-3 text-red-600">Delete</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-6">{{ $hotels->links() }}</div>
@endsection