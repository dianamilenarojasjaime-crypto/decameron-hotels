# 🏨 Decameron Hotels — Gestión de Hoteles y Habitaciones

Prueba técnica **Desarrollador PHP** — sistema para registrar los hoteles de la compañía
con sus datos tributarios básicos (NIT, ciudad, dirección) y asignarles **tipos de
habitación** (Estándar, Junior, Suite) con su **acomodación** y cantidad de cuartos,
respetando la matriz de combinaciones válidas del enunciado y la capacidad máxima de
cada hotel.

## Arquitectura

Aplicación **totalmente RESTful** con front y back **desacoplados**:

```
┌─────────────────┐        HTTP/JSON         ┌──────────────────────┐
│  FRONT (React)   │  ─────────────────────▶ │  BACK (Laravel/PHP)  │
│  Vite + Vitest   │   http://<api>/api/...  │  PHPUnit + Eloquent  │
└─────────────────┘                          └─────────┬────────────┘
                                                       │ PDO
                                             ┌─────────▼─────────┐
                                             │  PostgreSQL 16     │
                                             │  dump incluido     │
                                             └───────────────────┘
```

| Capa | Tecnología | Ubicación |
|---|---|---|
| Backend | **PHP 8.2+ / Laravel 11** (API REST) | `backend/` |
| Frontend | **React 18 + Vite** (SPA responsive) | `frontend/` |
| Base de datos | **PostgreSQL** (dump listo en `database/dump_decameron.sql`) | `database/` |
| CI | GitHub Actions (PHPUnit + Vitest + build) | `.github/workflows/ci.yml` |
| Contenedores | Docker Compose (db + api + web) | `docker-compose.yml` |

## Reglas de negocio implementadas

Matriz de combinaciones válidas (validada en backend **y** reflejada en la UI):

| Tipo | Acomodaciones válidas |
|---|---|
| ESTANDAR | SENCILLA, DOBLE |
| JUNIOR | TRIPLE, CUADRUPLE |
| SUITE | SENCILLA, DOBLE, TRIPLE |

Criterios de aceptación cubiertos (y probados automáticamente):

- ✅ La cantidad configurada no supera el máximo de habitaciones por hotel.
- ✅ No existen hoteles repetidos (nombre y NIT únicos, en BD y en servicio).
- ✅ No existen combinaciones tipo + acomodación repetidas por hotel (constraint único).
- ✅ Catálogos (ciudades, tipos, acomodaciones) de solo lectura, sin administración.
- ✅ UI responsive para portátiles de 15" y 13" (y móvil).

## API REST

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/hotels` | Listado paginado de hoteles |
| POST | `/api/hotels` | Crear hotel |
| GET | `/api/hotels/{id}` | Detalle del hotel |
| PATCH/PUT | `/api/hotels/{id}` | Actualizar hotel |
| DELETE | `/api/hotels/{id}` | Eliminar hotel (con sus configuraciones) |
| POST | `/api/hotels/{id}/room-configs` | Asignar tipo + acomodación + cantidad |
| PATCH/PUT | `/api/room-configs/{id}` | Cambiar cantidad de una configuración |
| DELETE | `/api/room-configs/{id}` | Eliminar una configuración |
| GET | `/api/catalog/cities` | Ciudades |
| GET | `/api/catalog/room-types` | Tipos con sus acomodaciones válidas |
| GET | `/api/catalog/room-types/{id}/accommodations` | Acomodaciones válidas por tipo |
| GET | `/api/catalog/accommodations` | Todas las acomodaciones |
| GET | `/` y `/up` | Health check |

## Ejecución rápida (Docker — recomendada)

```bash
docker compose up --build
```

- Frontend: http://localhost:5173
- API: http://localhost:8000 (health en `/` y `/up`)

PostgreSQL se inicializa automáticamente con `database/dump_decameron.sql`
(catálogos + hotel de ejemplo del enunciado con 25/12/5 habitaciones).

## Ejecución manual (sin Docker)

Ver la guía detallada en **[docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)**. Resumen:

1. **BD**: crear BD `decameron` en PostgreSQL y cargar `database/dump_decameron.sql`.
2. **Backend**: `composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan serve`.
3. **Frontend**: `npm install`, `npm run dev`.

## Pruebas

```bash
# Backend (unitarias + feature sobre SQLite en memoria)
cd backend && vendor/bin/phpunit

# Frontend (reglas de dominio + componentes)
cd frontend && npm test
```

## Integración continua

`.github/workflows/ci.yml` ejecuta en cada push/PR:

- **backend**: PHP 8.3 + servicio PostgreSQL, `composer install`, PHPUnit.
- **frontend**: Node 20, `npm ci`, `npm test`, `npm run build`.

## Buenas prácticas aplicadas

- **SOLID**: `RoomAssignmentRules` (regla pura, SRP) y `HotelService` (casos de uso)
  separados de controladores delgados.
- **Patrones**: Service Layer, Repository implícito vía Eloquent, Resource/DTO de
  respuesta, FormRequest para validación de entrada.
- **BD**: claves foráneas, constraints únicos y checks que garantizan integridad más
  allá de la aplicación.
- **Código documentado** y mensajes de error en español orientados al usuario.
- **Pruebas**: unitarias (matriz de combinaciones) y de integración (API completa).
- **Responsive**: tabla → tarjetas por debajo de 820px; layouts fluidos con CSS Grid.

## Estructura del repositorio

```
Itbf/
├── backend/            # API Laravel 11 (PHP)
├── frontend/           # SPA React 18 + Vite
├── database/
│   └── dump_decameron.sql   # Dump PostgreSQL listo para instalar
├── docs/
│   ├── UML.md          # Diagramas de clases, ER y secuencia (Mermaid)
│   └── DEPLOYMENT.md   # Paso a paso de despliegue
├── .github/workflows/ci.yml
└── docker-compose.yml
```
