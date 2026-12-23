/**
 * Peta polygon lahan pada halaman detail produk publik (read-only).
 * Data dikirim dari LandService::mapData() melalui #land-map-data.
 */
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const OSM_URL = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
const OSM_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';

function parseMapData() {
  const element = document.getElementById('land-map-data');

  if (!element) {
    return null;
  }

  try {
    return JSON.parse(element.textContent);
  } catch (error) {
    return null;
  }
}

function initLandMap() {
  const element = document.getElementById('land-detail-map');
  const data = parseMapData();
  const fallback = document.querySelector('[data-land-map-fallback]');

  if (!element || !data || !data.boundary) {
    return;
  }

  try {
    const map = L.map(element, {
      zoomControl: true,
      scrollWheelZoom: true,
      doubleClickZoom: true,
      attributionControl: true,
    });

    L.tileLayer(OSM_URL, {
      maxZoom: 19,
      attribution: OSM_ATTRIBUTION,
    }).addTo(map);

    const color = data.color || '#183D2B';
    const layer = L.geoJSON(data.boundary, {
      style: () => ({
        color,
        weight: 2.5,
        fillColor: color,
        fillOpacity: 0.18,
      }),
    }).addTo(map);

    const bounds = layer.getBounds();

    if (bounds.isValid()) {
      map.fitBounds(bounds, { padding: [26, 26], maxZoom: 18 });
    } else if (data.centroid_latitude && data.centroid_longitude) {
      map.setView([data.centroid_latitude, data.centroid_longitude], 16);
    } else {
      map.setView([-2.5, 118], 5);
    }

    if (data.centroid_latitude && data.centroid_longitude) {
      L.circleMarker([data.centroid_latitude, data.centroid_longitude], {
        radius: 5,
        color: '#ffffff',
        weight: 2,
        fillColor: color,
        fillOpacity: 1,
      }).addTo(map).bindTooltip('Titik tengah lahan', { direction: 'top' });
    }

    // Ukuran container baru final setelah section terlihat / layout selesai.
    setTimeout(() => map.invalidateSize(), 180);
    window.addEventListener('resize', () => map.invalidateSize(), { passive: true });
  } catch (error) {
    fallback?.removeAttribute('hidden');
  }
}

document.addEventListener('DOMContentLoaded', initLandMap);
