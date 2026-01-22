<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Tambahkan supplier bahan baku baru</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Form Tambah Supplier</h5>
      </div>
      <div class="card-body">
        <form action="<?= BASE_URL ?>?controller=supplier&action=store" method="POST">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>

              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
              </div>

              <div class="mb-3">
                <label for="jenis_bahan" class="form-label">Jenis Bahan <span class="text-danger">*</span></label>
                <select class="form-select" id="jenis_bahan" name="jenis_bahan" required>
                  <option value="">-- Pilih Jenis Bahan --</option>
                  <option value="Kulit Sapi">Kulit Sapi</option>
                  <option value="Kulit Sintetis">Kulit Sintetis</option>
                  <option value="Sol Karet">Sol Karet</option>
                  <option value="Sol EVA">Sol EVA</option>
                  <option value="Sol PU">Sol PU</option>
                  <option value="Lem Sepatu">Lem Sepatu</option>
                  <option value="Tali Sepatu">Tali Sepatu</option>
                  <option value="Benang">Benang</option>
                  <option value="Aksesoris">Aksesoris</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="telepon" class="form-label">Telepon</label>
                  <input type="text" class="form-control" id="telepon" name="telepon">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="kapasitas_supply" class="form-label">Kapasitas Supply (unit/bulan)</label>
                  <input type="number" class="form-control" id="kapasitas_supply" name="kapasitas_supply" value="0">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="status" class="form-label">Status</label>
                  <select class="form-select" id="status" name="status">
                    <option value="Aktif" selected>Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Lokasi Supplier <span class="text-danger">*</span></label>
                <p class="text-muted small">Klik pada peta untuk menentukan lokasi</p>
                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 5px;"></div>
                <div class="row mt-2">
                  <div class="col-md-6">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" value="-6.9340" readonly required>
                  </div>
                  <div class="col-md-6">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" value="107.6005" readonly required>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <a href="<?= BASE_URL ?>?controller=supplier&action=index" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Simpan Supplier
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var map = L.map('map').setView([-6.9340, 107.6005], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);
  
  var marker = L.marker([-6.9340, 107.6005], {draggable: true}).addTo(map);
  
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
