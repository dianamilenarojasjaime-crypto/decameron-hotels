<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\City;
use App\Models\RoomType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Catalogos de solo lectura: ciudades, tipos de habitacion
 * y acomodaciones validas por tipo (matriz del enunciado).
 */
class CatalogController extends Controller
{
    public function cities(): JsonResponse
    {
        return response()->json([
            'data' => City::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function roomTypes(): JsonResponse
    {
        $types = RoomType::query()
            ->with('accommodations:id,name')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'data' => $types->map(fn (RoomType $type) => [
                'id' => $type->id,
                'name' => $type->name,
                'accommodations' => $type->accommodations
                    ->map(fn (Accommodation $accommodation) => [
                        'id' => $accommodation->id,
                        'name' => $accommodation->name,
                    ])
                    ->values(),
            ]),
        ]);
    }

    public function accommodations(): JsonResponse
    {
        return response()->json([
            'data' => Accommodation::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function accommodationsFor(Request $request, RoomType $roomType): JsonResponse
    {
        $accommodations = $roomType->accommodations()
            ->orderBy('name')
            ->get(['accommodations.id', 'accommodations.name']);

        return response()->json(['data' => $accommodations]);
    }
}
