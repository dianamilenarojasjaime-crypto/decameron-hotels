<?php

namespace App\Services;

use App\Models\Accommodation;
use App\Models\Hotel;
use App\Models\HotelRoomConfig;
use App\Models\RoomType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Casos de uso del dominio de hoteles. Centraliza las reglas de aceptacion:
 * hoteles unicos, combinaciones tipo-acomodacion validas y no repetidas,
 * y capacidad maxima de habitaciones por hotel.
 */
class HotelService
{
    public function __construct(private readonly RoomAssignmentRules $rules)
    {
    }

    /**
     * Crea un hotel garantizando unicidad de nombre y NIT.
     */
    public function createHotel(array $data): Hotel
    {
        $this->assertHotelUnique($data['name'], $data['nit']);

        return Hotel::query()->create($data);
    }

    /**
     * Actualiza un hotel manteniendo unicidad de nombre y NIT.
     */
    public function updateHotel(Hotel $hotel, array $data): Hotel
    {
        $name = $data['name'] ?? $hotel->name;
        $nit = $data['nit'] ?? $hotel->nit;
        $this->assertHotelUnique($name, $nit, $hotel->id);

        $hotel->update($data);

        return $hotel->refresh();
    }

    /**
     * Asigna una configuracion de habitaciones (tipo + acomodacion + cantidad).
     *
     * Reglas:
     *  1) La combinacion debe ser valida para el tipo (matriz del enunciado).
     *  2) La combinacion no debe repetirse para el mismo hotel.
     *  3) La cantidad total configurada no puede superar max_rooms del hotel.
     */
    public function addRoomConfig(Hotel $hotel, array $data): HotelRoomConfig
    {
        /** @var RoomType|null $roomType */
        $roomType = RoomType::query()->find($data['room_type_id']);

        /** @var Accommodation|null $accommodation */
        $accommodation = Accommodation::query()->find($data['accommodation_id']);

        if ($roomType === null || $accommodation === null) {
            throw ValidationException::withMessages([
                'room_type_id' => ['El tipo de habitacion o la acomodacion indicada no existen.'],
            ]);
        }

        if (! $this->rules->allows($roomType->name, $accommodation->name)) {
            throw ValidationException::withMessages([
                'accommodation_id' => [
                    sprintf(
                        'La acomodacion %s no es valida para el tipo %s. Validas: %s.',
                        $accommodation->name,
                        $roomType->name,
                        implode(', ', $this->rules->accommodationsFor($roomType->name)),
                    ),
                ],
            ]);
        }

        $exists = HotelRoomConfig::query()
            ->where('hotel_id', $hotel->id)
            ->where('room_type_id', $roomType->id)
            ->where('accommodation_id', $accommodation->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'accommodation_id' => [
                    'Ya existe una configuracion con ese tipo de habitacion y acomodacion para este hotel.',
                ],
            ]);
        }

        $this->assertCapacity($hotel, (int) $data['quantity']);

        return HotelRoomConfig::query()->create([
            'hotel_id' => $hotel->id,
            'room_type_id' => $roomType->id,
            'accommodation_id' => $accommodation->id,
            'quantity' => (int) $data['quantity'],
        ]);
    }

    /**
     * Actualiza la cantidad de una configuracion validando capacidad.
     */
    public function updateRoomConfig(HotelRoomConfig $config, array $data): HotelRoomConfig
    {
        if (isset($data['quantity'])) {
            $hotel = $config->hotel;
            $delta = (int) $data['quantity'] - $config->quantity;

            if ($delta > 0) {
                $this->assertCapacity($hotel, $delta);
            }

            $config->quantity = (int) $data['quantity'];
        }

        $config->save();

        return $config->refresh();
    }

    public function deleteRoomConfig(HotelRoomConfig $config): void
    {
        $config->delete();
    }

    /**
     * Elimina el hotel y sus configuraciones de habitaciones (transaccional).
     */
    public function deleteHotelCascade(Hotel $hotel): void
    {
        DB::transaction(function () use ($hotel): void {
            $hotel->roomConfigs()->delete();
            $hotel->delete();
        });
    }

    private function assertHotelUnique(string $name, string $nit, ?int $ignoreId = null): void
    {
        $duplicated = Hotel::query()
            ->where(function ($query) use ($name, $nit) {
                $query->where('name', $name)->orWhere('nit', $nit);
            })
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplicated) {
            throw ValidationException::withMessages([
                'name' => ['Ya existe un hotel con el mismo nombre o NIT.'],
            ]);
        }
    }

    private function assertCapacity(Hotel $hotel, int $additionalRooms): void
    {
        $configured = $hotel->configuredRooms();
        $projected = $configured + $additionalRooms;

        if ($projected > $hotel->max_rooms) {
            throw ValidationException::withMessages([
                'quantity' => [
                    sprintf(
                        'La cantidad excede el maximo de habitaciones del hotel (%d configuradas + %d nuevas > %d permitidas).',
                        $configured,
                        $additionalRooms,
                        $hotel->max_rooms,
                    ),
                ],
            ]);
        }
    }
}
