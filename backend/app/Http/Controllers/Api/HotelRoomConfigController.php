<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRoomConfigRequest;
use App\Models\HotelRoomConfig;
use App\Services\HotelService;
use Illuminate\Http\JsonResponse;

class HotelRoomConfigController extends Controller
{
    public function __construct(private readonly HotelService $service)
    {
    }

    /**
     * PUT/PATCH /api/room-configs/{config} - Actualizar cantidad.
     */
    public function update(UpdateRoomConfigRequest $request, HotelRoomConfig $roomConfig): JsonResponse
    {
        $config = $this->service->updateRoomConfig($roomConfig, $request->validated());
        $config->load(['roomType', 'accommodation']);

        return response()->json([
            'data' => [
                'id' => $config->id,
                'hotel_id' => $config->hotel_id,
                'room_type' => $config->roomType->name,
                'accommodation' => $config->accommodation->name,
                'quantity' => $config->quantity,
            ],
        ]);
    }

    /**
     * DELETE /api/room-configs/{config} - Eliminar configuracion.
     */
    public function destroy(HotelRoomConfig $roomConfig): JsonResponse
    {
        $this->service->deleteRoomConfig($roomConfig);

        return response()->json(['message' => 'Configuracion eliminada correctamente.']);
    }
}
