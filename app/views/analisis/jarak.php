<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3><i class="fas fa-ruler-combined me-2"></i>Analisis Jarak (Haversine)</h3>
      <p class="text-muted">Hitung jarak lurus (Euclidean) antara Workshop dan Supplier</p>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">Pilih Lokasi</div>
          <div class="card-body">
            <form method="POST" action="">
              <div class="mb-3">
                <label>Pilih Workshop</label>
                <select name="workshop_id" class="form-select" required>
                  <?php foreach ($workshops as $w): ?>
                    <option value="<?= $w['id'] ?>" <?= (isset($_POST['workshop_id']) && $_POST['workshop_id'] == $w['id']) ? 'selected' : '' ?>>
                      <?= $w['nama'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label>Pilih Supplier</label>
                <select name="supplier_id" class="form-select" required>
                  <?php foreach ($suppliers as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= (isset($_POST['supplier_id']) && $_POST['supplier_id'] == $s['id']) ? 'selected' : '' ?>>
                      <?= $s['nama'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <button type="submit" class="btn btn-primary w-100">Hitung Jarak</button>
            </form>
          </div>
        </div>

        <?php if (isset($hasil) && $hasil): ?>
          <div class="card shadow-sm mt-3 bg-success text-white">
            <div class="card-body">
              <h5>Hasil Analisis</h5>
              <hr>
              <p class="mb-1">Jarak Lurus:</p>
              <h2 class="fw-bold"><?= $hasil['jarak_km'] ?> km</h2>
              <p class="mb-1">Estimasi Waktu (30km/jam):</p>
              <h4><?= $hasil['estimasi_waktu'] ?> menit</h4>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="col-md-8">
        <div class="card shadow-sm h-100">
          <div class="card-body p-0">
            <div id="map" style="height: 500px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  var map = L.map('map').setView([-6.9450, 107.6000], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  <?php if (isset($hasil) && $hasil): ?>
    var wsLat = <?= $hasil['workshop']['latitude'] ?>;
    var wsLng = <?= $hasil['workshop']['longitude'] ?>;
    var supLat = <?= $hasil['supplier']['latitude'] ?>;
    var supLng = <?= $hasil['supplier']['longitude'] ?>;

    // Marker
    L.marker([wsLat, wsLng]).addTo(map).bindPopup("<b><?= $hasil['workshop']['nama'] ?></b><br>Workshop").openPopup();
    L.marker([supLat, supLng]).addTo(map).bindPopup("<b><?= $hasil['supplier']['nama'] ?></b><br>Supplier");

    // Garis
    var latlngs = [
      [wsLat, wsLng],
      [supLat, supLng]
    ];
    var polyline = L.polyline(latlngs, {
      color: 'red',
      weight: 4,
      opacity: 0.7,
      dashArray: '10, 10'
    }).addTo(map);

    map.fitBounds(polyline.getBounds(), {
      padding: [50, 50]
    });
  <?php endif; ?>
</script>