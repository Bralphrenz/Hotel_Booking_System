@extends('layouts.app')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-semibold">Edit Hotel</h2>
      <a href="{{ route('admin.hotels.index') }}" class="text-sm text-indigo-600">Back to hotels</a>
    </div>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
      <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input name="name" value="{{ old('name', $hotel->name) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm" required>
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Address</label>
            <input name="address" value="{{ old('address', $hotel->address) }}" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
            @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">{{ old('description', $hotel->description) }}</textarea>
            @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-full rounded-md border-gray-200 shadow-sm">
              <option value="active" {{ old('status', $hotel->status) == 'active' ? 'selected' : '' }}>Active</option>
              <option value="inactive" {{ old('status', $hotel->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Image</label>
            <input type="file" name="image" class="mt-1 block w-full">
            @if($hotel->image)
              <div class="mt-2">
                <img src="{{ Storage::disk('public')->url($hotel->image) }}" alt="hotel" class="w-32 h-20 object-cover rounded">
              </div>
            @endif
            @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="mt-6 flex items-center justify-end">
          <a href="{{ route('admin.hotels.index') }}" class="mr-3 text-sm text-gray-600">Cancel</a>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Update Hotel</button>
        </div>
      </form>
    </div>
  </div>
@endsection