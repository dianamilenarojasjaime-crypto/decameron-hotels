<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_room_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('hotels')->cascadeOnDelete();
            $table->foreignId('room_type_id')->constrained('room_types')->restrictOnDelete();
            $table->foreignId('accommodation_id')->constrained('accommodations')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();

            // No repetir tipo + acomodacion para el mismo hotel.
            $table->unique(['hotel_id', 'room_type_id', 'accommodation_id'], 'uq_hotel_type_accommodation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_room_configs');
    }
};
