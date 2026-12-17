import React, { useMemo, useState } from 'react';
import api from '../api.js';
import { accommodationsFor, remainingRooms } from '../rules.js';

/**
 * Detalle de hotel + asignacion de tipos de habitacion con acomodacion.
 * La UI filtra las acomodaciones validas segun la matriz del enunciado
 * (misma regla que valida el backend).
 */
export default function HotelDetail({ hotel, roomTypes, onBack }) {
  const [configs, setConfigs] = useState(hotel.room_configs ?? []);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');
  const [typeId, setTypeId] = useState('');
  const [accommodationId, setAccommodationId] = useState('');
  const [quantity, setQuantity] = useState('');

  const configured = configs.reduce((total, config) => total + (config.quantity || 0), 0);
  const remaining = remainingRooms(hotel.max_rooms, configured);

  const selectedType = roomTypes.find((type) => type.id === Number(typeId));
  const allowedAccommodationNames = useMemo(
    () => accommodationsFor(selectedType?.name ?? ''),
    [selectedType],
  );
  const allowedAccommodations =
    selectedType?.accommodations?.filter((accommodation) =>
      allowedAccommodationNames.includes(accommodation.name),
    ) ?? [];

  function resetForm() {
    setTypeId('');
    setAccommodationId('');
    setQuantity('');
  }

  async function handleAddConfig(event) {
    event.preventDefault();
    setError('');
    setNotice('');
    try {
      const created = await api.hotels.addRoomConfig(hotel.id, {
        room_type_id: Number(typeId),
        accommodation_id: Number(accommodationId),
        quantity: Number(quantity),
      });
      setConfigs((prev) => [...prev, created]);
      resetForm();
      setNotice('Configuración agregada correctamente.');
    } catch (e) {
      setError(e.message);
    }
  }

  async function handleRemoveConfig(configId) {
    if (!window.confirm('¿Eliminar esta configuración de habitaciones?')) {
      return;
    }
    try {
      await api.hotels.removeRoomConfig(configId);
      setConfigs((prev) => prev.filter((config) => config.id !== configId));
    } catch (e) {
      setError(e.message);
    }
  }

  return (
    <section>
      <div className="section-header">
        <h2>{hotel.name}</h2>
        <button className="btn" onClick={onBack}>
          ← Volver
        </button>
      </div>

      <div className="detail-grid">
        <p><strong>Dirección:</strong> {hotel.address}</p>
        <p><strong>Ciudad:</strong> {hotel.city?.name}</p>
        <p><strong>NIT:</strong> {hotel.nit}</p>
        <p>
          <strong>Habitaciones:</strong> {configured} configuradas de {hotel.max_rooms} ·{' '}
          <span className={remaining === 0 ? 'badge badge-full' : 'badge badge-ok'}>
            {remaining} disponibles
          </span>
        </p>
      </div>

      {error && <div className="banner banner-error">{error}</div>}
      {notice && <div className="banner banner-ok">{notice}</div>}

      <h3>Configuración de habitaciones</h3>

      {configs.length === 0 && (
        <p className="muted">Este hotel aún no tiene tipos de habitación asignados.</p>
      )}

      {configs.length > 0 && (
        <div className="table-wrap">
          <table className="hotel-table">
            <thead>
              <tr>
                <th>Cantidad</th>
                <th>Tipo</th>
                <th>Acomodación</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              {configs.map((config) => (
                <tr key={config.id}>
                  <td data-label="Cantidad">{config.quantity}</td>
                  <td data-label="Tipo">{config.room_type}</td>
                  <td data-label="Acomodación">{config.accommodation}</td>
                  <td data-label="Acciones">
                    <button
                      className="btn btn-sm btn-danger"
                      onClick={() => handleRemoveConfig(config.id)}
                    >
                      Eliminar
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {remaining > 0 ? (
        <form className="form-grid config-form" onSubmit={handleAddConfig}>
          <label>
            Tipo de habitación *
            <select
              value={typeId}
              onChange={(e) => {
                setTypeId(e.target.value);
                setAccommodationId('');
              }}
              required
            >
              <option value="">Seleccione…</option>
              {roomTypes.map((type) => (
                <option key={type.id} value={type.id}>
                  {type.name}
                </option>
              ))}
            </select>
          </label>

          <label>
            Acomodación *
            <select
              value={accommodationId}
              onChange={(e) => setAccommodationId(e.target.value)}
              required
              disabled={!selectedType}
            >
              <option value="">Seleccione…</option>
              {allowedAccommodations.map((accommodation) => (
                <option key={accommodation.id} value={accommodation.id}>
                  {accommodation.name}
                </option>
              ))}
            </select>
            {selectedType && allowedAccommodations.length === 0 && (
              <span className="field-error">
                Tipo sin acomodaciones válidas configuradas.
              </span>
            )}
          </label>

          <label>
            Cantidad *
            <input
              type="number"
              min="1"
              max={remaining}
              value={quantity}
              onChange={(e) => setQuantity(e.target.value)}
              required
            />
          </label>

          <div className="form-actions">
            <button type="submit" className="btn btn-primary">
              Asignar habitaciones
            </button>
          </div>
        </form>
      ) : (
        <p className="banner banner-ok">
          Capacidad completa: ya se configuraron las {hotel.max_rooms} habitaciones del hotel.
        </p>
      )}
    </section>
  );
}
