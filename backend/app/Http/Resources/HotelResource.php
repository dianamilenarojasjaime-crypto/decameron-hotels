<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'nit' => $this->nit,
            'max_rooms' => $this->max_rooms,
            'city' => $this->whenLoaded('city', fn () => [
                'id' => $this->city->id,
                'name' => $this->city->name,
            ]),
            'configured_rooms' => $this->whenLoaded(
                'roomConfigs',
                fn () => (int) $this->roomConfigs->sum('quantity')
            ),
            'room_configs' => HotelRoomConfigResource::collection(
                $this->whenLoaded('roomConfigs')
            ),
        ];
    }
}
