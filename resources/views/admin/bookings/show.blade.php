@extends('layouts.app')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-semibold">Booking #{{ $booking->id }}</h2>
        <div class="text-sm text-gray-600">Room {{ $booking->room->room_number }} • {{ $booking->user->name }}</div>
      </div>
      <div class="flex items-center space-x-3">
        @if($booking->payment_status != 'paid')
          <form action="{{ route('bookings.pay', $booking) }}" method="POST">
            @csrf
            <button class="px-3 py-2 bg-green-600 text-white rounded">Mark Paid</button>
          </form>
        @endif
      </div>
    </div>

    <div class="mt-6 bg-white p-6 rounded-lg shadow">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <h3 class="font-semibold">Guest</h3>
          <p class="mt-2 text-gray-700">{{ $booking->user->name }} • {{ $booking->user->email }}</p>

          <h3 class="mt-4 font-semibold">Dates</h3>
          <p class="mt-2 text-gray-700">{{ $booking->check_in_date->toDateString() }} → {{ $booking->check_out_date->toDateString() }}</p>
        </div>

        <div>
          <h3 class="font-semibold">Payment</h3>
          <p class="mt-2 text-gray-700">Status: {{ ucfirst($booking->payment_status) }}</p>
          <p class="mt-2 text-gray-700">Total: @currency($booking->total_price)</p>

          <h3 class="mt-4 font-semibold">Booking Status</h3>
          <p class="mt-2 text-gray-700">{{ ucfirst($booking->booking_status) }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
