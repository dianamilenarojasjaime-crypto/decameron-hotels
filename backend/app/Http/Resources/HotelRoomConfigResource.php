<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelRoomConfigResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'room_type_id' => $this->room_type_id,
            'room_type' => $this->whenLoaded('roomType', fn () => $this->roomType->name),
            'accommodation_id' => $this->accommodation_id,
            'accommodation' => $this->whenLoaded('accommodation', fn () => $this->accommodation->name),
            'quantity' => $this->quantity,
        ];
    }
}
