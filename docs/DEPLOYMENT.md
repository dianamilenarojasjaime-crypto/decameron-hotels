# Guía de despliegue paso a paso

Instrucciones escritas para que **cualquier persona** (sin experiencia técnica)
pueda instalar la aplicación desde cero. Hay tres caminos: **A** con Docker (el más
fácil), **B** manual en el equipo y **C** despliegue en la nube.

---

## Requisitos previos

- Una computadora con Windows, macOS o Linux.
- Para la vía A: **Docker Desktop** instalado → https://www.docker.com/products/docker-desktop/
- Para la vía B: **PHP 8.2+**, **Composer**, **PostgreSQL 14+**, **Node.js 20+**.
- Para la vía C: cuenta en un proveedor de nube (ej. Render/Railway + Neon/Supabase).

---

## Vía A — Todo con Docker (recomendada)

1. Descarga o clona este repositorio y ábrelo en una terminal:

   ```bash
   git clone <URL_DEL_REPOSITORIO> decameron
   cd decameron
   ```

2. Levanta los tres servicios (base de datos, API y web):

   ```bash
   docker compose up --build
   ```

   La primera vez descarga imágenes y tarda unos minutos. Al final verás líneas con
   `decameron_api` y `decameron_web` sin errores rojos.

3. Abre el navegador (Chrome o Firefox) y entra a:

   - **Aplicación**: http://localhost:5173
   - **API (health)**: http://localhost:8000/up

4. Listo. La base de datos se creó sola con el dump `database/dump_decameron.sql`,
   que incluye catálogos y el hotel de ejemplo **DECAMERON CARTAGENA** con sus
   25 + 12 + 5 habitaciones configuradas.

5. Para apagar todo:

   ```bash
   docker compose down
   ```

   (Añade `-v` solo si además quieres borrar los datos de la base.)

---

## Vía B — Instalación manual

### Paso 1. Preparar PostgreSQL

1. Instala PostgreSQL si no lo tienes: https://www.postgresql.org/download/
2. Abre una terminal y conéctate como superusuario:

   ```bash
   psql -U postgres
   ```

3. Crea la base y su usuario (contraseña de ejemplo `secret`):

   ```sql
   CREATE ROLE decameron LOGIN PASSWORD 'secret';
   CREATE DATABASE decameron OWNER decameron;
   \q
   ```

4. Carga el dump incluido (listo para instalar):

   ```bash
   psql -U decameron -d decameron -f database/dump_decameron.sql
   ```

### Paso 2. Levantar el backend (Laravel)

1. Entra a la carpeta del backend:

   ```bash
   cd backend
   ```

2. Instala las dependencias de PHP:

   ```bash
   composer install
   ```

3. Crea el archivo de configuración y la clave de la app:

   ```bash
   cp .env.example .env      # Windows PowerShell: copy .env.example .env
   php artisan key:generate
   ```

4. Ajusta `.env` si tu PostgreSQL usa otros datos (host/puerto/usuario/clave).
   Los valores por defecto apuntan a `127.0.0.1:5432`, base `decameron`,
   usuario `decameron`, clave `secret`.

5. Inicia el servidor API:

   ```bash
   php artisan serve
   ```

   Debe responder en http://localhost:8000 (prueba http://localhost:8000/up).
   Déjalo corriendo y abre una **nueva terminal** para el frontend.

### Paso 3. Levantar el frontend (React)

1. Entra a la carpeta del frontend:

   ```bash
   cd frontend
   ```

2. (Opcional pero recomendado) define la URL del API en un archivo `.env`
   copiado de `.env.example`:

   ```bash
   cp .env.example .env      # Windows PowerShell: copy .env.example .env
   ```

   El contenido por defecto (`VITE_API_URL=http://localhost:8000/api`) ya sirve
   para el uso local.

3. Instala dependencias y arranca la web:

   ```bash
   npm install
   npm run dev
   ```

4. Abre http://localhost:5173 en Chrome o Firefox.

### Paso 4. Verificar todo

| Qué revisar | Resultado esperado |
|---|---|
| `http://localhost:8000/up` | `{}` o página "up" (sin error) |
| `http://localhost:5173` | Lista de hoteles con **DECAMERON CARTAGENA** |
| Crear un hotel repetido | Mensaje de error claro, no se duplica |
| Asignar ESTANDAR + TRIPLE | La UI no lo permite; el API responde 422 |
| Asignar 43 habitaciones a un hotel de 42 | Error de capacidad |

### Paso 5. Ejecutar las pruebas (opcional)

```bash
# Terminal 1 — backend
cd backend && vendor/bin/phpunit

# Terminal 2 — frontend
cd frontend && npm test
```

---

## Vía C — Despliegue en la nube (ejemplo gratuito)

1. **Base de datos PostgreSQL gestionada**: crea una instancia en
   https://neon.tech o https://supabase.com y copia su cadena de conexión
   (host, puerto, usuario, contraseña, base).

2. **Backend** (Render o Railway):
   - Crea un servicio desde el repositorio, directorio raíz `backend`.
   - Variables de entorno: `APP_KEY` (genera una con `php artisan key:generate --show`),
     `APP_ENV=production`, `APP_DEBUG=false`, y las `DB_*` con los datos de tu
     PostgreSQL en la nube.
     - Comando de build: `composer install --no-interaction --prefer-dist`
     - Comando de arranque: `php artisan serve --host 0.0.0.0 --port=$PORT`
   - Carga el dump ejecutando su contenido contra la nube (desde `psql` local con la
     cadena externa, o pegándolo en el editor SQL del proveedor).

3. **Frontend** (Vercel/Netlify o el mismo Docker):
   - Con Vercel: directorio `frontend`, build `npm run build`, salida `dist`.
   - Variable de entorno `VITE_API_URL` = URL pública del backend + `/api`
     (ej. `https://mi-api.onrender.com/api`).

4. Envía los dos enlaces (web y API) al evaluador, junto con la URL del
   repositorio Git público.

---

## Solución de problemas frecuentes

- **"could not connect to server" en el backend**: PostgreSQL no está corriendo o
  los datos de `.env` no coinciden. Repite el Paso 1 de la vía B.
- **El frontend no muestra hoteles**: verifica que la API responda en
  `http://localhost:8000/up` y que `VITE_API_URL` termine en `/api`.
- **CORS**: el backend acepta las peticiones del frontend desacoplado; si publicas
  en otro dominio, agrega ese origen en `bootstrap/app.php` (middleware CORS).
- **Puerto ocupado**: cambia `--port=8001` en `php artisan serve` y actualiza
  `VITE_API_URL` en consecuencia.
