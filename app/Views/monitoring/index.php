<div class="card shadow-sm"><div class="card-body"><h2 class="h5">Mapa operacional</h2><div id="map" style="height:420px"></div><div id="positions" class="mt-3 small text-muted"></div></div></div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const map = L.map('map').setView([-23.5505, -46.6333], 11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
  const markers = [];
  const load = async () => {
    const response = await fetch('/api/positions');
    const payload = await response.json();
    markers.forEach(marker => map.removeLayer(marker));
    markers.length = 0;
    document.getElementById('positions').innerHTML = payload.data.map(item => `${item.plate} • ${item.route_name ?? 'Sem rota'} • ${item.latitude}, ${item.longitude}`).join('<br>');
    payload.data.forEach(item => {
      const marker = L.marker([item.latitude, item.longitude]).addTo(map).bindPopup(`${item.plate} - ${item.route_name ?? 'Sem rota'}`);
      markers.push(marker);
    });
  };
  load(); setInterval(load, 15000);
});
</script>
