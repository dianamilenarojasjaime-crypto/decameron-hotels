# Diagramas UML — Decameron Hotels

Diagramas en sintaxis **Mermaid** (renderizables en GitHub/GitLab).

## 1. Diagrama de clases (dominio + servicios)

```mermaid
classDiagram
    class City {
        +id: bigint
        +name: string
        +hotels(): HasMany
    }

    class RoomType {
        +id: bigint
        +name: string
        +accommodations(): BelongsToMany
    }

    class Accommodation {
        +id: bigint
        +name: string
        +roomTypes(): BelongsToMany
    }

    class Hotel {
        +id: bigint
        +name: string
        +address: string
        +city_id: bigint FK
        +nit: string
        +max_rooms: int
        +city(): BelongsTo
        +roomConfigs(): HasMany
        +configuredRooms(): int
    }

    class HotelRoomConfig {
        +id: bigint
        +hotel_id: bigint FK
        +room_type_id: bigint FK
        +accommodation_id: bigint FK
        +quantity: int
        +hotel(): BelongsTo
        +roomType(): BelongsTo
        +accommodation(): BelongsTo
    }

    class RoomAssignmentRules {
        <<Service>>
        +ALLOWED_MAP: array
        +allows(roomType, accommodation): bool
        +accommodationsFor(roomType): array
    }

    class HotelService {
        <<Service>>
        -rules: RoomAssignmentRules
        +createHotel(data): Hotel
        +updateHotel(hotel, data): Hotel
        +addRoomConfig(hotel, data): HotelRoomConfig
        +updateRoomConfig(config, data): HotelRoomConfig
        +deleteRoomConfig(config): void
        +deleteHotelCascade(hotel): void
        -assertHotelUnique(name, nit, ignoreId): void
        -assertCapacity(hotel, additional): void
    }

    class HotelController {
        <<Controller REST>>
        +index(): ResourceCollection
        +show(hotel): Resource
        +store(request): Resource 201
        +update(request, hotel): Resource
        +destroy(hotel): JsonResponse
        +addRoomConfig(request, hotel): JsonResponse 201
    }

    class CatalogController {
        <<Controller REST>>
        +cities(): JsonResponse
        +roomTypes(): JsonResponse
        +accommodations(): JsonResponse
        +accommodationsFor(roomType): JsonResponse
    }

    class HotelRoomConfigController {
        <<Controller REST>>
        +update(request, config): JsonResponse
        +destroy(config): JsonResponse
    }

    City "1" --> "0..*" Hotel : city_id
    Hotel "1" --> "0..*" HotelRoomConfig : hotel_id
    RoomType "1" --> "0..*" HotelRoomConfig : room_type_id
    Accommodation "1" --> "0..*" HotelRoomConfig : accommodation_id
    RoomType "0..*" <-- "0..*" Accommodation : pivote room_type_accommodation

    HotelService --> RoomAssignmentRules : valida combinación
    HotelService --> Hotel : persiste
    HotelService --> HotelRoomConfig : persiste
    HotelController --> HotelService : delega casos de uso
    HotelRoomConfigController --> HotelService : delega casos de uso
```

## 2. Diagrama entidad–relación (PostgreSQL)

```mermaid
erDiagram
    cities {
        bigint id PK
        varchar name UK "único"
    }
    room_types {
        bigint id PK
        varchar name UK "único"
    }
    accommodations {
        bigint id PK
        varchar name UK "único"
    }
    room_type_accommodation {
        bigint id PK
        bigint room_type_id FK
        bigint accommodation_id FK
    }
    hotels {
        bigint id PK
        varchar name UK "único"
        varchar address
        bigint city_id FK
        varchar nit UK "único"
        int max_rooms "CHECK >= 1"
    }
    hotel_room_configs {
        bigint id PK
        bigint hotel_id FK "ON DELETE CASCADE"
        bigint room_type_id FK
        bigint accommodation_id FK
        int quantity "CHECK >= 1"
    }

    cities ||--o{ hotels : "city_id"
    hotels ||--o{ hotel_room_configs : "hotel_id"
    room_types ||--o{ hotel_room_configs : "room_type_id"
    accommodations ||--o{ hotel_room_configs : "accommodation_id"
    room_types ||--o{ room_type_accommodation : ""
    accommodations ||--o{ room_type_accommodation : ""
```

Constraint único `uq_hotel_type_accommodation (hotel_id, room_type_id, accommodation_id)`
garantiza que no se repita una combinación tipo–acomodación para el mismo hotel.

## 3. Diagrama de secuencia — asignar habitaciones a un hotel

```mermaid
sequenceDiagram
    actor Gerente
    participant UI as React (HotelDetail)
    participant API as POST /api/hotels/{id}/room-configs
    participant Req as StoreRoomConfigRequest
    participant Svc as HotelService
    participant Rules as RoomAssignmentRules
    participant DB as PostgreSQL

    Gerente->>UI: elige tipo, acomodación y cantidad
    UI->>UI: filtra acomodaciones válidas (misma matriz)
    UI->>API: JSON {room_type_id, accommodation_id, quantity}
    API->>Req: valida formato/existencia en catálogos
    Req-->>API: datos validados
    API->>Svc: addRoomConfig(hotel, data)
    Svc->>DB: lee RoomType y Accommodation
    Svc->>Rules: allows(ESTANDAR, DOBLE)
    Rules-->>Svc: true / false
    alt combinación inválida
        Svc-->>API: ValidationException 422
        API-->>UI: error con mensaje claro
    else combinación repetida
        Svc->>DB: existe config igual para el hotel
        Svc-->>API: ValidationException 422
    else capacidad excedida
        Svc-->>API: ValidationException 422 (quantity)
    else todo válido
        Svc->>DB: INSERT hotel_room_configs
        Svc-->>API: HotelRoomConfig creada
        API-->>UI: 201 con configuración
        UI->>Gerente: tabla actualizada + capacidad restante
    end
```

## 4. Flujo de integración continua

```mermaid
flowchart LR
    A[git push / Pull Request] --> B[GitHub Actions]
    B --> C[Job backend: PHP 8.3 + Postgres]
    B --> D[Job frontend: Node 20]
    C --> C1[composer install]
    C1 --> C2[phpunit: unit + feature]
    D --> D1[npm ci]
    D1 --> D2[vitest: reglas + componentes]
    D2 --> D3[vite build]
    C2 --> E{¿Verde?}
    D3 --> E
    E -->|Sí| F[Commit apto para main]
    E -->|No| G[❌ Fallo visible en el PR]
```
