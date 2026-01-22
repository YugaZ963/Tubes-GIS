<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-edit me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Edit data workshop sepatu</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">Form Edit Workshop</h5>
      </div>
      <div class="card-body">
        <form action="<?= BASE_URL ?>/?controller=workshop&action=update" method="POST" id="workshopForm">
          <input type="hidden" name="id" value="<?= $workshop['id'] ?>">

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Workshop <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama"
                  value="<?= htmlspecialchars($workshop['nama'] ?? '') ?>" required>
              </div>

              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($workshop['alamat'] ?? '') ?></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="telepon" class="form-label">Telepon</label>
                  <input type="text" class="form-control" id="telepon" name="telepon"
                    value="<?= htmlspecialchars($workshop['telepon'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email"
                    value="<?= htmlspecialchars($workshop['email'] ?? '') ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="kapasitas_produksi" class="form-label">Kapasitas Produksi (pasang/bulan)</label>
                  <select class="form-select" id="kapasitas_produksi" name="kapasitas_produksi">
                    <?php $kap = $workshop['kapasitas_produksi'] ?? 'Sedang'; ?>
                    <option value="Kecil" <?= $kap == 'Kecil' ? 'selected' : '' ?>>Kecil</option>
                    <option value="Sedang" <?= $kap == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="Besar" <?= $kap == 'Besar' ? 'selected' : '' ?>>Besar</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="jumlah_karyawan" class="form-label">Jumlah Karyawan</label>
                  <input type="number" class="form-control" id="jumlah_karyawan" name="jumlah_karyawan"
                    value="<?= $workshop['jumlah_karyawan'] ?? 0 ?>">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
                  <input type="number" class="form-control" id="tahun_berdiri" name="tahun_berdiri"
                    value="<?= $workshop['tahun_berdiri'] ?? '' ?>" min="1900" max="<?= date('Y') ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="status" class="form-label">Status</label>
                  <select class="form-select" id="status" name="status">
                    <?php $currentStatus = $workshop['status_usaha'] ?? 'Aktif'; ?>
                    <option value="Aktif" <?= $currentStatus == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Tidak Aktif" <?= $currentStatus == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                    <option value="Tutup Sementara" <?= $currentStatus == 'Tutup Sementara' ? 'selected' : '' ?>>Tutup Sementara</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Lokasi Workshop <span class="text-danger">*</span></label>
                <p class="text-muted small">Klik atau drag marker untuk mengubah lokasi</p>
                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 5px;"></div>
                <div class="row mt-2">
                  <div class="col-md-6">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude"
                      value="<?= $workshop['latitude'] ?>" readonly required>
                  </div>
                  <div class="col-md-6">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude"
                      value="<?= $workshop['longitude'] ?>" readonly required>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <a href="<?= BASE_URL ?>/?controller=workshop&action=index" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="submit" class="btn btn-warning text-white">
              <i class="fas fa-save me-2"></i>Update Workshop
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    var lat = parseFloat('<?= $workshop['latitude'] ?>');
    var lng = parseFloat('<?= $workshop['longitude'] ?>');

    // Inisialisasi Peta
    var map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Tambah Marker yang bisa digeser
    var marker = L.marker([lat, lng], {
      draggable: true
    }).addTo(map);

    // Update input saat marker digeser
    marker.on('dragend', function(e) {
      var latlng = marker.getLatLng();
      $('#latitude').val(latlng.lat.toFixed(7));
      $('#longitude').val(latlng.lng.toFixed(7));
    });

    // Pindahkan marker saat peta diklik
    map.on('click', function(e) {
      marker.setLatLng(e.latlng);
      $('#latitude').val(e.latlng.lat.toFixed(7));
      $('#longitude').val(e.latlng.lng.toFixed(7));
    });
  });
</script>