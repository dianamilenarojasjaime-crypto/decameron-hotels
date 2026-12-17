import { describe, expect, it, vi } from 'vitest';
import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import React from 'react';
import HotelForm from './HotelForm.jsx';

const cities = [
  { id: 1, name: 'CARTAGENA' },
  { id: 2, name: 'BOGOTA' },
];

vi.mock('../api.js', () => ({
  default: {
    hotels: {
      create: vi.fn(async (payload) => payload),
      update: vi.fn(async (id, payload) => payload),
    },
  },
}));

import api from '../api.js';

function renderForm(props = {}) {
  return render(
    <HotelForm
      hotel={props.hotel}
      cities={cities}
      onCancel={props.onCancel || vi.fn()}
      onSaved={props.onSaved || vi.fn()}
    />,
  );
}

describe('HotelForm', () => {
  it('renderiza los campos obligatorios del hotel', () => {
    renderForm();

    expect(screen.getByLabelText(/nombre/i)).toBeInTheDocument();
    expect(screen.getByLabelText(/dirección/i)).toBeInTheDocument();
    expect(screen.getByLabelText(/ciudad/i)).toBeInTheDocument();
    expect(screen.getByLabelText(/nit/i)).toBeInTheDocument();
    expect(screen.getByLabelText(/máximo de habitaciones/i)).toBeInTheDocument();
  });

  it('muestra las ciudades del catalogo en el select', () => {
    renderForm();

    expect(screen.getByRole('option', { name: 'CARTAGENA' })).toBeInTheDocument();
    expect(screen.getByRole('option', { name: 'BOGOTA' })).toBeInTheDocument();
  });

  it('envia el payload con tipos numericos al crear', async () => {
    const onSaved = vi.fn();
    renderForm({ onSaved });

    fireEvent.change(screen.getByLabelText(/nombre/i), {
      target: { value: 'DECAMERON CARTAGENA' },
    });
    fireEvent.change(screen.getByLabelText(/dirección/i), {
      target: { value: 'CALLE 23 58-25' },
    });
    fireEvent.change(screen.getByLabelText(/ciudad/i), {
      target: { value: '1' },
    });
    fireEvent.change(screen.getByLabelText(/nit/i), {
      target: { value: '12345678-9' },
    });
    fireEvent.change(screen.getByLabelText(/máximo de habitaciones/i), {
      target: { value: '42' },
    });

    fireEvent.click(screen.getByRole('button', { name: /guardar hotel/i }));

    await waitFor(() => expect(onSaved).toHaveBeenCalledTimes(1));

    expect(api.hotels.create).toHaveBeenCalledWith({
      name: 'DECAMERON CARTAGENA',
      address: 'CALLE 23 58-25',
      city_id: 1,
      nit: '12345678-9',
      max_rooms: 42,
    });
  });
});
