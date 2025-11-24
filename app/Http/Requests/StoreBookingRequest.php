<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Room;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    public function rules(): array
    {
        $maxGuests = null;
        $roomId = $this->input('room_id');
        if ($roomId) {
            $room = Room::find($roomId);
            if ($room) {
                $maxGuests = $room->max_guests;
            }
        }

        return [
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'guests' => 'nullable|integer|min:1'.($maxGuests ? '|max:'.$maxGuests : ''),
        ];
    }
}
