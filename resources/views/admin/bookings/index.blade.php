@extends('layouts.app')

@section('content')
  <h1 class="text-2xl font-bold">Manage Bookings</h1>
  <div class="mt-4 space-y-3">
    @foreach($bookings as $b)
      <div class="bg-white p-3 rounded flex justify-between items-center">
        <div>
          <div class="font-bold">#{{ $b->id }} — {{ $b->room->room_number }}</div>
          <div class="text-sm">{{ $b->user->name }} — {{ $b->check_in_date }} → {{ $b->check_out_date }}</div>
        </div>
        <div>
          <form method="POST" action="{{ route('admin.bookings.update_status', $b) }}">
            @csrf
            <select name="booking_status" class="p-1 border rounded">
              <option value="pending" @if($b->booking_status=='pending') selected @endif>Pending</option>
              <option value="confirmed" @if($b->booking_status=='confirmed') selected @endif>Confirmed</option>
              <option value="cancelled" @if($b->booking_status=='cancelled') selected @endif>Cancelled</option>
              <option value="completed" @if($b->booking_status=='completed') selected @endif>Completed</option>
            </select>
            <button class="ml-2 bg-blue-600 text-white px-2 py-1 rounded">Update</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
