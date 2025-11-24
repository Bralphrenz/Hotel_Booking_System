<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $pending = Booking::where('booking_status', Booking::STATUS_PENDING)->count();
        $totalHotels = Hotel::count();
        $activeHotels = Hotel::where('status', 'active')->count();
        $roomsAvailable = Room::where('status', 'available')->count();
        $roomsUnavailable = Room::where('status', 'unavailable')->count();
        $bookingsConfirmed = Booking::where('booking_status', Booking::STATUS_CONFIRMED)->count();
        $bookingsCancelled = Booking::where('booking_status', Booking::STATUS_CANCELLED)->count();
        $bookingsCompleted = Booking::where('booking_status', Booking::STATUS_COMPLETED)->count();
        $revenuePaid = \App\Models\Payment::where('payment_method', '!=', 'refund')->sum('amount');
        $revenueRefunds = \App\Models\Payment::where('payment_method', 'refund')->sum('amount');
        $revenueNet = $revenuePaid + $revenueRefunds;
        $recentBookings = Booking::with('room', 'user')->latest()->limit(6)->get();
        $recentRooms = Room::with('hotel')->latest()->limit(6)->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'totalBookings',
            'pending',
            'totalHotels',
            'activeHotels',
            'roomsAvailable',
            'roomsUnavailable',
            'bookingsConfirmed',
            'bookingsCancelled',
            'bookingsCompleted',
            'revenuePaid',
            'revenueRefunds',
            'revenueNet',
            'recentBookings',
            'recentRooms'
        ));
    }

    public function roomsIndex()
    {
        $rooms = Room::with('hotel')->paginate(20);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function roomsCreate()
    {
        $hotels = Hotel::orderBy('name')->get();
        return view('admin.rooms.create', compact('hotels'));
    }

    public function roomsShow(Room $room)
    {
        return view('admin.rooms.show', compact('room'));
    }

    public function roomsStore(StoreRoomRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('rooms', 'public');
            $data['image'] = $path;
        }

        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created');
    }

    public function roomsEdit(Room $room)
    {
        $hotels = Hotel::orderBy('name')->get();
        return view('admin.rooms.edit', compact('room', 'hotels'));
    }

    public function roomsUpdate(UpdateRoomRequest $request, Room $room)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('rooms', 'public');
            $data['image'] = $path;
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
        }
        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated');
    }

    public function roomsDestroy(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted');
    }

    public function bookingsIndex()
    {
        $bookings = Booking::with('user', 'room')->paginate(30);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function bookingsUpdateStatus(Request $request, Booking $booking)
    {
        $request->validate(['booking_status' => 'required|in:pending,confirmed,cancelled,completed']);
        $booking->update(['booking_status' => $request->input('booking_status')]);

        return back()->with('success', 'Booking status updated');
    }
    // Hotels CRUD
    public function hotelsIndex()
    {
        $hotels = Hotel::withCount('rooms')->paginate(20);
        return view('admin.hotels.index', compact('hotels'));
    }

    public function hotelsCreate()
    {
        return view('admin.hotels.create');
    }

    public function hotelsStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel = Hotel::create($data);
        return redirect()->route('admin.hotels.show', $hotel)->with('success', 'Hotel created');
    }

    public function hotelsShow(Hotel $hotel)
    {
        $rooms = $hotel->rooms()->paginate(20);
        return view('admin.hotels.show', compact('hotel', 'rooms'));
    }

    public function hotelsEdit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function hotelsUpdate(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel->update($data);
        return redirect()->route('admin.hotels.show', $hotel)->with('success', 'Hotel updated');
    }

    public function hotelsDestroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('admin.hotels.index')->with('success', 'Hotel deleted');
    }
}
