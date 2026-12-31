import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import './event-map.css';

export function mountMap(container, point, choose, fail) {
    const map = L.map(container, { scrollWheelZoom: !!choose, touchZoom: true });
    if (!choose) {
        const events = new AbortController();
        const { signal } = events;
        let active = false;
        container.addEventListener('click', () => { active = true; }, { signal, capture: true });
        container.addEventListener('mouseleave', () => { active = false; }, { signal });
        container.addEventListener('focusout', e => {
            if (!container.contains(e.relatedTarget)) active = false;
        }, { signal });
        // Trackpad pinch arrives as Ctrl+wheel. Gate ordinary scrolling before Leaflet handles it.
        container.addEventListener('wheel', e => {
            if (active || e.ctrlKey) map.scrollWheelZoom.enable();
            else map.scrollWheelZoom.disable();
        }, { signal, capture: true, passive: true });
        map.once('unload', () => events.abort());
    }
    map.attributionControl.setPrefix(false);
    map.zoomControl.getContainer().querySelectorAll('a').forEach((button, i) => {
        button.setAttribute('aria-label', i ? 'Perkecil peta' : 'Perbesar peta');
    });
    const tiles = L.tileLayer(container.dataset.tiles, {
        maxZoom: 19, referrerPolicy: 'origin',
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
    });
    let loaded, timeout, marker, closed = false;
    tiles.on('loading', () => {
        loaded = false;
        clearTimeout(timeout);
        timeout = setTimeout(() => { if (!closed) fail(); }, 12000);
    });
    tiles.on('tileload', () => { loaded = true; clearTimeout(timeout); });
    // Leaflet still accesses the map after dispatching the last tile's load event.
    tiles.on('load', () => queueMicrotask(() => {
        if (!loaded && !closed && !tiles.isLoading()) fail();
    }));
    tiles.addTo(map);
    const select = latlng => {
        const { lat, lng } = latlng.wrap();
        choose([lat, lng]);
    };
    if (choose) map.on('click', e => select(e.latlng));
    function move(coords) {
        if (closed) return;
        if (!coords) {
            marker?.remove();
            marker = null;
            if (!map.getZoom()) map.setView([-2, 118], 4);
            return;
        }
        map.setView(coords, Math.max(16, map.getZoom() || 0), { animate: false });
        if (marker) return marker.setLatLng(coords);
        marker = L.marker(coords, {
            draggable: !!choose, title: 'Lokasi acara',
            icon: L.divIcon({ className: 'event-pin', iconSize: [30, 30], iconAnchor: [15, 36] }),
        }).addTo(map);
        if (choose) marker.on('dragend', () => select(marker.getLatLng()));
    }
    move(point);
    const resize = new ResizeObserver(() => { if (!closed) map.invalidateSize(); });
    resize.observe(container);
    return { move, dispose() {
        if (closed) return;
        closed = true;
        clearTimeout(timeout);
        resize.disconnect();
        map.remove();
    } };
}
