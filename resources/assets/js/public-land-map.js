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

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  }[char]));
}

function popupHtml(data) {
  const area = Number(data.area_hectare || 0).toLocaleString('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 4,
  });

  return `
    <div class="lp-land-popup">
      <strong>${escapeHtml(data.name || 'Lahan')}</strong>
      <span>Kode: ${escapeHtml(data.code || '-')}</span>
      <span>Pemilik: ${escapeHtml(data.owner || '-')}</span>
      <span>Luas: ${area} ha</span>
      <span>Status: ${escapeHtml(data.status_label || '-')}</span>
    </div>
  `;
}

function initLandMap() {
  const element = document.getElementById('land-detail-map');
  const data = parseMapData();
  const fallback = document.querySelector('[data-land-map-fallback]');
  const loading = document.querySelector('[data-land-map-loading]');

  if (!element || !data || !data.boundary) {
    return;
  }

  loading?.removeAttribute('hidden');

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
    const popup = popupHtml(data);
    const layer = L.geoJSON(data.boundary, {
      style: () => ({
        color,
        weight: 2.5,
        fillColor: color,
        fillOpacity: 0.18,
      }),
      onEachFeature: (feature, geoLayer) => {
        geoLayer.bindPopup(popup);
      },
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
      }).addTo(map)
        .bindTooltip('Titik tengah lahan', { direction: 'top' })
        .bindPopup(popup);
    }

    // Sorot polygon saat panel informasi lahan dipilih.
    const highlight = (on) => layer.setStyle({
      weight: on ? 4 : 2.5,
      fillOpacity: on ? 0.34 : 0.18,
    });
    const info = document.querySelector('[data-land-highlight]');
    ['mouseenter', 'focusin'].forEach((eventName) => info?.addEventListener(eventName, () => highlight(true)));
    ['mouseleave', 'focusout'].forEach((eventName) => info?.addEventListener(eventName, () => highlight(false)));

    // Ukuran container baru final setelah section terlihat / layout selesai.
    setTimeout(() => {
      map.invalidateSize();
      loading?.setAttribute('hidden', '');
    }, 220);
    window.addEventListener('resize', () => map.invalidateSize(), { passive: true });
  } catch (error) {
    loading?.setAttribute('hidden', '');
    fallback?.removeAttribute('hidden');
  }
}

document.addEventListener('DOMContentLoaded', initLandMap);
