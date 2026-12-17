const BASE_URL = import.meta?.env?.VITE_API_URL || 'http://localhost:8000/api';

async function request(path, options = {}) {
  const response = await fetch(`${BASE_URL}${path}`, {
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    ...options,
  });

  const isJson = response.headers
    .get('content-type', '')
    .includes('application/json');

  const body = isJson ? await response.json() : null;

  if (!response.ok) {
    const errors = body?.errors || {};
    const firstMessage =
      Object.values(errors).flat()[0] ||
      body?.message ||
      `Error HTTP ${response.status}`;

    const error = new Error(firstMessage);
    error.status = response.status;
    error.errors = errors;
    throw error;
  }

  return body?.data ?? body;
}

export const api = {
  hotels: {
    list: () => request('/hotels'),
    get: (id) => request(`/hotels/${id}`),
    create: (payload) =>
      request('/hotels', { method: 'POST', body: JSON.stringify(payload) }),
    update: (id, payload) =>
      request(`/hotels/${id}`, { method: 'PATCH', body: JSON.stringify(payload) }),
    remove: (id) => request(`/hotels/${id}`, { method: 'DELETE' }),
    addRoomConfig: (hotelId, payload) =>
      request(`/hotels/${hotelId}/room-configs`, {
        method: 'POST',
        body: JSON.stringify(payload),
      }),
    updateRoomConfig: (configId, payload) =>
      request(`/room-configs/${configId}`, {
        method: 'PATCH',
        body: JSON.stringify(payload),
      }),
    removeRoomConfig: (configId) =>
      request(`/room-configs/${configId}`, { method: 'DELETE' }),
  },
  catalog: {
    cities: () => request('/catalog/cities'),
    roomTypes: () => request('/catalog/room-types'),
  },
};

export default api;
