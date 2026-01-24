<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3><i class="fas fa-route me-2"></i>Rute Optimal</h3>
      <p class="text-muted">Cari rute jalan tercepat antara Supplier dan Workshop</p>
    </div>

    <div class="row">
      <div class="col-md-3">
        <div class="card mb-3">
          <div class="card-body">
            <label>Titik Awal (Supplier)</label>
            <select id="startPoint" class="form-select mb-3">
              <option value="">-- Pilih Supplier --</option>
              <?php foreach ($suppliers as $s): ?>
                <option value="<?= $s['latitude'] ?>,<?= $s['longitude'] ?>"><?= $s['nama'] ?></option>
              <?php endforeach; ?>
            </select>

            <label>Titik Tujuan (Workshop)</label>
            <select id="endPoint" class="form-select mb-3">
              <option value="">-- Pilih Workshop --</option>
              <?php foreach ($workshops as $w): ?>
                <option value="<?= $w['latitude'] ?>,<?= $w['longitude'] ?>"><?= $w['nama'] ?></option>
              <?php endforeach; ?>
            </select>

            <button onclick="calculateRoute()" class="btn btn-success w-100">
              <i class="fas fa-search-location me-2"></i>Cari Rute
            </button>
          </div>
        </div>
      </div>

      <div class="col-md-9">
        <div class="card shadow-sm">
          <div class="card-body p-0">
            <div id="map" style="height: 600px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  var map = L.map('map').setView([-6.9450, 107.6000], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map);

  var routingControl = null;

  function calculateRoute() {
    var startVal = document.getElementById('startPoint').value;
    var endVal = document.getElementById('endPoint').value;

    if (!startVal || !endVal) {
      alert("Pilih kedua lokasi terlebih dahulu!");
      return;
    }

    var start = startVal.split(',');
    var end = endVal.split(',');

    // Hapus rute lama
    if (routingControl) {
      map.removeControl(routingControl);
    }

    // Buat Rute Baru
    routingControl = L.Routing.control({
      waypoints: [
        L.latLng(start[0], start[1]),
        L.latLng(end[0], end[1])
      ],
      routeWhileDragging: false,
      lineOptions: {
        styles: [{
          color: 'blue',
          opacity: 0.6,
          weight: 5
        }]
      },
      show: true
    }).addTo(map);
  }
</script>