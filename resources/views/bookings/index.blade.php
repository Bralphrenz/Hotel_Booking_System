@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">My Bookings</h1>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-50 text-green-700 rounded">{{ session('success') }}</div>
  @endif
  @if(session('info'))
    <div class="mb-4 p-3 bg-blue-50 text-blue-700 rounded">{{ session('info') }}</div>
  @endif
  @if($errors->any())
    <div class="mb-4 p-3 bg-red-50 text-red-700 rounded">{{ $errors->first() }}</div>
  @endif

  <div class="space-y-4">
    @foreach($bookings as $b)
      <div class="bg-white rounded-lg shadow p-4 flex items-center justify-between">
        <div>
          <div class="font-semibold">#{{ $b->id }} — {{ $b->room->room_number }} ({{ ucfirst($b->room->room_type) }})</div>
          <div class="text-sm text-gray-600">{{ $b->check_in_date }} → {{ $b->check_out_date }}</div>
          <div class="text-sm text-gray-600">Total: @currency($b->total_price) • Guests: {{ $b->guests ?? 1 }}</div>
        </div>
        <div class="flex items-center space-x-3">
          <a href="{{ route('bookings.show', $b) }}" class="text-indigo-600">View</a>
          @if($b->booking_status !== 'cancelled' && (auth()->user()->isAdmin() || auth()->user()->id === $b->user_id))
            <form method="POST" action="{{ route('bookings.cancel', $b) }}" onsubmit="return handleCancel(event, {{ $b->payment_status==='paid' ? 'true' : 'false' }}, {{ $b->id }})">
              @csrf
              <input type="hidden" name="reason">
              <button class="text-red-600">Cancel</button>
            </form>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-6">{{ $bookings->links() }}</div>
@endsection

<script>
function handleCancel(e, paid, id) {
  if (!confirm('Cancel booking #' + id + ' and remove it from your list?')) { e.preventDefault(); return false; }
  if (paid) {
    var r = prompt('Please tell us why you want to cancel:');
    if (!r) { e.preventDefault(); return false; }
    var f = e.target; var inp = f.querySelector('input[name="reason"]'); if (inp) inp.value = r;
  }
  return true;
}
</script>
