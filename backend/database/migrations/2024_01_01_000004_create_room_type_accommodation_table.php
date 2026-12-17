<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla pivote con las combinaciones VALIDAS tipo-acomodacion.
     * Fuente de verdad de la regla de negocio del enunciado.
     */
    public function up(): void
    {
        Schema::create('room_type_accommodation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();
            $table->foreignId('accommodation_id')->constrained('accommodations')->cascadeOnDelete();
            $table->unique(['room_type_id', 'accommodation_id'], 'uq_room_type_accommodation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_type_accommodation');
    }
};
