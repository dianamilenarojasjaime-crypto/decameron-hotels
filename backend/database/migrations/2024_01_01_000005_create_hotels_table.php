<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160)->unique();
            $table->string('address', 255);
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->string('nit', 20)->unique();
            $table->unsignedInteger('max_rooms');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
