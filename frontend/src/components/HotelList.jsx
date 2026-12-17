import React from 'react';
import api from '../api.js';

/**
 * Tabla de hoteles con acciones. En pantallas pequenas se comporta
 * como tarjetas (diseno responsive, ver styles.css).
 */
export default function HotelList({
  hotels,
  loading,
  onNew,
  onView,
  onEdit,
  onDeleted,
  refresh,
}) {
  async function handleDelete(hotel) {
    if (!window.confirm(`¿Eliminar el hotel "${hotel.name}" y sus configuraciones?`)) {
      return;
    }
    try {
      await api.hotels.remove(hotel.id);
      await refresh();
    } catch (e) {
      window.alert(e.message);
    }
  }

  return (
    <section>
      <div className="section-header">
        <h2>Hoteles ({hotels.length})</h2>
        <button className="btn btn-primary" onClick={onNew}>
          + Nuevo hotel
        </button>
      </div>

      {loading && <p className="muted">Cargando hoteles…</p>}

      {!loading && hotels.length === 0 && (
        <p className="muted">Aún no hay hoteles registrados.</p>
      )}

      {hotels.length > 0 && (
        <div className="table-wrap">
          <table className="hotel-table">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Dirección</th>
                <th>NIT</th>
                <th>Habitaciones</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              {hotels.map((hotel) => (
                <tr key={hotel.id}>
                  <td data-label="Nombre">{hotel.name}</td>
                  <td data-label="Ciudad">{hotel.city?.name || '—'}</td>
                  <td data-label="Dirección">{hotel.address}</td>
                  <td data-label="NIT">{hotel.nit}</td>
                  <td data-label="Habitaciones">
                    {hotel.configured_rooms ?? 0} / {hotel.max_rooms}
                  </td>
                  <td data-label="Acciones" className="actions">
                    <button className="btn btn-sm" onClick={() => onView(hotel)}>
                      Ver
                    </button>
                    <button className="btn btn-sm" onClick={() => onEdit(hotel)}>
                      Editar
                    </button>
                    <button
                      className="btn btn-sm btn-danger"
                      onClick={() => handleDelete(hotel)}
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
    </section>
  );
}
