import React, { useCallback, useEffect, useState } from 'react';
import api from './api.js';
import HotelList from './components/HotelList.jsx';
import HotelForm from './components/HotelForm.jsx';
import HotelDetail from './components/HotelDetail.jsx';

/**
 * Aplicacion SPA desacoplada del backend (consume API REST Laravel).
 */
export default function App() {
  const [hotels, setHotels] = useState([]);
  const [cities, setCities] = useState([]);
  const [roomTypes, setRoomTypes] = useState([]);
  const [view, setView] = useState({ name: 'list' });
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const refreshHotels = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      setHotels(await api.hotels.list());
    } catch (e) {
      setError(e.message);
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    refreshHotels();
    api.catalog.cities().then(setCities).catch(() => {});
    api.catalog.roomTypes().then(setRoomTypes).catch(() => {});
  }, [refreshHotels]);

  return (
    <div className="app">
      <header className="app-header">
        <h1 onClick={() => setView({ name: 'list' })}>🏨 Decameron Hotels</h1>
        <p>Gestión de hoteles y configuración de habitaciones</p>
      </header>

      {error && <div className="banner banner-error">{error}</div>}

      <main className="app-main">
        {view.name === 'list' && (
          <HotelList
            hotels={hotels}
            cities={cities}
            loading={loading}
            onNew={() => setView({ name: 'form' })}
            onView={(hotel) => setView({ name: 'detail', hotel })}
            onEdit={(hotel) => setView({ name: 'form', hotel })}
            onDeleted={refreshHotels}
            refresh={refreshHotels}
          />
        )}

        {view.name === 'form' && (
          <HotelForm
            hotel={view.hotel}
            cities={cities}
            onCancel={() => setView({ name: 'list' })}
            onSaved={() => {
              refreshHotels();
              setView({ name: 'list' });
            }}
          />
        )}

        {view.name === 'detail' && (
          <HotelDetail
            hotel={view.hotel}
            roomTypes={roomTypes}
            onBack={() => {
              refreshHotels();
              setView({ name: 'list' });
            }}
          />
        )}
      </main>
    </div>
  );
}
