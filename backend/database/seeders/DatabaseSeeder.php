<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders de la aplicacion.
     */
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,
        ]);
    }
}
