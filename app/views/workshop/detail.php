<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-info-circle me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Informasi lengkap workshop sepatu</p>
    </div>

    <div class="row">
      <div class="col-md-8">
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-info text-white">
            <h5 class="mb-0">Informasi Workshop</h5>
          </div>
          <div class="card-body">
            <table class="table table-borderless">
              <tr>
                <td width="30%"><strong>Nama Workshop</strong></td>
                <td>: <?= htmlspecialchars($workshop['nama'] ?? '') ?></td>
              </tr>
              <tr>
                <td><strong>Alamat</strong></td>
                <td>: <?= htmlspecialchars($workshop['alamat'] ?? '') ?></td>
              </tr>
              <tr>
                <td><strong>Telepon</strong></td>
                <td>: <?= htmlspecialchars($workshop['telepon'] ?? '-') ?></td>
              </tr>
              <tr>
                <td><strong>Email</strong></td>
                <td>: <?= htmlspecialchars($workshop['email'] ?? '-') ?></td>
              </tr>
              <tr>
                <td><strong>Kapasitas Produksi</strong></td>
                <td>: <?= number_format($workshop['kapasitas_produksi'] ?? 0) ?> pasang/bulan</td>
              </tr>
              <tr>
                <td><strong>Jumlah Karyawan</strong></td>
                <td>: <?= $workshop['jumlah_karyawan'] ?? 0 ?> orang</td>
              </tr>
              <tr>
                <td><strong>Tahun Berdiri</strong></td>
                <td>: <?= $workshop['tahun_berdiri'] ?? '-' ?></td>
              </tr>
              <tr>
                <td><strong>Status</strong></td>
                <td>:
                  <?php
                  $status = $workshop['status_usaha'] ?? 'Tidak Aktif';
                  if ($status == 'Aktif'):
                  ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars($status) ?></span>
                  <?php endif; ?>
                </td>
              </tr>
              <tr>
                <td><strong>Koordinat</strong></td>
                <td>: <?= number_format($workshop['latitude'], 6) ?>, <?= number_format($workshop['longitude'], 6) ?></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Supplier Terhubung</h5>
          </div>
          <div class="card-body">
            <?php if (!empty($suppliers)): ?>
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>Nama Supplier</th>
                      <th>Jenis Bahan</th>
                      <th>Telepon</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($suppliers as $index => $supplier): ?>
                      <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($supplier['nama']) ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($supplier['jenis_bahan']) ?></span></td>
                        <td><?= htmlspecialchars($supplier['telepon'] ?? '-') ?></td>
                        <td>
                          <a href="<?= BASE_URL ?>?controller=supplier&action=detail&id=<?= $supplier['id'] ?>"
                            class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> Detail
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-muted text-center">Belum ada supplier terhubung dengan workshop ini.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0">Lokasi di Peta</h5>
          </div>
          <div class="card-body p-0">
            <div id="map" style="height: 300px;"></div>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-warning text-white">
            <h5 class="mb-0">Aksi</h5>
          </div>
          <div class="card-body">
            <a href="<?= BASE_URL ?>/?controller=workshop&action=edit&id=<?= $workshop['id'] ?>"
              class="btn btn-warning w-100 mb-2">
              <i class="fas fa-edit me-2"></i>Edit Workshop
            </a>
            <a href="<?= BASE_URL ?>/?controller=workshop&action=delete&id=<?= $workshop['id'] ?>"
              class="btn btn-danger w-100 mb-2"
              onclick="return confirm('Apakah Anda yakin ingin menghapus workshop ini?')">
              <i class="fas fa-trash me-2"></i>Hapus Workshop
            </a>
            <a href="<?= BASE_URL ?>/?controller=workshop&action=index"
              class="btn btn-secondary w-100">
              <i class="fas fa-arrow-left me-2"></i>Kembali ke List
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    var lat = parseFloat('<?= $workshop['latitude'] ?>');
    var lng = parseFloat('<?= $workshop['longitude'] ?>');

    var map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
      .bindPopup('<strong><?= htmlspecialchars($workshop['nama']) ?></strong><br><?= htmlspecialchars($workshop['alamat']) ?>')
      .openPopup();
  });
</script>