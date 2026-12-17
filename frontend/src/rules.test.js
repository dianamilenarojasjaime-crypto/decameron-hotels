import { describe, expect, it } from 'vitest';
import {
  accommodationsFor,
  isValidCombination,
  remainingRooms,
} from './rules.js';

describe('regla de combinaciones tipo-acomodacion', () => {
  it.each([
    ['ESTANDAR', 'SENCILLA'],
    ['ESTANDAR', 'DOBLE'],
    ['JUNIOR', 'TRIPLE'],
    ['JUNIOR', 'CUADRUPLE'],
    ['SUITE', 'SENCILLA'],
    ['SUITE', 'DOBLE'],
    ['SUITE', 'TRIPLE'],
  ])('permite %s + %s', (type, accommodation) => {
    expect(isValidCombination(type, accommodation)).toBe(true);
  });

  it.each([
    ['ESTANDAR', 'TRIPLE'],
    ['ESTANDAR', 'CUADRUPLE'],
    ['JUNIOR', 'SENCILLA'],
    ['JUNIOR', 'DOBLE'],
    ['SUITE', 'CUADRUPLE'],
    ['PRESIDENCIAL', 'SENCILLA'],
  ])('rechaza %s + %s', (type, accommodation) => {
    expect(isValidCombination(type, accommodation)).toBe(false);
  });

  it('expone las acomodaciones validas por tipo', () => {
    expect(accommodationsFor('ESTANDAR')).toEqual(['SENCILLA', 'DOBLE']);
    expect(accommodationsFor('JUNIOR')).toEqual(['TRIPLE', 'CUADRUPLE']);
    expect(accommodationsFor('SUITE')).toEqual(['SENCILLA', 'DOBLE', 'TRIPLE']);
    expect(accommodationsFor('NO EXISTE')).toEqual([]);
  });

  it('calcula la capacidad restante del hotel', () => {
    expect(remainingRooms(42, 37)).toBe(5);
    expect(remainingRooms(30, 45)).toBe(0);
    expect(remainingRooms(null, undefined)).toBe(0);
  });
});
