import React, { useState } from 'react';
import api from '../api.js';

const EMPTY = { name: '', address: '', city_id: '', nit: '', max_rooms: '' };

/**
 * Formulario de creacion/edicion de hotel (datos basicos + tributarios).
 * Recibe catalogos por props para facilitar pruebas unitarias.
 */
export default function HotelForm({ hotel, cities, onCancel, onSaved }) {
  const [form, setForm] = useState(
    hotel
      ? {
          name: hotel.name,
          address: hotel.address,
          city_id: hotel.city?.id ?? hotel.city_id ?? '',
          nit: hotel.nit,
          max_rooms: hotel.max_rooms,
        }
      : EMPTY,
  );
  const [errors, setErrors] = useState({});
  const [saving, setSaving] = useState(false);

  function update(field, value) {
    setForm((prev) => ({ ...prev, [field]: value }));
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setSaving(true);
    setErrors({});
    try {
      const payload = { ...form, city_id: Number(form.city_id), max_rooms: Number(form.max_rooms) };
      if (hotel) {
        await api.hotels.update(hotel.id, payload);
      } else {
        await api.hotels.create(payload);
      }
      onSaved?.();
    } catch (e) {
      setErrors(e.errors || { name: [e.message] });
    } finally {
      setSaving(false);
    }
  }

  return (
    <section>
      <div className="section-header">
        <h2>{hotel ? 'Editar hotel' : 'Nuevo hotel'}</h2>
      </div>

      <form className="form-grid" onSubmit={handleSubmit} noValidate>
        <label>
          Nombre *
          <input
            value={form.name}
            onChange={(e) => update('name', e.target.value)}
            placeholder="DECAMERON CARTAGENA"
            required
          />
          {errors.name && <span className="field-error">{errors.name[0]}</span>}
        </label>

        <label>
          Dirección *
          <input
            value={form.address}
            onChange={(e) => update('address', e.target.value)}
            placeholder="CALLE 23 58-25"
            required
          />
          {errors.address && <span className="field-error">{errors.address[0]}</span>}
        </label>

        <label>
          Ciudad *
          <select
            value={form.city_id}
            onChange={(e) => update('city_id', e.target.value)}
            required
          >
            <option value="">Seleccione…</option>
            {cities.map((city) => (
              <option key={city.id} value={city.id}>
                {city.name}
              </option>
            ))}
          </select>
          {errors.city_id && <span className="field-error">{errors.city_id[0]}</span>}
        </label>

        <label>
          NIT *
          <input
            value={form.nit}
            onChange={(e) => update('nit', e.target.value)}
            placeholder="12345678-9"
            required
          />
          {errors.nit && <span className="field-error">{errors.nit[0]}</span>}
        </label>

        <label>
          Máximo de habitaciones *
          <input
            type="number"
            min="1"
            value={form.max_rooms}
            onChange={(e) => update('max_rooms', e.target.value)}
            placeholder="42"
            required
          />
          {errors.max_rooms && <span className="field-error">{errors.max_rooms[0]}</span>}
        </label>

        <div className="form-actions">
          <button type="button" className="btn" onClick={onCancel} disabled={saving}>
            Cancelar
          </button>
          <button type="submit" className="btn btn-primary" disabled={saving}>
            {saving ? 'Guardando…' : 'Guardar hotel'}
          </button>
        </div>
      </form>
    </section>
  );
}
