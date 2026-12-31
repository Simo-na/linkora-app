document.addEventListener('DOMContentLoaded', () => {
  const mapElement = document.querySelector('#provider-map');
  const latitudeInput = document.querySelector('#provider-latitude');
  const longitudeInput = document.querySelector('#provider-longitude');
  const status = document.querySelector('#provider-location-status');
  const useLocation = document.querySelector('#provider-use-location');
  if (!mapElement || !latitudeInput || !longitudeInput || !window.L) return;

  const fallback = [3.8189, 11.4820];
  const initial = Number.isFinite(window.providerLocation?.lat) && Number.isFinite(window.providerLocation?.lng)
    ? [window.providerLocation.lat, window.providerLocation.lng] : fallback;
  const map = L.map(mapElement).setView(initial, window.providerLocation?.lat ? 14 : 14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
  let marker = null;
  const setPoint = (lat, lng, zoom = 14) => {
    latitudeInput.value = lat.toFixed(7); longitudeInput.value = lng.toFixed(7);
    if (marker) marker.setLatLng([lat, lng]); else marker = L.marker([lat, lng], { draggable: true }).addTo(map).bindPopup('Your service location').openPopup();
    marker.on('dragend', () => { const point = marker.getLatLng(); setPoint(point.lat, point.lng, 14); });
    map.setView([lat, lng], zoom);
  };
  if (window.providerLocation?.lat !== null && window.providerLocation?.lng !== null) setPoint(initial[0], initial[1]);
  map.on('click', (event) => setPoint(event.latlng.lat, event.latlng.lng));
  useLocation?.addEventListener('click', () => {
    if (!navigator.geolocation) { status.textContent = 'Geolocation is not supported by this browser.'; return; }
    status.textContent = 'Requesting your location...';
    navigator.geolocation.getCurrentPosition((position) => { setPoint(position.coords.latitude, position.coords.longitude); status.textContent = 'Location selected. Save your profile to confirm it.'; }, (error) => { status.textContent = ({1:'Location access was denied.',2:'Your location is unavailable.',3:'The location request timed out.'}[error.code] || 'Unable to determine your location.') + ' You can select a point on the map.'; }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 });
  });
  setTimeout(() => map.invalidateSize(), 100);
});