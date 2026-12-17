<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra servicios de la aplicacion.
     */
    public function register(): void
    {
        // Regla de negocio de tipos de habitacion y acomodaciones como singleton.
        $this->app->singleton(\App\Services\RoomAssignmentRules::class);
    }

    /**
     *Inicializa servicios de la aplicacion.
     */
    public function boot(): void
    {
        //
    }
}
