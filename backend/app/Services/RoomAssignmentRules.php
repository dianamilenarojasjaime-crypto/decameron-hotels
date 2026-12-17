<?php

namespace App\Services;

/**
 * Regla de negocio pura (SRP): define que acomodaciones son validas
 * para cada tipo de habitacion del enunciado Decameron.
 *
 *  ESTANDAR -> SENCILLA | DOBLE
 *  JUNIOR   -> TRIPLE | CUADRUPLE
 *  SUITE    -> SENCILLA | DOBLE | TRIPLE
 */
class RoomAssignmentRules
{
    public const ALLOWED_MAP = [
        'ESTANDAR' => ['SENCILLA', 'DOBLE'],
        'JUNIOR' => ['TRIPLE', 'CUADRUPLE'],
        'SUITE' => ['SENCILLA', 'DOBLE', 'TRIPLE'],
    ];

    /**
     * Indica si la combinacion tipo-acomodacion es permitida.
     */
    public function allows(string $roomType, string $accommodation): bool
    {
        $validAccommodations = self::ALLOWED_MAP[strtoupper(trim($roomType))] ?? [];

        return in_array(strtoupper(trim($accommodation)), $validAccommodations, true);
    }

    /**
     * Acomodaciones validas para un tipo de habitacion.
     *
     * @return array<int, string>
     */
    public function accommodationsFor(string $roomType): array
    {
        return self::ALLOWED_MAP[strtoupper(trim($roomType))] ?? [];
    }
}
