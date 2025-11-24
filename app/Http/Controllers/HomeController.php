<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $listedRooms = Room::query()
            ->with('hotel')
            ->where('status', Room::STATUS_AVAILABLE)
            ->orderBy('price_per_night')
            ->limit(16)
            ->get();
        return view('home', compact('listedRooms'));
    }
}