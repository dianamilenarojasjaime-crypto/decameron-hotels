<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\City;
use App\Models\Hotel;
use App\Models\RoomType;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de integracion del API REST de hoteles sobre SQLite en memoria.
 */
class HotelApiTest extends TestCase
{
    use RefreshDatabase;

    private City $cartagena;

    private RoomType $estandar;

    private RoomType $junior;

    private RoomType $suite;

    private Accommodation $sencilla;

    private Accommodation $triple;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CatalogSeeder::class);

        $this->cartagena = City::query()->where('name', 'CARTAGENA')->firstOrFail();
        $this->estandar = RoomType::query()->where('name', 'ESTANDAR')->firstOrFail();
        $this->junior = RoomType::query()->where('name', 'JUNIOR')->firstOrFail();
        $this->suite = RoomType::query()->where('name', 'SUITE')->firstOrFail();
        $this->sencilla = Accommodation::query()->where('name', 'SENCILLA')->firstOrFail();
        $this->triple = Accommodation::query()->where('name', 'TRIPLE')->firstOrFail();
    }

    /** Datos del hotel ejemplo del enunciado. */
    private function hotelPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'DECAMERON CARTAGENA',
            'address' => 'CALLE 23 58-25',
            'city_id' => $this->cartagena->id,
            'nit' => '12345678-9',
            'max_rooms' => 42,
        ], $overrides);
    }

    public function test_crea_un_hotel_correctamente(): void
    {
        $response = $this->postJson('/api/hotels', $this->hotelPayload());

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'DECAMERON CARTAGENA')
            ->assertJsonPath('data.nit', '12345678-9')
            ->assertJsonPath('data.max_rooms', 42)
            ->assertJsonPath('data.city.name', 'CARTAGENA');

        $this->assertDatabaseHas('hotels', ['nit' => '12345678-9']);
    }

    public function test_rechaza_hotel_con_campos_invalidos(): void
    {
        $response = $this->postJson('/api/hotels', [
            'name' => '',
            'address' => '',
            'city_id' => 99999,
            'nit' => '',
            'max_rooms' => 0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'address', 'city_id', 'nit', 'max_rooms']);
    }

    public function test_no_permite_hoteles_repetidos_por_nombre_o_nit(): void
    {
        $this->postJson('/api/hotels', $this->hotelPayload())->assertStatus(201);

        $repeatedName = $this->postJson('/api/hotels', $this->hotelPayload([
            'nit' => '98765432-1',
        ]));
        $repeatedName->assertStatus(422);

        $repeatedNit = $this->postJson('/api/hotels', $this->hotelPayload([
            'name' => 'DECAMERON BARRANQUILLA',
        ]));
        $repeatedNit->assertStatus(422);
    }

    public function test_asigna_configuraciones_validas_y_cumple_el_ejemplo_del_enunciado(): void
    {
        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload())->json('data.id');

        $doble = Accommodation::query()->where('name', 'DOBLE')->firstOrFail();

        foreach ([
            [$this->estandar->id, $this->sencilla->id, 25],
            [$this->junior->id, $this->triple->id, 12],
            [$this->estandar->id, $doble->id, 5],
        ] as [$typeId, $accommodationId, $quantity]) {
            $this->postJson("/api/hotels/{$hotelId}/room-configs", [
                'room_type_id' => $typeId,
                'accommodation_id' => $accommodationId,
                'quantity' => $quantity,
            ])->assertStatus(201);
        }

        $show = $this->getJson("/api/hotels/{$hotelId}");
        $show->assertStatus(200)
            ->assertJsonPath('data.configured_rooms', 42)
            ->assertJsonCount(3, 'data.room_configs');
    }

    public function test_rechaza_acomodacion_invalida_para_el_tipo(): void
    {
        $cuadruple = Accommodation::query()->where('name', 'CUADRUPLE')->firstOrFail();

        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload())->json('data.id');

        $response = $this->postJson("/api/hotels/{$hotelId}/room-configs", [
            'room_type_id' => $this->estandar->id,
            'accommodation_id' => $cuadruple->id,
            'quantity' => 5,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation_id']);
    }

    public function test_rechaza_combinacion_repetida_para_el_mismo_hotel(): void
    {
        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload())->json('data.id');

        $payload = [
            'room_type_id' => $this->suite->id,
            'accommodation_id' => $this->sencilla->id,
            'quantity' => 3,
        ];

        $this->postJson("/api/hotels/{$hotelId}/room-configs", $payload)->assertStatus(201);

        $this->postJson("/api/hotels/{$hotelId}/room-configs", $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation_id']);
    }

    public function test_rechaza_configuracion_que_supera_el_maximo_de_habitaciones(): void
    {
        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload([
            'max_rooms' => 30,
        ]))->json('data.id');

        $this->postJson("/api/hotels/{$hotelId}/room-configs", [
            'room_type_id' => $this->estandar->id,
            'accommodation_id' => $this->sencilla->id,
            'quantity' => 25,
        ])->assertStatus(201);

        $this->postJson("/api/hotels/{$hotelId}/room-configs", [
            'room_type_id' => $this->junior->id,
            'accommodation_id' => $this->triple->id,
            'quantity' => 10,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['quantity']);
    }

    public function test_actualiza_y_elimina_configuraciones(): void
    {
        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload())->json('data.id');

        $configId = $this->postJson("/api/hotels/{$hotelId}/room-configs", [
            'room_type_id' => $this->estandar->id,
            'accommodation_id' => $this->sencilla->id,
            'quantity' => 5,
        ])->json('data.id');

        $this->patchJson("/api/room-configs/{$configId}", ['quantity' => 8])
            ->assertStatus(200)
            ->assertJsonPath('data.quantity', 8);

        $this->deleteJson("/api/room-configs/{$configId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('hotel_room_configs', ['id' => $configId]);
    }

    public function test_lista_y_actualiza_hoteles(): void
    {
        $this->postJson('/api/hotels', $this->hotelPayload())->assertStatus(201);
        Hotel::factory()->count(3)->create();

        $this->getJson('/api/hotels')
            ->assertStatus(200)
            ->assertJsonCount(4, 'data');

        $hotelId = Hotel::query()->where('nit', '12345678-9')->firstOrFail()->id;

        $this->patchJson("/api/hotels/{$hotelId}", ['address' => 'AV EL LIBERTADOR 1-99'])
            ->assertStatus(200)
            ->assertJsonPath('data.address', 'AV EL LIBERTADOR 1-99');
    }

    public function test_elimina_hotel_con_sus_configuraciones(): void
    {
        $hotelId = $this->postJson('/api/hotels', $this->hotelPayload())->json('data.id');

        $this->postJson("/api/hotels/{$hotelId}/room-configs", [
            'room_type_id' => $this->suite->id,
            'accommodation_id' => $this->triple->id,
            'quantity' => 2,
        ])->assertStatus(201);

        $this->deleteJson("/api/hotels/{$hotelId}")->assertStatus(200);

        $this->assertDatabaseMissing('hotels', ['id' => $hotelId]);
        $this->assertDatabaseMissing('hotel_room_configs', ['hotel_id' => $hotelId]);
    }

    public function test_catalogos_expone_acomodaciones_validas_por_tipo(): void
    {
        $types = $this->getJson('/api/catalog/room-types')->assertStatus(200)->json('data');

        $indexed = collect($types)->keyBy('name');

        $this->assertSame(
            ['SENCILLA', 'DOBLE'],
            collect($indexed['ESTANDAR']['accommodations'])->pluck('name')->sort()->values()->all()
        );
        $this->assertSame(
            ['CUADRUPLE', 'TRIPLE'],
            collect($indexed['JUNIOR']['accommodations'])->pluck('name')->sort()->values()->all()
        );
        $this->assertSame(
            ['DOBLE', 'SENCILLA', 'TRIPLE'],
            collect($indexed['SUITE']['accommodations'])->pluck('name')->sort()->values()->all()
        );
    }
}
