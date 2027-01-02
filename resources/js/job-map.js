import { divIcon, map as createMap, marker, polygon, tileLayer } from 'leaflet';
import 'leaflet/dist/leaflet.css';

const AREA_STYLE = { color: '#006874', weight: 2, fillOpacity: .15, interactive: false };
// The boundary license requires this credit.
const BOUNDARY_STYLE = { ...AREA_STYLE, attribution: 'Boundaries: NAMRIA, PSA, OCHA' };

function baseMap(element, options = {}) {
    const map = createMap(element, { scrollWheelZoom: false, ...options });
    tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
    }).addTo(map);
    return map;
}

function pinMarker(position, options) {
    return marker(position, {
        title: 'Work location',
        icon: divIcon({
            className: 'job-map-pin', iconSize: [44, 44], iconAnchor: [22, 40],
            html: '<span class="material-symbols-outlined" aria-hidden="true">location_on</span>',
        }),
        ...options,
    });
}

// Leaflet needs a visible container, and map tiles should load only when someone sees the map.
function whenVisible(element, start) {
    const observer = new IntersectionObserver(entries => {
        if (!entries.some(entry => entry.isIntersecting && entry.boundingClientRect.width > 0)) return;
        observer.disconnect();
        start();
    });
    observer.observe(element);
}

document.querySelectorAll('[data-job-map]').forEach(element => whenVisible(element, () => {
    // One finger keeps scrolling the page on touch screens; two fingers zoom the map.
    const map = baseMap(element, { dragging: !matchMedia('(pointer: coarse)').matches });
    if (element.dataset.boundary) {
        const outline = polygon(JSON.parse(element.dataset.boundary), BOUNDARY_STYLE);
        map.fitBounds(outline.getBounds(), { maxZoom: 16 });
        outline.addTo(map);
        return;
    }
    const position = [Number(element.dataset.latitude), Number(element.dataset.longitude)];
    map.setView(position, 16);
    pinMarker(position, { interactive: false, keyboard: false }).addTo(map);
}));

document.querySelectorAll('[data-open-map]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    const figure = document.querySelector(link.getAttribute('href'));
    const details = figure.closest('details');
    if (details) details.open = true;
    figure.focus({ preventScroll: true });
    figure.scrollIntoView({ block: 'nearest' });
}));

const picker = document.querySelector('[data-pin-picker]');
if (picker) {
    const latitude = picker.querySelector('[name="latitude"]');
    const longitude = picker.querySelector('[name="longitude"]');
    const locate = picker.querySelector('[data-pin-locate]');
    const remove = picker.querySelector('[data-pin-remove]');
    const preview = picker.querySelector('[data-pin-preview]');
    const status = picker.querySelector('[data-pin-status]');
    const canvas = picker.querySelector('[data-pin-map]');
    const hint = picker.querySelector('[data-pin-hint]');
    const form = picker.closest('form');
    let map;
    let pin;
    let barangay;
    let boundaryRequest;
    let addressRequest;
    const confirmation = document.querySelector('[data-pin-confirm]');
    const hasPin = () => latitude.value !== '' && longitude.value !== '';
    const position = () => [Number(latitude.value), Number(longitude.value)];

    function render(recenter = true) {
        form.elements.street.required = !hasPin();
        form.querySelector('[data-street-optional]').hidden = !hasPin();
        remove.hidden = !hasPin();
        preview.hidden = !hasPin() && !barangay;
        hint.textContent = hasPin() ? 'Drag the pin or select a point on the map to move it.'
            : 'The line shows the barangay. Select the work location on the map to add a pin.';
        if (!map || preview.hidden) return;
        map.invalidateSize({ pan: false });
        if (hasPin()) {
            barangay?.remove();
            pin.setLatLng(position()).addTo(map);
            if (recenter) map.setView(position(), 17);
            return;
        }
        pin.remove();
        map.fitBounds(barangay.getBounds());
        barangay.addTo(map);
    }

    async function loadBarangay() {
        boundaryRequest?.abort();
        const request = boundaryRequest = new AbortController();
        const code = form.elements.barangay_code.value;
        let boundary = null;
        if (code) {
            try {
                const response = await fetch(`${picker.dataset.boundaryUrl}?${new URLSearchParams({ barangay: code })}`,
                    { signal: request.signal, headers: { Accept: 'application/json' } });
                // The map is optional, so without a boundary the form simply shows none.
                if (response.ok) ({ boundary } = await response.json());
            } catch {}
        }
        if (request.signal.aborted) return;
        barangay?.remove();
        barangay = boundary && polygon(boundary, BOUNDARY_STYLE);
        if (!hasPin()) render();
    }

    function inPhilippines(lat, lng) {
        return lat >= Number(latitude.min) && lat <= Number(latitude.max)
            && lng >= Number(longitude.min) && lng <= Number(longitude.max);
    }

    // Resolves to undefined when the address could not be checked.
    async function addressAt(lat, lng, signal) {
        try {
            const response = await fetch(picker.dataset.addressUrl, {
                method: 'POST', signal,
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': form.elements._token.value },
                body: JSON.stringify({ latitude: lat.toFixed(6), longitude: lng.toFixed(6) }),
            });
            return response.ok ? await response.json() : undefined;
        } catch {}
    }

    function confirmAddress(address) {
        confirmation.querySelector('[data-pin-confirm-address]').textContent = address;
        confirmation.returnValue = '';
        confirmation.showModal();
        return new Promise(resolve => confirmation.addEventListener('close',
            () => resolve(confirmation.returnValue === 'confirm'), { once: true }));
    }

    async function setPin(lat, lng, recenter, message = '') {
        addressRequest?.abort();
        if (!inPhilippines(lat, lng)) {
            status.textContent = 'The pin must be in the Philippines.';
            render(false);
            return;
        }
        const request = addressRequest = new AbortController();
        status.textContent = 'Checking the address of the pin…';
        const found = await addressAt(lat, lng, request.signal);
        if (request.signal.aborted) return;
        const moved = found?.codes && found.codes.barangay !== form.elements.barangay_code.value;
        if (moved && !await confirmAddress(found.address)) {
            status.textContent = 'Location not changed.';
            render(false);
            return;
        }
        if (moved) form.dispatchEvent(new CustomEvent('pin-address', { detail: found }));
        latitude.value = lat.toFixed(6);
        longitude.value = lng.toFixed(6);
        const note = moved ? 'Address updated for this job. You can add a street or landmark.'
            : found?.codes ? '' : 'The address of this pin could not be found. Check that the address above is correct.';
        status.textContent = [message, note].filter(Boolean).join(' ');
        render(recenter);
        // Tells the form there is something new to save.
        latitude.dispatchEvent(new Event('change', { bubbles: true }));
        if (moved) loadBarangay();
    }

    whenVisible(canvas, () => {
        map = baseMap(canvas);
        const start = hasPin() ? position() : barangay.getBounds().getCenter();
        map.setView(start, 17);
        pin = pinMarker(start, { draggable: true });
        pin.on('dragend', () => { const { lat, lng } = pin.getLatLng(); setPin(lat, lng, false); });
        map.on('click', ({ latlng }) => setPin(latlng.lat, latlng.lng, false));
        render();
    });

    locate.addEventListener('click', () => {
        if (!navigator.geolocation || !window.isSecureContext) {
            status.textContent = 'This browser can’t share your location here. You can continue with the address only.';
            return;
        }
        locate.disabled = true;
        status.textContent = 'Getting your location…';
        navigator.geolocation.getCurrentPosition(({ coords }) => {
            locate.disabled = false;
            setPin(coords.latitude, coords.longitude, true,
                `Pin added, accurate to about ${Math.max(1, Math.round(coords.accuracy)).toLocaleString('en-PH')} m. Move it if needed.`);
        }, error => {
            locate.disabled = false;
            status.textContent = error.code === error.PERMISSION_DENIED
                ? 'Location access is blocked. Allow it in your browser, or continue with the address only.'
                : 'Your location could not be found. Try again, or continue with the address only.';
        }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    });

    remove.addEventListener('click', () => {
        addressRequest?.abort();
        latitude.value = longitude.value = '';
        render();
        status.textContent = 'Pin removed.';
        latitude.dispatchEvent(new Event('change', { bubbles: true }));
        locate.focus();
    });

    form.addEventListener('change', event => {
        if (!event.target.matches('[data-level]')) return;
        addressRequest?.abort();
        loadBarangay();
        if (hasPin()) {
            render(false);
            status.textContent = 'You changed the address. Check that the pin is still in the right place.';
        }
    });

    render();
    loadBarangay();
}
