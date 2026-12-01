/**
 * Leaflet.draw (1.0.4) expects a global `L` and does not import Leaflet itself.
 * Expose the same Leaflet instance before leaflet-draw is evaluated.
 */
import L from 'leaflet';

window.L = L;

export default L;
