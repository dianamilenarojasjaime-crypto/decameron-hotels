<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\City;
use App\Models\RoomType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Puebla los catalogos y la matriz de combinaciones validas:
 *  - ESTANDAR  -> SENCILLA, DOBLE
 *  - JUNIOR    -> TRIPLE, CUADRUPLE
 *  - SUITE     -> SENCILLA, DOBLE, TRIPLE
 */
class CatalogSeeder extends Seeder
{
    public const ACCOMMODATIONS = ['SENCILLA', 'DOBLE', 'TRIPLE', 'CUADRUPLE'];

    public const ALLOWED_MAP = [
        'ESTANDAR' => ['SENCILLA', 'DOBLE'],
        'JUNIOR' => ['TRIPLE', 'CUADRUPLE'],
        'SUITE' => ['SENCILLA', 'DOBLE', 'TRIPLE'],
    ];

    public function run(): void
    {
        $cities = ['CARTAGENA', 'BOGOTA', 'MEDELLIN', 'CALI', 'BARRANQUILLA',
            'SANTA MARTA', 'SAN ANDRES', 'PEREIRA', 'BUCARAMANGA', 'CUCUTA'];

        foreach ($cities as $city) {
            City::query()->firstOrCreate(['name' => $city]);
        }

        foreach (array_keys(self::ALLOWED_MAP) as $type) {
            RoomType::query()->firstOrCreate(['name' => $type]);
        }

        foreach (self::ACCOMMODATIONS as $accommodation) {
            Accommodation::query()->firstOrCreate(['name' => $accommodation]);
        }

        $accommodationIds = Accommodation::query()->pluck('id', 'name');

        foreach (self::ALLOWED_MAP as $typeName => $accommodationNames) {
            $roomType = RoomType::query()->where('name', $typeName)->firstOrFail();

            $existing = $roomType->accommodations()->pluck('accommodations.id')->all();
            $toAttach = Collection::make($accommodationNames)
                ->map(fn (string $name) => $accommodationIds[$name])
                ->diff($existing)
                ->all();

            $roomType->accommodations()->attach($toAttach);
        }
    }
}
