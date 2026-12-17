<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\HotelRoomConfigController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API RESTful - Decameron Hotels
|--------------------------------------------------------------------------
| Recursos principales: hoteles y configuracion de habitaciones.
| Catalogos (ciudades, tipos y acomodaciones) solo de lectura.
*/

Route::apiResource('hotels', HotelController::class);

Route::post('/hotels/{hotel}/room-configs', [HotelController::class, 'addRoomConfig'])
    ->name('hotels.room-configs.store');

Route::apiResource('room-configs', HotelRoomConfigController::class)
    ->only(['update', 'destroy']);

Route::prefix('catalog')->group(function () {
    Route::get('/cities', [CatalogController::class, 'cities'])->name('catalog.cities');
    Route::get('/room-types', [CatalogController::class, 'roomTypes'])->name('catalog.room-types');
    Route::get('/room-types/{roomType}/accommodations', [CatalogController::class, 'accommodationsFor'])
        ->name('catalog.room-types.accommodations');
    Route::get('/accommodations', [CatalogController::class, 'accommodations'])->name('catalog.accommodations');
});
