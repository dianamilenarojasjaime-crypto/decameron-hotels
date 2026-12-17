<?php

namespace Tests\Unit;

use App\Services\RoomAssignmentRules;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Prueba unitaria pura de la matriz tipo-acomodacion del enunciado.
 * No requiere base de datos.
 */
class RoomAssignmentRulesTest extends TestCase
{
    private RoomAssignmentRules $rules;

    protected function setUp(): void
    {
        parent::setUp();
        $this->rules = new RoomAssignmentRules;
    }

    public static function validCombinations(): array
    {
        return [
            'ESTANDAR + SENCILLA' => ['ESTANDAR', 'SENCILLA'],
            'ESTANDAR + DOBLE' => ['ESTANDAR', 'DOBLE'],
            'JUNIOR + TRIPLE' => ['JUNIOR', 'TRIPLE'],
            'JUNIOR + CUADRUPLE' => ['JUNIOR', 'CUADRUPLE'],
            'SUITE + SENCILLA' => ['SUITE', 'SENCILLA'],
            'SUITE + DOBLE' => ['SUITE', 'DOBLE'],
            'SUITE + TRIPLE' => ['SUITE', 'TRIPLE'],
        ];
    }

    public static function invalidCombinations(): array
    {
        return [
            'ESTANDAR + TRIPLE' => ['ESTANDAR', 'TRIPLE'],
            'ESTANDAR + CUADRUPLE' => ['ESTANDAR', 'CUADRUPLE'],
            'JUNIOR + SENCILLA' => ['JUNIOR', 'SENCILLA'],
            'JUNIOR + DOBLE' => ['JUNIOR', 'DOBLE'],
            'SUITE + CUADRUPLE' => ['SUITE', 'CUADRUPLE'],
            'TIPO INEXISTENTE' => ['PRESIDENCIAL', 'SENCILLA'],
        ];
    }

    #[DataProvider('validCombinations')]
    public function test_permite_combinaciones_validas(string $type, string $accommodation): void
    {
        $this->assertTrue($this->rules->allows($type, $accommodation));
    }

    #[DataProvider('invalidCombinations')]
    public function test_rechaza_combinaciones_invalidas(string $type, string $accommodation): void
    {
        $this->assertFalse($this->rules->allows($type, $accommodation));
    }

    public function test_acomodaciones_validas_por_tipo(): void
    {
        $this->assertSame(['SENCILLA', 'DOBLE'], $this->rules->accommodationsFor('ESTANDAR'));
        $this->assertSame(['TRIPLE', 'CUADRUPLE'], $this->rules->accommodationsFor('JUNIOR'));
        $this->assertSame(['SENCILLA', 'DOBLE', 'TRIPLE'], $this->rules->accommodationsFor('SUITE'));
        $this->assertSame([], $this->rules->accommodationsFor('PRESIDENCIAL'));
    }

    public function test_es_insensible_a_mayusculas_y_espacios(): void
    {
        $this->assertTrue($this->rules->allows('  estandar ', ' sencilla '));
    }
}
