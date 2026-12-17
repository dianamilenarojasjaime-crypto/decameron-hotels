# Backend — Decameron Hotels API (Laravel 12)

API REST para la gestión de hoteles y sus tipos de habitación.

## Instalación

```bash
composer install
cp .env.example .env       # PowerShell: copy .env.example .env
php artisan key:generate
php artisan serve          # http://localhost:8000
```

La base de datos es PostgreSQL; configura las variables `DB_*` del archivo `.env`.
El dump completo está en `../database/dump_decameron.sql`, o puede generarse el
esquema con `php artisan migrate --seed`.

## Pruebas

```bash
vendor/bin/phpunit
```

- `tests/Unit/RoomAssignmentRulesTest.php`: matriz de combinaciones válidas.
- `tests/Feature/HotelApiTest.php`: API completa (unicidad, capacidad, duplicados).

## Estructura destacada

- `app/Services/RoomAssignmentRules.php`: regla pura del dominio (SRP, testeable).
- `app/Services/HotelService.php`: casos de uso y validaciones de negocio.
- `app/Http/Controllers/Api`: controladores REST delgados.
- `app/Http/Requests` y `app/Http/Resources`: validación de entrada y respuesta JSON.
- `database/migrations`, `database/seeders`: esquema y catálogos.
