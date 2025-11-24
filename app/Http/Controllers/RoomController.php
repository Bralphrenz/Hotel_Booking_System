<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->filled('hotel_id')) {
            $query->where('hotel_id', $request->query('hotel_id'));
        }

        if ($request->filled('type')) {
            $query->where('room_type', $request->query('type'));
        }

        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($w) use ($q) {
                $w->where('room_number', 'like', "%$q%")
                  ->orWhere('room_type', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%");
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price_per_night', '>=', $request->query('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->query('max_price'));
        }

        $rooms = $query->paginate(12)->withQueryString();

        return view('rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    public function type(Request $request, string $type)
    {
        $map = [
            'deluxe-king' => 'Deluxe King',
            'deluxe-twin' => 'Deluxe Twin',
            'deluxe-seaview' => 'Deluxe Seaview',
            'fili-suite' => 'Fili Suite',
        ];

        $value = $map[strtolower($type)] ?? $type;

        $request->merge(['type' => $value]);

        return $this->index($request);
    }
}
