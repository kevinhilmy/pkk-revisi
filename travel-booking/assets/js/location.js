const jadwalId = document.getElementById('jadwalId')?.value;
const mapEl = document.getElementById('map');
if (jadwalId && mapEl) {
  const map = L.map('map').setView([-6.2, 106.816666], 11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
  const marker = L.marker([-6.2, 106.816666]).addTo(map);

  async function refreshLocation() {
    const res = await fetch(`api/location.php?jadwal_id=${jadwalId}`);
    const loc = await res.json();
    marker.setLatLng([loc.latitude, loc.longitude]);
    map.panTo([loc.latitude, loc.longitude], { animate: true, duration: 0.8 });
  }

  refreshLocation();
  setInterval(refreshLocation, 5000);
}
