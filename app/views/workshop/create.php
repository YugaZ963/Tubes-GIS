<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-plus-circle me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Tambahkan workshop sepatu baru ke dalam sistem</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Form Tambah Workshop</h5>
      </div>
      <div class="card-body">
        <form action="<?= BASE_URL ?>?controller=workshop&action=store" method="POST" id="workshopForm">
          <div class="row">
            <!-- Kolom Kiri -->
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Workshop <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>

              <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="telepon" class="form-label">Telepon</label>
                  <input type="text" class="form-control" id="telepon" name="telepon" placeholder="0812-xxxx-xxxx">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="kapasitas_produksi" class="form-label">Kapasitas Produksi (pasang/bulan)</label>
                  <input type="number" class="form-control" id="kapasitas_produksi" name="kapasitas_produksi" value="0">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="jumlah_karyawan" class="form-label">Jumlah Karyawan</label>
                  <input type="number" class="form-control" id="jumlah_karyawan" name="jumlah_karyawan" value="0">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
                  <input type="number" class="form-control" id="tahun_berdiri" name="tahun_berdiri" 
                         value="<?= date('Y') ?>" min="1900" max="<?= date('Y') ?>">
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

            <!-- Kolom Kanan - Map -->
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Lokasi Workshop <span class="text-danger">*</span></label>
                <p class="text-muted small">Klik pada peta untuk menentukan lokasi workshop</p>
                
                <div id="map" style="height: 400px; border: 1px solid #ddd; border-radius: 5px;"></div>
                
                <div class="row mt-2">
                  <div class="col-md-6">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" 
                           value="-6.9340" readonly required>
                  </div>
                  <div class="col-md-6">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" 
                           value="107.6005" readonly required>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-4">
            <a href="<?= BASE_URL ?>?controller=workshop&action=index" class="btn btn-secondary">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Simpan Workshop
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Leaflet Map Script -->
<script>
$(document).ready(function() {
  // Initialize map centered at Cibaduyut
  var map = L.map('map').setView([-6.9340, 107.6005], 13);
  
  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);
  
  // Add marker
  var marker = L.marker([-6.9340, 107.6005], {draggable: true}).addTo(map);
  
  // Update coordinates when marker is dragged
  marker.on('dragend', function(e) {
    var latlng = marker.getLatLng();
    $('#latitude').val(latlng.lat.toFixed(7));
    $('#longitude').val(latlng.lng.toFixed(7));
  });
  
  // Update marker when map is clicked
  map.on('click', function(e) {
    marker.setLatLng(e.latlng);
    $('#latitude').val(e.latlng.lat.toFixed(7));
    $('#longitude').val(e.latlng.lng.toFixed(7));
  });
  
  // Form validation
  $('#workshopForm').on('submit', function(e) {
    var nama = $('#nama').val().trim();
    var alamat = $('#alamat').val().trim();
    
    if (nama === '' || alamat === '') {
      e.preventDefault();
      alert('Nama dan Alamat workshop harus diisi!');
      return false;
    }
  });
});
</script>
