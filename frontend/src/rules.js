/**
 * Reglas compartidas del dominio (espejo del backend RoomAssignmentRules).
 * Se usan en la UI para filtrar acomodaciones validas por tipo de habitacion.
 */
export const ALLOWED_ACCOMMODATIONS = {
  ESTANDAR: ['SENCILLA', 'DOBLE'],
  JUNIOR: ['TRIPLE', 'CUADRUPLE'],
  SUITE: ['SENCILLA', 'DOBLE', 'TRIPLE'],
};

export function isValidCombination(roomType, accommodation) {
  const valid = ALLOWED_ACCOMMODATIONS[String(roomType || '').toUpperCase().trim()] ?? [];
  return valid.includes(String(accommodation || '').toUpperCase().trim());
}

export function accommodationsFor(roomType) {
  return ALLOWED_ACCOMMODATIONS[String(roomType || '').toUpperCase().trim()] ?? [];
}

/** Habitaciones disponibles considerando lo ya configurado. */
export function remainingRooms(maxRooms, configuredRooms) {
  const max = Number(maxRooms) || 0;
  const configured = Number(configuredRooms) || 0;
  return Math.max(0, max - configured);
}
