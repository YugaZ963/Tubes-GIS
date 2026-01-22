<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-edit me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Edit data supplier bahan baku</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">Form Edit Supplier</h5>
      </div>
      <div class="card-body">
        <form action="<?= BASE_URL ?>?controller=supplier&action=update" method="POST">
          <input type="hidden" name="id" value="<?= $supplier['id'] ?>">

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama"
                  value="<?= htmlspecialchars($supplier['nama'] ?? '') ?>" required>
              </div>

              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($supplier['alamat'] ?? '') ?></textarea>
              </div>

              <div class="mb-3">
                <label for="jenis_bahan" class="form-label">Jenis Bahan <span class="text-danger">*</span></label>
                <select class="form-select" id="jenis_bahan" name="jenis_bahan" required>
                  <option value="">-- Pilih Jenis Bahan --</option>
                  <?php $bahan = $supplier['jenis_bahan'] ?? ''; ?>
                  <option value="Kulit Sapi" <?= $bahan == 'Kulit Sapi' ? 'selected' : '' ?>>Kulit Sapi</option>
                  <option value="Kulit Sintetis" <?= $bahan == 'Kulit Sintetis' ? 'selected' : '' ?>>Kulit Sintetis</option>
                  <option value="Sol Karet" <?= $bahan == 'Sol Karet' ? 'selected' : '' ?>>Sol Karet</option>
                  <option value="Sol EVA" <?= $bahan == 'Sol EVA' ? 'selected' : '' ?>>Sol EVA</option>
                  <option value="Sol PU" <?= $bahan == 'Sol PU' ? 'selected' : '' ?>>Sol PU</option>
                  <option value="Lem Sepatu" <?= $bahan == 'Lem Sepatu' ? 'selected' : '' ?>>Lem Sepatu</option>
                  <option value="Tali Sepatu" <?= $bahan == 'Tali Sepatu' ? 'selected' : '' ?>>Tali Sepatu</option>
                  <option value="Benang" <?= $bahan == 'Benang' ? 'selected' : '' ?>>Benang</option>
                  <option value="Aksesoris" <?= $bahan == 'Aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
                  <option value="Lainnya" <?= $bahan == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="telepon" class="form-label">Telepon</label>
                  <input type="text" class="form-control" id="telepon" name="telepon"
                    value="<?= htmlspecialchars($supplier['telepon'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email"
                    value="<?= htmlspecialchars($supplier['email'] ?? '') ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="kapasitas_supply" class="form-label">Kapasitas Supply</label>
                  <select class="form-select" id="kapasitas_supply" name="kapasitas_supply">
                    <?php $kap = $supplier['kapasitas_supply'] ?? 'Sedang'; ?>
                    <option value="Kecil" <?= $kap == 'Kecil' ? 'selected' : '' ?>>Kecil</option>
                    <option value="Sedang" <?= $kap == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="Besar" <?= $kap == 'Besar' ? 'selected' : '' ?>>Besar</option>
                    <option value="Nasional" <?= $kap == 'Nasional' ? 'selected' : '' ?>>Nasional</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="status" class="form-label">Status</label>
                  <select class="form-select" id="status" name="status">
                    <?php $status = $supplier['status_usaha'] ?? 'Aktif'; ?>
                    <option value="Aktif" <?= $status == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Tidak Aktif" <?= $status == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Lokasi Supplier <span class="text-danger">*</span></label>
                <p class="text-muted small">Klik atau drag marker untuk mengubah lokasi</p>
                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 5px;"></div>
                <div class="row mt-2">
                  <div class="col-md-6">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude"
                      value="<?= $supplier['latitude'] ?>" readonly required>
                  </div>
                  <div class="col-md-6">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude"
                      value="<?= $supplier['longitude'] ?>" readonly required>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <a href="<?= BASE_URL ?>?controller=supplier&action=index" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="submit" class="btn btn-warning text-white">
              <i class="fas fa-save me-2"></i>Update Supplier
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    var lat = parseFloat('<?= $supplier['latitude'] ?>');
    var lng = parseFloat('<?= $supplier['longitude'] ?>');

    var map = L.map('map').setView([lat, lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([lat, lng], {
      draggable: true
    }).addTo(map);

    marker.on('dragend', function(e) {
      var latlng = marker.getLatLng();
      $('#latitude').val(latlng.lat.toFixed(7));
      $('#longitude').val(latlng.lng.toFixed(7));
    });

    map.on('click', function(e) {
      marker.setLatLng(e.latlng);
      $('#latitude').val(e.latlng.lat.toFixed(7));
      $('#longitude').val(e.latlng.lng.toFixed(7));
    });
  });
</script>