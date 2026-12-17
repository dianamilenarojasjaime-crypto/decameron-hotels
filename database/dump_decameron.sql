-- ============================================================================
-- Dump Decameron Hotels - PostgreSQL 16
-- Instalacion: psql -U decameron -d decameron -f dump_decameron.sql
-- (equivalente a ejecutar migraciones + seeders + hotel de ejemplo)
-- ============================================================================

BEGIN;

-- ----------------------------------------------------------------------------
-- Esquema
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS cities (
    id      BIGSERIAL PRIMARY KEY,
    name    VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS room_types (
    id      BIGSERIAL PRIMARY KEY,
    name    VARCHAR(40) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS accommodations (
    id      BIGSERIAL PRIMARY KEY,
    name    VARCHAR(40) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS room_type_accommodation (
    id                BIGSERIAL PRIMARY KEY,
    room_type_id      BIGINT NOT NULL REFERENCES room_types (id) ON DELETE CASCADE,
    accommodation_id  BIGINT NOT NULL REFERENCES accommodations (id) ON DELETE CASCADE,
    CONSTRAINT uq_room_type_accommodation UNIQUE (room_type_id, accommodation_id)
);

CREATE TABLE IF NOT EXISTS hotels (
    id         BIGSERIAL PRIMARY KEY,
    name       VARCHAR(160) NOT NULL UNIQUE,
    address    VARCHAR(255) NOT NULL,
    city_id    BIGINT NOT NULL REFERENCES cities (id),
    nit        VARCHAR(20) NOT NULL UNIQUE,
    max_rooms  INTEGER NOT NULL CHECK (max_rooms >= 1),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS hotel_room_configs (
    id               BIGSERIAL PRIMARY KEY,
    hotel_id         BIGINT NOT NULL REFERENCES hotels (id) ON DELETE CASCADE,
    room_type_id     BIGINT NOT NULL REFERENCES room_types (id),
    accommodation_id BIGINT NOT NULL REFERENCES accommodations (id),
    quantity         INTEGER NOT NULL CHECK (quantity >= 1),
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    CONSTRAINT uq_hotel_type_accommodation UNIQUE (hotel_id, room_type_id, accommodation_id)
);

CREATE INDEX IF NOT EXISTS idx_hotel_room_configs_hotel ON hotel_room_configs (hotel_id);

-- ----------------------------------------------------------------------------
-- Catalogos
-- ----------------------------------------------------------------------------

INSERT INTO cities (id, name) VALUES
    (1, 'CARTAGENA'),
    (2, 'BOGOTA'),
    (3, 'MEDELLIN'),
    (4, 'CALI'),
    (5, 'BARRANQUILLA'),
    (6, 'SANTA MARTA'),
    (7, 'SAN ANDRES'),
    (8, 'PEREIRA'),
    (9, 'BUCARAMANGA'),
    (10, 'CUCUTA')
ON CONFLICT (name) DO NOTHING;

INSERT INTO room_types (id, name) VALUES
    (1, 'ESTANDAR'),
    (2, 'JUNIOR'),
    (3, 'SUITE')
ON CONFLICT (name) DO NOTHING;

INSERT INTO accommodations (id, name) VALUES
    (1, 'SENCILLA'),
    (2, 'DOBLE'),
    (3, 'TRIPLE'),
    (4, 'CUADRUPLE')
ON CONFLICT (name) DO NOTHING;

-- Matriz de combinaciones validas (regla del enunciado)
INSERT INTO room_type_accommodation (room_type_id, accommodation_id) VALUES
    (1, 1), -- ESTANDAR + SENCILLA
    (1, 2), -- ESTANDAR + DOBLE
    (2, 3), -- JUNIOR + TRIPLE
    (2, 4), -- JUNIOR + CUADRUPLE
    (3, 1), -- SUITE + SENCILLA
    (3, 2), -- SUITE + DOBLE
    (3, 3)  -- SUITE + TRIPLE
ON CONFLICT (room_type_id, accommodation_id) DO NOTHING;

SELECT setval('cities_id_seq', (SELECT COALESCE(MAX(id), 1) FROM cities));
SELECT setval('room_types_id_seq', (SELECT COALESCE(MAX(id), 1) FROM room_types));
SELECT setval('accommodations_id_seq', (SELECT COALESCE(MAX(id), 1) FROM accommodations));
SELECT setval('room_type_accommodation_id_seq', (SELECT COALESCE(MAX(id), 1) FROM room_type_accommodation));

-- ----------------------------------------------------------------------------
-- Hotel de ejemplo del enunciado
-- ----------------------------------------------------------------------------

INSERT INTO hotels (id, name, address, city_id, nit, max_rooms) VALUES
    (1, 'DECAMERON CARTAGENA', 'CALLE 23 58-25', 1, '12345678-9', 42)
ON CONFLICT (name) DO NOTHING;

INSERT INTO hotel_room_configs (hotel_id, room_type_id, accommodation_id, quantity) VALUES
    (1, 1, 1, 25), -- ESTANDAR SENCILLA
    (1, 2, 3, 12), -- JUNIOR TRIPLE
    (1, 1, 2, 5)   -- ESTANDAR DOBLE
ON CONFLICT (hotel_id, room_type_id, accommodation_id) DO NOTHING;

SELECT setval('hotels_id_seq', (SELECT COALESCE(MAX(id), 1) FROM hotels));
SELECT setval('hotel_room_configs_id_seq', (SELECT COALESCE(MAX(id), 1) FROM hotel_room_configs));

COMMIT;
