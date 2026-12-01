/**
 * COFTRACE — 2D Farm Land Visualization
 * Leaflet + Leaflet.draw + OpenStreetMap + Turf.js
 */
import L from './libs/leaflet-global';
import 'leaflet-draw';
import 'leaflet/dist/leaflet.css';
import 'leaflet-draw/dist/leaflet.draw.css';
import '../css/land-map.css';
import turfArea from '@turf/area';
import turfCentroid from '@turf/centroid';
import booleanValid from '@turf/boolean-valid';
import { feature } from '@turf/helpers';

const STATUS_COLORS = {
   draft: '#FFC107',
   submitted: '#FFB300',
   verified: '#28A745',
   rejected: '#DC3545',
   revision: '#FD7E14',
};

const DETAIL_STYLES = {
   block: { color: '#2E7D32', fillColor: '#66BB6A', fillOpacity: 0.2, weight: 2, dashArray: '6 4' },
   plant: { color: '#1B5E20', fillColor: '#43A047', fillOpacity: 0.9, radius: 5, weight: 1 },
   tree: { color: '#1B5E20', fillColor: '#2E7D32', fillOpacity: 0.9, radius: 5, weight: 1 },
   road: { color: '#795548', fillColor: '#A1887F', fillOpacity: 0.25, weight: 4 },
   building: { color: '#E65100', fillColor: '#FB8C00', fillOpacity: 0.35, weight: 2, radius: 6 },
   facility: { color: '#AD1457', fillColor: '#EC407A', fillOpacity: 0.3, weight: 2, radius: 6 },
   water: { color: '#0277BD', fillColor: '#29B6F6', fillOpacity: 0.35, weight: 2, radius: 6 },
   storage: { color: '#5E35B1', fillColor: '#7E57C2', fillOpacity: 0.35, weight: 2, radius: 6 },
};

const DETAIL_LABELS = {
   block: 'Blok tanaman',
   plant: 'Lokasi tanaman',
   tree: 'Pohon kopi',
   road: 'Jalan perkebunan',
   building: 'Bangunan',
   facility: 'Fasilitas',
   water: 'Sumber air',
   storage: 'Penyimpanan hasil panen',
};

const OSM_URL = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
const OSM_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';

function escapeHtml(value) {
   return String(value ?? '').replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;',
   }[char]));
}

function parseJsonScript(id, fallback = null) {
   const el = document.getElementById(id);

   if (!el) {
      return fallback;
   }

   try {
      return JSON.parse(el.textContent || 'null');
   } catch (error) {
      console.warn(`[LandMap] JSON ${id} tidak valid`, error);
      return fallback;
   }
}

function statusColor(status) {
   return STATUS_COLORS[status] || '#6C757D';
}

function boundaryStyle(status) {
   const color = statusColor(status);

   return {
      color,
      fillColor: color,
      weight: 2.5,
      fillOpacity: 0.25,
      opacity: 0.9,
   };
}

function editorStyle() {
   return {
      color: '#696CFF',
      fillColor: '#696CFF',
      weight: 2.5,
      fillOpacity: 0.18,
   };
}

function toFeature(geometry) {
   if (!geometry) {
      return null;
   }

   return feature(geometry);
}

function geometryMetrics(geometry) {
   if (!geometry) {
      return null;
   }

   try {
      const f = toFeature(geometry);
      const areaSqm = turfArea(f);
      const center = turfCentroid(f).geometry.coordinates;
      const valid = booleanValid(f);

      return {
         areaSqm,
         areaHa: areaSqm / 10000,
         centroid: [Number(center[1]), Number(center[0])],
         valid,
      };
   } catch (error) {
      console.warn('[LandMap] Gagal menghitung geometri', error);
      return null;
   }
}

function outerRing(geometry) {
   if (!geometry || !Array.isArray(geometry.coordinates)) {
      return [];
   }

   if (geometry.type === 'Polygon') {
      return geometry.coordinates[0] || [];
   }

   if (geometry.type === 'MultiPolygon') {
      return geometry.coordinates.flatMap((polygon) => polygon[0] || []);
   }

   return [];
}

function pointCount(geometry) {
   if (!geometry || !Array.isArray(geometry.coordinates)) {
      return 0;
   }

   const polygons = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.coordinates;
   let count = 0;

   polygons.forEach((polygon) => {
      (polygon || []).forEach((ring) => {
         if (!Array.isArray(ring) || ring.length === 0) {
            return;
         }

         count += ring.length;

         const first = ring[0];
         const last = ring[ring.length - 1];

         if (first && last && first[0] === last[0] && first[1] === last[1]) {
            count -= 1;
         }
      });
   });

   return count;
}

function formatNumber(value, digits = 0) {
   return new Intl.NumberFormat('id-ID', {
      minimumFractionDigits: digits,
      maximumFractionDigits: digits,
   }).format(Number(value || 0));
}

function formatCoordinate(position) {
   return `${Number(position[0]).toFixed(7)}, ${Number(position[1]).toFixed(7)}`;
}

function notifyError(message) {
   if (window.AlertHandler?.showError) {
      window.AlertHandler.showError(message);
   } else {
      window.alert(message);
   }
}

function notifySuccess(message) {
   if (window.AlertHandler?.showSuccess) {
      window.AlertHandler.showSuccess(message);
   }
}

function createBaseMap(element, options = {}) {
   const map = L.map(element, {
      zoomControl: true,
      scrollWheelZoom: true,
      attributionControl: true,
      ...options,
   });

   L.tileLayer(OSM_URL, {
      maxZoom: 19,
      attribution: OSM_ATTRIBUTION,
   }).addTo(map);

   return map;
}

function makeDivIcon(html, className = '') {
   return L.divIcon({
      html,
      className: `land-div-icon ${className}`.trim(),
      iconSize: [28, 28],
      iconAnchor: [14, 14],
   });
}

function popupHtml(land) {
   const status = escapeHtml(land.status_label || land.status || '-');
   const area = formatNumber(land.area_hectare, 4);
   const owner = escapeHtml(land.owner || '-');
   const variety = escapeHtml(land.variety || '-');

   return `
      <div class="land-popup-title">${escapeHtml(land.name || '-')}</div>
      <div class="land-popup-meta">
         <div><span class="land-status-dot" style="background:${statusColor(land.status)}"></span>${status}</div>
         <div>Kode: ${escapeHtml(land.code || '-')}</div>
         <div>Pemilik: ${owner}</div>
         <div>Varietas: ${variety}</div>
         <div>Luas: ${formatNumber(land.area_sqm, 0)} m² · ${area} ha</div>
      </div>
      <a href="${escapeHtml(land.show_url || '#')}" class="btn btn-sm btn-primary mt-2">Lihat Detail Lahan</a>
   `;
}

/* -------------------------------------------------------------------------- */
/* Overview map (index)                                                       */
/* -------------------------------------------------------------------------- */
function initOverviewMap() {
   const element = document.getElementById('lands-overview-map');

   if (!element) {
      return;
   }

   const lands = parseJsonScript('lands-map-data', []) || [];
   const map = createBaseMap(element).setView([-2.5, 118], 5);
   const bounds = L.latLngBounds([]);
   let drawn = 0;

   lands.forEach((land) => {
      if (!land.boundary) {
         return;
      }

      const layer = L.geoJSON(land.boundary, {
         style: () => boundaryStyle(land.status),
         onEachFeature: (featureItem, leafletLayer) => {
            leafletLayer.bindPopup(popupHtml(land));
            leafletLayer.on('mouseover', () => leafletLayer.setStyle({ fillOpacity: 0.4, weight: 3 }));
            leafletLayer.on('mouseout', () => leafletLayer.setStyle({ fillOpacity: 0.25, weight: 2.5 }));
         },
      }).addTo(map);

      const layerBounds = layer.getBounds();

      if (layerBounds.isValid()) {
         bounds.extend(layerBounds);
         drawn += 1;
      }
   });

   const empty = document.getElementById('lands-overview-empty');

   if (drawn > 0 && bounds.isValid()) {
      map.fitBounds(bounds, { padding: [24, 24] });
      empty?.classList.add('d-none');
   } else {
      empty?.classList.remove('d-none');
   }
}

/* -------------------------------------------------------------------------- */
/* Detail map (show)                                                          */
/* -------------------------------------------------------------------------- */
function detailLayerStyle(type) {
   return DETAIL_STYLES[type] || { color: '#6C757D', fillColor: '#ADB5BD', weight: 2, fillOpacity: 0.25 };
}

function initDetailMap() {
   const element = document.getElementById('land-detail-map');

   if (!element) {
      return;
   }

   const land = parseJsonScript('land-map-data', null);

   if (!land) {
      return;
   }

   const hasBoundary = Boolean(land.boundary);
   const hasDetail = Array.isArray(land.detail?.features) && land.detail.features.length > 0;
   const center = land.centroid_latitude && land.centroid_longitude
      ? [Number(land.centroid_latitude), Number(land.centroid_longitude)]
      : [-2.5, 118];

   const map = createBaseMap(element).setView(center, hasBoundary ? 15 : 5);
   const bounds = L.latLngBounds([]);

   if (hasBoundary) {
      const boundaryLayer = L.geoJSON(land.boundary, {
         style: () => boundaryStyle(land.status),
      }).addTo(map);

      boundaryLayer.bindPopup(popupHtml(land));

      if (boundaryLayer.getBounds().isValid()) {
         bounds.extend(boundaryLayer.getBounds());
      }
   }

   if (hasDetail) {
      const toggleContainer = document.getElementById('land-detail-toggles');
      const types = [...new Set(land.detail.features.map((f) => f.properties?.type).filter(Boolean))];

      types.forEach((type) => {
         if (!DETAIL_STYLES[type]) {
            return;
         }

         const style = detailLayerStyle(type);
         const layer = L.geoJSON(
            { type: 'FeatureCollection', features: land.detail.features.filter((f) => f.properties?.type === type) },
            {
               style: () => style,
               pointToLayer: (featureItem, latlng) => L.circleMarker(latlng, {
                  radius: style.radius || 5,
                  color: style.color,
                  fillColor: style.fillColor,
                  fillOpacity: style.fillOpacity,
                  weight: style.weight,
               }),
               onEachFeature: (featureItem, leafletLayer) => {
                  const name = featureItem.properties?.name;
                  const description = featureItem.properties?.description;

                  if (name || description) {
                     leafletLayer.bindPopup(
                        `<div class="land-popup-title">${escapeHtml(name || DETAIL_LABELS[type])}</div>` +
                        (description ? `<div class="land-popup-meta">${escapeHtml(description)}</div>` : '')
                     );
                  }
               },
            }
         ).addTo(map);

         if (layer.getBounds().isValid()) {
            bounds.extend(layer.getBounds());
         }

         const id = `land-detail-layer-${type}`;
         const wrapper = document.createElement('div');
         wrapper.className = 'form-check';
         wrapper.innerHTML = `
            <input class="form-check-input" type="checkbox" id="${id}" checked>
            <label class="form-check-label" for="${id}">
               <span class="land-status-dot" style="background:${style.color}"></span>${DETAIL_LABELS[type] || type}
            </label>
         `;
         toggleContainer?.appendChild(wrapper);

         wrapper.querySelector('input')?.addEventListener('change', (event) => {
            if (event.target.checked) {
               map.addLayer(layer);
            } else {
               map.removeLayer(layer);
            }
         });
      });
   }

   if (bounds.isValid()) {
      map.fitBounds(bounds, { padding: [24, 24] });
   }

   map.whenReady(() => map.invalidateSize());
}

/* -------------------------------------------------------------------------- */
/* Editor map (create/edit)                                                   */
/* -------------------------------------------------------------------------- */
function initEditorMap() {
   const element = document.getElementById('land-editor-map');
   const hiddenInput = document.getElementById('boundary_geojson');

   if (!element || !hiddenInput) {
      return;
   }

   const initialBoundaryValue = parseJsonScript('land-boundary-data', null);
   let initialBoundary = initialBoundaryValue;

   if (typeof initialBoundary === 'string' && initialBoundary.trim() !== '') {
      try {
         initialBoundary = JSON.parse(initialBoundary);
      } catch (error) {
         initialBoundary = null;
      }
   }
   const initialLat = parseFloat(document.getElementById('latitude')?.value || 'NaN');
   const initialLng = parseFloat(document.getElementById('longitude')?.value || 'NaN');
   const areaInput = document.getElementById('area_hectares');

   let initialCenter = [-2.5, 118];
   let initialZoom = 5;
   const initialMetrics = geometryMetrics(initialBoundary);

   if (initialMetrics?.centroid) {
      initialCenter = initialMetrics.centroid;
      initialZoom = 15;
   } else if (!Number.isNaN(initialLat) && !Number.isNaN(initialLng)) {
      initialCenter = [initialLat, initialLng];
      initialZoom = 15;
   }

   const map = createBaseMap(element).setView(initialCenter, initialZoom);
   const drawnItems = L.featureGroup().addTo(map);
   const searchLayer = L.layerGroup().addTo(map);
   let activeDrawHandler = null;

   const stats = {
      sqm: document.getElementById('land-area-sqm'),
      ha: document.getElementById('land-area-ha'),
      points: document.getElementById('land-point-count'),
      centroid: document.getElementById('land-centroid'),
      validity: document.getElementById('land-geometry-status'),
      coordinates: document.getElementById('land-coordinates'),
      empty: document.getElementById('land-map-empty'),
   };

   function firstLayer() {
      let result = null;
      drawnItems.eachLayer((layer) => {
         if (!result) {
            result = layer;
         }
      });
      return result;
   }

   function collectGeometry() {
      const polygons = [];

      drawnItems.eachLayer((layer) => {
         if (typeof layer.toGeoJSON !== 'function') {
            return;
         }

         const geoJson = layer.toGeoJSON();
         const geometry = geoJson?.type === 'Feature' ? geoJson.geometry : null;

         if (!geometry) {
            return;
         }

         if (geometry.type === 'Polygon') {
            polygons.push(geometry.coordinates);
         } else if (geometry.type === 'MultiPolygon') {
            geometry.coordinates.forEach((coordinates) => polygons.push(coordinates));
         }
      });

      if (polygons.length === 0) {
         return null;
      }

      if (polygons.length === 1) {
         return { type: 'Polygon', coordinates: polygons[0] };
      }

      return { type: 'MultiPolygon', coordinates: polygons };
   }

   function setStatsEmpty() {
      if (stats.sqm) stats.sqm.textContent = '—';
      if (stats.ha) stats.ha.textContent = '—';
      if (stats.points) stats.points.textContent = '0';
      if (stats.centroid) stats.centroid.textContent = '—';
      if (stats.validity) {
         stats.validity.textContent = 'Belum digambar';
         stats.validity.className = 'badge bg-label-secondary';
      }
      if (stats.coordinates) stats.coordinates.innerHTML = '';
      stats.empty?.classList.remove('d-none');

      if (areaInput) {
         areaInput.readOnly = false;
      }
   }

   function renderCoordinates(geometry) {
      if (!stats.coordinates) {
         return;
      }

      const ring = outerRing(geometry);
      stats.coordinates.innerHTML = ring
         .map((position) => `<li>Lon: <strong>${formatCoordinate(position)}</strong></li>`)
         .join('');
   }

   function setStats(metrics, geometry) {
      if (!metrics) {
         setStatsEmpty();
         return;
      }

      if (stats.sqm) stats.sqm.textContent = `${formatNumber(metrics.areaSqm, 0)} m²`;
      if (stats.ha) stats.ha.textContent = `${formatNumber(metrics.areaHa, 4)} ha`;
      if (stats.points) stats.points.textContent = formatNumber(pointCount(geometry));
      if (stats.centroid) stats.centroid.textContent = formatCoordinate([metrics.centroid[1], metrics.centroid[0]]);
      if (stats.validity) {
         stats.validity.textContent = metrics.valid ? (metrics.areaSqm > 0 ? 'Geometri valid' : 'Luas nol') : 'Geometri tidak valid';
         stats.validity.className = `badge ${metrics.valid && metrics.areaSqm > 0 ? 'bg-label-success' : 'bg-label-danger'}`;
      }

      renderCoordinates(geometry);
      stats.empty?.classList.add('d-none');

      if (areaInput) {
         areaInput.value = Number(metrics.areaHa).toFixed(2);
         areaInput.readOnly = true;
      }
   }

   function syncBoundary() {
      const layer = firstLayer();

      if (!layer) {
         hiddenInput.value = '';
         setStatsEmpty();
         return null;
      }

      const geometry = collectGeometry();
      const metrics = geometryMetrics(geometry);

      if (!metrics || !metrics.valid || metrics.areaSqm <= 0) {
         hiddenInput.value = '';
         setStats(metrics, geometry);
         return metrics;
      }

      hiddenInput.value = JSON.stringify(geometry);
      setStats(metrics, geometry);

      return metrics;
   }

   function addBoundary(geometry, fit = true) {
      drawnItems.clearLayers();

      if (!geometry) {
         syncBoundary();
         return;
      }

      const group = L.geoJSON(geometry, {
         style: () => editorStyle(),
      });

      group.eachLayer((layer) => {
         if (typeof layer.setStyle === 'function') {
            layer.setStyle(editorStyle());
         }

         drawnItems.addLayer(layer);
      });

      if (fit && drawnItems.getBounds().isValid()) {
         map.fitBounds(drawnItems.getBounds(), { padding: [24, 24] });
      }

      syncBoundary();
   }

   function clearSearch() {
      searchLayer.clearLayers();
   }

   if (initialBoundary) {
      addBoundary(initialBoundary, true);
   } else {
      setStatsEmpty();
   }

   // Leaflet.draw events carry the created layer in the callback argument.
   map.on('draw:created', (event) => {
      drawnItems.clearLayers();
      event.layer.setStyle?.(editorStyle());
      drawnItems.addLayer(event.layer);
      map.fitBounds(event.layer.getBounds(), { padding: [24, 24] });
      syncBoundary();
   });

   map.on('draw:edited', () => syncBoundary());
   map.on('draw:deleted', () => syncBoundary());

   const drawButton = document.querySelector('[data-land-action="draw"]');
   const editButton = document.querySelector('[data-land-action="edit"]');
   const deleteButton = document.querySelector('[data-land-action="delete"]');
   const resetButton = document.querySelector('[data-land-action="reset"]');
   const saveButton = document.querySelector('[data-land-action="save"]');
   let activeEditHandler = null;
   let activeDeleteHandler = null;

   function commitActiveHandlers() {
      if (activeDrawHandler?.enabled?.()) {
         activeDrawHandler.disable();
      }

      if (activeEditHandler?.enabled?.()) {
         activeEditHandler.save();
         activeEditHandler.disable();
         activeEditHandler = null;
      }

      if (activeDeleteHandler?.enabled?.()) {
         activeDeleteHandler.save();
         activeDeleteHandler.disable();
         activeDeleteHandler = null;
      }
   }

   if (activeDrawHandler) {
      activeDrawHandler.disable();
   }

   drawButton?.addEventListener('click', () => {
      commitActiveHandlers();

      activeDrawHandler = new L.Draw.Polygon(map, {
         allowIntersection: false,
         showArea: true,
         shapeOptions: editorStyle(),
         metric: true,
      });
      activeDrawHandler.enable();
   });

   editButton?.addEventListener('click', () => {
      if (!firstLayer()) {
         notifyError('Belum ada polygon untuk diedit. Gambar batas lahan terlebih dahulu.');
         return;
      }

      commitActiveHandlers();

      activeEditHandler = new L.EditToolbar.Edit(map, {
         featureGroup: drawnItems,
         selectedPathOptions: { maintainColor: true, opacity: 0.6, fillOpacity: 0.2 },
         poly: { allowIntersection: false },
      });
      activeEditHandler.enable();
   });

   deleteButton?.addEventListener('click', () => {
      if (!firstLayer()) {
         notifyError('Belum ada polygon untuk dihapus.');
         return;
      }

      commitActiveHandlers();

      activeDeleteHandler = new L.EditToolbar.Delete(map, { featureGroup: drawnItems });
      activeDeleteHandler.enable();
   });

   resetButton?.addEventListener('click', () => {
      commitActiveHandlers();

      if (initialBoundary) {
         addBoundary(initialBoundary, true);
         notifySuccess('Batas lahan dikembalikan ke kondisi tersimpan.');
      } else {
         drawnItems.clearLayers();
         hiddenInput.value = '';
         setStatsEmpty();
         notifySuccess('Gambar batas lahan direset.');
      }
   });

   saveButton?.addEventListener('click', () => {
      commitActiveHandlers();

      const metrics = syncBoundary();

      if (!firstLayer()) {
         notifyError('Gambar polygon batas lahan terlebih dahulu.');
         return;
      }

      if (!metrics?.valid || metrics.areaSqm <= 0) {
         notifyError('Polygon belum valid. Periksa perpotongan garis atau titik batas.');
         return;
      }

      notifySuccess('Batas lahan siap disimpan. Klik Preview & Simpan untuk menyimpan data.');
   });

   // Search with Nominatim (manual submit to respect usage policy).
   const searchInput = document.getElementById('land-search-input');
   const searchButton = document.getElementById('land-search-button');
   const searchResults = document.getElementById('land-search-results');
   const gpsButton = document.getElementById('land-gps-button');

   async function runSearch() {
      const query = searchInput?.value?.trim();

      if (!query) {
         searchInput?.focus();
         return;
      }

      if (searchResults) {
         searchResults.innerHTML = '<div class="px-3 py-2 text-muted small">Mencari lokasi…</div>';
         searchResults.classList.remove('d-none');
      }

      try {
         const url = new URL('https://nominatim.openstreetmap.org/search');
         url.searchParams.set('format', 'jsonv2');
         url.searchParams.set('q', query);
         url.searchParams.set('limit', '6');
         url.searchParams.set('addressdetails', '1');
         url.searchParams.set('countrycodes', 'id');

         const response = await fetch(url.toString(), {
            headers: { Accept: 'application/json' },
         });

         if (!response.ok) {
            throw new Error('Pencarian lokasi gagal.');
         }

         const results = await response.json();

         if (!Array.isArray(results) || results.length === 0) {
            searchResults.innerHTML = '<div class="px-3 py-2 text-muted small">Lokasi tidak ditemukan. Coba kata kunci lain.</div>';
            return;
         }

         searchResults.innerHTML = '';

         results.forEach((result) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.innerHTML = `<strong>${escapeHtml(result.display_name)}</strong><br><small>${escapeHtml(result.type || '')}</small>`;
            button.addEventListener('click', () => {
               clearSearch();
               const lat = parseFloat(result.lat);
               const lon = parseFloat(result.lon);
               map.setView([lat, lon], 16);
               L.marker([lat, lon], {
                  icon: makeDivIcon('<i class="ri-map-pin-2-fill" style="color:#696CFF;font-size:1.5rem;line-height:1;"></i>'),
               })
                  .addTo(searchLayer)
                  .bindPopup(escapeHtml(result.display_name));
               searchResults.classList.add('d-none');
            });
            searchResults.appendChild(button);
         });
      } catch (error) {
         console.error(error);
         if (searchResults) {
            searchResults.innerHTML = '<div class="px-3 py-2 text-danger small">Pencarian gagal. Periksa koneksi internet.</div>';
         }
      }
   }

   searchButton?.addEventListener('click', runSearch);
   searchInput?.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
         event.preventDefault();
         runSearch();
      }
   });

   gpsButton?.addEventListener('click', () => {
      if (!navigator.geolocation) {
         notifyError('Browser tidak mendukung Geolocation API.');
         return;
      }

      gpsButton.disabled = true;
      gpsButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari…';

      navigator.geolocation.getCurrentPosition(
         (position) => {
            const { latitude, longitude, accuracy } = position.coords;
            clearSearch();
            map.setView([latitude, longitude], 17);
            L.circle([latitude, longitude], {
               radius: accuracy || 30,
               color: '#03A9F4',
               fillColor: '#03A9F4',
               fillOpacity: 0.12,
               weight: 1,
            }).addTo(searchLayer);
            L.marker([latitude, longitude], {
               icon: makeDivIcon('<i class="ri-map-pin-user-fill" style="color:#03A9F4;font-size:1.5rem;line-height:1;"></i>'),
            })
               .addTo(searchLayer)
               .bindPopup('Posisi Anda saat ini');
            gpsButton.disabled = false;
            gpsButton.innerHTML = '<i class="ri-crosshair-2-line me-1"></i> Lokasi Saya';
         },
         (error) => {
            console.warn(error);
            notifyError('Lokasi tidak dapat diambil. Pastikan izin lokasi diaktifkan.');
            gpsButton.disabled = false;
            gpsButton.innerHTML = '<i class="ri-crosshair-2-line me-1"></i> Lokasi Saya';
         },
         { enableHighAccuracy: true, timeout: 15000, maximumAge: 30000 }
      );
   });

   // Ensure the hidden input is always synchronized before submit.
   const form = hiddenInput.closest('form');
   form?.addEventListener('submit', (event) => {
      if (!firstLayer()) {
         return;
      }

      const metrics = syncBoundary();

      if (!metrics?.valid || metrics.areaSqm <= 0) {
         event.preventDefault();
         notifyError('Polygon batas lahan tidak valid. Perbaiki perpotongan garis atau titik batas sebelum menyimpan.');
      }
   });

   // Preview modal.
   const previewModal = document.getElementById('landPreviewModal');
   const previewMapElement = document.getElementById('land-preview-map');
   let previewMap = null;
   let previewLayer = null;

   function fillPreview() {
      const geometry = collectGeometry();
      const metrics = geometryMetrics(geometry);
      const name = document.getElementById('name')?.value || '—';
      const owner = document.getElementById('farmer_id');
      const ownerLabel = owner?.selectedOptions?.[0]?.textContent || document.getElementById('owner-label')?.textContent || '—';
      const variety = document.getElementById('variety_id');
      const varietyLabel = variety?.selectedOptions?.[0]?.textContent || '—';

      document.getElementById('preview-name').textContent = name;
      document.getElementById('preview-owner').textContent = ownerLabel;
      document.getElementById('preview-variety').textContent = varietyLabel;
      document.getElementById('preview-area-sqm').textContent = metrics ? `${formatNumber(metrics.areaSqm, 0)} m²` : 'Belum digambar';
      document.getElementById('preview-area-ha').textContent = metrics ? `${formatNumber(metrics.areaHa, 4)} ha` : '—';
      document.getElementById('preview-points').textContent = metrics ? formatNumber(pointCount(geometry)) : '0';
      document.getElementById('preview-centroid').textContent = metrics ? formatCoordinate([metrics.centroid[1], metrics.centroid[0]]) : '—';
      document.getElementById('preview-status').textContent = metrics?.valid && metrics.areaSqm > 0 ? 'Valid' : 'Belum valid';

      const status = document.getElementById('preview-status');
      status.className = `badge ${metrics?.valid && metrics.areaSqm > 0 ? 'bg-label-success' : 'bg-label-warning'}`;

      if (previewMapElement) {
         if (!previewMap) {
            previewMap = createBaseMap(previewMapElement, { zoomControl: false, attributionControl: false }).setView([-2.5, 118], 5);
         }

         if (previewLayer) {
            previewMap.removeLayer(previewLayer);
         }

         if (geometry) {
            previewLayer = L.geoJSON(geometry, { style: () => editorStyle() }).addTo(previewMap);
            previewMap.fitBounds(previewLayer.getBounds(), { padding: [18, 18] });
         } else {
            previewMap.setView([-2.5, 118], 5);
         }

         previewMap.invalidateSize();
      }
   }

   previewModal?.addEventListener('show.bs.modal', () => {
      syncBoundary();
      fillPreview();
      setTimeout(() => previewMap?.invalidateSize(), 120);
   });

   document.getElementById('land-preview-button')?.addEventListener('click', () => {
      const layer = firstLayer();

      if (layer) {
         const metrics = syncBoundary();

         if (!metrics?.valid || metrics.areaSqm <= 0) {
            notifyError('Polygon belum valid. Perbaiki batas lahan sebelum menyimpan.');
            return;
         }
      }

      fillPreview();

      if (previewModal && window.bootstrap?.Modal) {
         window.bootstrap.Modal.getOrCreateInstance(previewModal).show();
      } else if (previewModal) {
         previewModal.classList.add('show');
         previewModal.style.display = 'block';
      }
   });

   window.addEventListener('resize', () => map.invalidateSize());

   setTimeout(() => map.invalidateSize(), 150);
}

/* -------------------------------------------------------------------------- */
/* Collector verification map                                                 */
/* -------------------------------------------------------------------------- */
function initVerificationMap() {
   const element = document.getElementById('verification-map');

   if (!element) {
      return;
   }

   const lands = parseJsonScript('verification-lands-data', []) || [];
   const select = document.getElementById('land_id');
   const map = createBaseMap(element).setView([-2.5, 118], 5);
   const bounds = L.latLngBounds([]);
   const layerById = new Map();

   lands.forEach((land) => {
      if (!land.boundary) {
         return;
      }

      const layer = L.geoJSON(land.boundary, {
         style: () => boundaryStyle(land.status),
         onEachFeature: (featureItem, leafletLayer) => {
            leafletLayer.bindPopup(popupHtml(land));
            leafletLayer.on('click', () => {
               if (select) {
                  select.value = String(land.id);
                  select.dispatchEvent(new Event('change'));
               }
            });
         },
      }).addTo(map);

      layerById.set(String(land.id), { layer, land });

      if (layer.getBounds().isValid()) {
         bounds.extend(layer.getBounds());
      }
   });

   if (bounds.isValid()) {
      map.fitBounds(bounds, { padding: [24, 24] });
   }

   const info = document.getElementById('verification-land-info');

   function renderInfo(land) {
      if (!info) {
         return;
      }

      if (!land) {
         info.innerHTML = '<div class="text-muted small">Pilih lahan pada peta atau dropdown untuk melihat detail.</div>';
         return;
      }

      info.innerHTML = `
         <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
               <div class="fw-bold">${escapeHtml(land.name)}</div>
               <div class="text-muted small">${escapeHtml(land.code || '-')} · ${escapeHtml(land.owner || '-')}</div>
            </div>
            <span class="badge" style="background:${statusColor(land.status)};color:#fff">${escapeHtml(land.status_label || land.status)}</span>
         </div>
         <dl class="row mb-0 small">
            <dt class="col-5">Luas hitung</dt><dd class="col-7">${formatNumber(land.area_sqm, 0)} m² (${formatNumber(land.area_hectare, 4)} ha)</dd>
            <dt class="col-5">Titik batas</dt><dd class="col-7">${formatNumber(land.point_count)}</dd>
            <dt class="col-5">Pusat lahan</dt><dd class="col-7">${land.centroid_latitude !== null ? `${land.centroid_latitude}, ${land.centroid_longitude}` : '—'}</dd>
            <dt class="col-5">Varietas</dt><dd class="col-7">${escapeHtml(land.variety || '-')}</dd>
         </dl>
         <a href="${escapeHtml(land.show_url || '#')}" class="btn btn-sm btn-outline-primary mt-2">
            <i class="ri-map-2-line me-1"></i> Buka Detail Lahan
         </a>
      `;
   }

   select?.addEventListener('change', () => {
      const selected = layerById.get(String(select.value));

      if (!selected) {
         renderInfo(null);
         return;
      }

      const { layer, land } = selected;

      if (layer.getBounds().isValid()) {
         map.flyToBounds(layer.getBounds(), { padding: [30, 30], maxZoom: 17 });
      }

      layer.openPopup();
      renderInfo(land);

      const checked = document.getElementById('checked_area');
      const verified = document.getElementById('verified_area');

      if (checked && (!checked.value || checked.dataset.autoFilled !== 'false')) {
         checked.value = Number(land.area_hectare || 0).toFixed(2);
         checked.dataset.autoFilled = 'true';
      }

      if (verified && !verified.value) {
         verified.value = Number(land.area_hectare || 0).toFixed(2);
      }
   });

   ['checked_area', 'verified_area'].forEach((id) => {
      document.getElementById(id)?.addEventListener('input', (event) => {
         event.target.dataset.autoFilled = 'false';
      });
   });

   if (select?.value) {
      select.dispatchEvent(new Event('change'));
   } else {
      renderInfo(null);
   }

   setTimeout(() => map.invalidateSize(), 150);
}

document.addEventListener('DOMContentLoaded', () => {
   initOverviewMap();
   initDetailMap();
   initEditorMap();
   initVerificationMap();
});
