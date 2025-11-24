<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $roomId = $this->route('room') ? $this->route('room')->id : null;

        return [
            'hotel_id' => 'required|exists:hotels,id',
            'room_number' => [
                'required',
                'string',
                Rule::unique('rooms', 'room_number')->ignore($roomId)->where(function ($q) {
                    return $q->where('hotel_id', $this->input('hotel_id'));
                }),
            ],
            'room_type' => 'required|string',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'max_guests' => 'required|integer|min:1',
            'status' => 'required|in:available,unavailable',
            'image' => 'nullable|image|max:2048',
        ];
    }
}
