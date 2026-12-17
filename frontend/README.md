# Frontend — Decameron Hotels (React 18 + Vite)

SPA responsive que consume la API REST Laravel (totalmente desacoplada).

## Instalación

```bash
npm install
cp .env.example .env      # PowerShell: copy .env.example .env
npm run dev               # http://localhost:5173
```

`VITE_API_URL` define la base del API (por defecto `http://localhost:8000/api`).

## Pruebas

```bash
npm test        # una sola pasada (la usada en CI)
npm run test:watch
```

- `src/rules.test.js`: matriz de combinaciones tipo-acomodación y capacidad restante.
- `src/components/HotelForm.test.jsx` y `HotelDetail.test.jsx`: render y envío de datos.

## Notas de responsive

Los gerentes usan portátiles de 15" y 13": el layout es fluido con CSS Grid
(`auto-fit, minmax`) y la tabla de hoteles se convierte en tarjetas por debajo de
820px, garantizando legibilidad sin scroll horizontal en pantallas pequeñas.
