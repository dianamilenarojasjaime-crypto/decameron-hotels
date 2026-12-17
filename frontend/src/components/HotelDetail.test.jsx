import { beforeEach, describe, expect, it, vi } from 'vitest';
import { fireEvent, render, screen } from '@testing-library/react';
import React from 'react';
import HotelDetail from './HotelDetail.jsx';

const roomTypes = [
  { id: 1, name: 'ESTANDAR', accommodations: [
    { id: 1, name: 'SENCILLA' },
    { id: 2, name: 'DOBLE' },
    { id: 3, name: 'TRIPLE' },
    { id: 4, name: 'CUADRUPLE' },
  ] },
  { id: 2, name: 'SUITE', accommodations: [
    { id: 1, name: 'SENCILLA' },
    { id: 2, name: 'DOBLE' },
    { id: 3, name: 'TRIPLE' },
    { id: 4, name: 'CUADRUPLE' },
  ] },
];

const hotel = {
  id: 7,
  name: 'DECAMERON CARTAGENA',
  address: 'CALLE 23 58-25',
  nit: '12345678-9',
  max_rooms: 42,
  city: { id: 1, name: 'CARTAGENA' },
  room_configs: [
    { id: 10, room_type: 'ESTANDAR', accommodation: 'SENCILLA', quantity: 25 },
    { id: 11, room_type: 'JUNIOR', accommodation: 'TRIPLE', quantity: 12 },
    { id: 12, room_type: 'ESTANDAR', accommodation: 'DOBLE', quantity: 5 },
  ],
};

vi.mock('../api.js', () => ({
  default: {
    hotels: {
      addRoomConfig: vi.fn(),
      removeRoomConfig: vi.fn(),
    },
  },
}));

import api from '../api.js';

describe('HotelDetail', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('muestra datos tributarios y configuraciones existentes', () => {
    render(<HotelDetail hotel={hotel} roomTypes={roomTypes} onBack={() => {}} />);

    expect(screen.getByText('DECAMERON CARTAGENA')).toBeInTheDocument();
    expect(screen.getByText(/12345678-9/)).toBeInTheDocument();
    expect(screen.getByText(/42 configuradas de 42/)).toBeInTheDocument();
    expect(screen.getByText(/Capacidad completa/)).toBeInTheDocument();
  });

  it('renderiza tabla con las tres configuraciones del enunciado', () => {
    render(<HotelDetail hotel={hotel} roomTypes={roomTypes} onBack={() => {}} />);

    expect(screen.getByText('SENCILLA')).toBeInTheDocument();
    expect(screen.getByText('TRIPLE')).toBeInTheDocument();
    expect(screen.getByText('DOBLE')).toBeInTheDocument();
  });

  it('con capacidad disponible ofrece asignacion de habitaciones', () => {
    render(
      <HotelDetail
        hotel={{ ...hotel, room_configs: hotel.room_configs.slice(0, 1) }}
        roomTypes={roomTypes}
        onBack={() => {}}
      />,
    );

    expect(screen.getByLabelText(/tipo de habitación/i)).toBeInTheDocument();
    expect(screen.getByLabelText(/acomodación/i)).toBeInTheDocument();
    expect(screen.getByRole('button', { name: /asignar habitaciones/i })).toBeInTheDocument();
  });
});
