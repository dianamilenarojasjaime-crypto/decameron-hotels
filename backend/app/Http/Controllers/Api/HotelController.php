<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelRequest;
use App\Http\Requests\StoreRoomConfigRequest;
use App\Http\Requests\UpdateHotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Services\HotelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HotelController extends Controller
{
    public function __construct(private readonly HotelService $service)
    {
    }

    /**
     * GET /api/hotels - Listado paginado de hoteles.
     */
    public function index(): AnonymousResourceCollection
    {
        return HotelResource::collection(
            Hotel::query()
                ->with(['city', 'roomConfigs.roomType', 'roomConfigs.accommodation'])
                ->orderBy('name')
                ->paginate(15)
        );
    }

    /**
     * GET /api/hotels/{hotel} - Detalle de un hotel.
     */
    public function show(Hotel $hotel): HotelResource
    {
        $hotel->load(['city', 'roomConfigs.roomType', 'roomConfigs.accommodation']);

        return new HotelResource($hotel);
    }

    /**
     * POST /api/hotels - Crear hotel.
     */
    public function store(StoreHotelRequest $request): HotelResource
    {
        $hotel = $this->service->createHotel($request->validated());

        return (new HotelResource($hotel->load('city')))->response()->setStatusCode(201);
    }

    /**
     * PUT/PATCH /api/hotels/{hotel} - Actualizar hotel.
     */
    public function update(UpdateHotelRequest $request, Hotel $hotel): HotelResource
    {
        $hotel = $this->service->updateHotel($hotel, $request->validated());

        return new HotelResource($hotel->load(['city', 'roomConfigs.roomType', 'roomConfigs.accommodation']));
    }

    /**
     * DELETE /api/hotels/{hotel} - Eliminar hotel.
     */
    public function destroy(Hotel $hotel): JsonResponse
    {
        $this->service->deleteHotelCascade($hotel);

        return response()->json(['message' => 'Hotel eliminado correctamente.'], 200);
    }

    /**
     * POST /api/hotels/{hotel}/room-configs - Asignar tipo + acomodacion.
     */
    public function addRoomConfig(StoreRoomConfigRequest $request, Hotel $hotel)
    {
        $config = $this->service->addRoomConfig($hotel, $request->validated());

        $config->load(['roomType', 'accommodation']);

        return response()->json([
            'data' => [
                'id' => $config->id,
                'hotel_id' => $config->hotel_id,
                'room_type' => $config->roomType->name,
                'accommodation' => $config->accommodation->name,
                'quantity' => $config->quantity,
            ],
        ], 201);
    }
}
