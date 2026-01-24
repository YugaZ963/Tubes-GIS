<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3><i class="fas fa-layer-group me-2"></i>Kluster Industri Cibaduyut</h3>
      <p class="text-muted">Peta sebaran konsentrasi Workshop dan Supplier (Zoom Out untuk melihat kluster)</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div id="map" style="height: 600px;"></div>
      </div>
    </div>
  </div>
</div>

<script>
  var map = L.map('map').setView([-6.9450, 107.6000], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  // Buat Grup Kluster
  var markers = L.markerClusterGroup();

  // Data dari PHP
  var workshops = <?= json_encode($workshops) ?>;
  var suppliers = <?= json_encode($suppliers) ?>;

  // Loop Workshop
  workshops.forEach(function(ws) {
    var marker = L.marker([ws.latitude, ws.longitude]);
    marker.bindPopup("<b>" + ws.nama + "</b><br>Workshop");
    markers.addLayer(marker);
  });

  // Loop Supplier
  suppliers.forEach(function(sup) {
    var marker = L.marker([sup.latitude, sup.longitude]);
    marker.bindPopup("<b>" + sup.nama + "</b><br>Supplier");
    markers.addLayer(marker);
  });

  // Tambahkan layer kluster ke peta
  map.addLayer(markers);
</script>