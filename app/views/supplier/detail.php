<div class="content-wrapper">
  <div class="container-fluid">
    <div class="mb-4">
      <h3 class="mb-0"><i class="fas fa-info-circle me-2"></i><?= $pageTitle ?></h3>
      <p class="text-muted mb-0">Informasi lengkap supplier bahan baku</p>
    </div>

    <div class="row">
      <div class="col-md-8">
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-info text-white">
            <h5 class="mb-0">Informasi Supplier</h5>
          </div>
          <div class="card-body">
            <table class="table table-borderless">
              <tr>
                <td width="30%"><strong>Nama Supplier</strong></td>
                <td>: <?= htmlspecialchars($supplier['nama'] ?? '') ?></td>
              </tr>
              <tr>
                <td><strong>Alamat</strong></td>
                <td>: <?= htmlspecialchars($supplier['alamat'] ?? '') ?></td>
              </tr>
              <tr>
                <td><strong>Jenis Bahan</strong></td>
                <td>: <span class="badge bg-info"><?= htmlspecialchars($supplier['jenis_bahan'] ?? '-') ?></span></td>
              </tr>
              <tr>
                <td><strong>Telepon</strong></td>
                <td>: <?= htmlspecialchars($supplier['telepon'] ?? '-') ?></td>
              </tr>
              <tr>
                <td><strong>Email</strong></td>
                <td>: <?= htmlspecialchars($supplier['email'] ?? '-') ?></td>
              </tr>
              <tr>
                <td><strong>Kapasitas Supply</strong></td>
                <td>: <?= htmlspecialchars($supplier['kapasitas_supply'] ?? '-') ?></td>
              </tr>
              <tr>
                <td><strong>Status</strong></td>
                <td>:
                  <?php
                  $status = $supplier['status_usaha'] ?? 'Tidak Aktif';
                  if ($status == 'Aktif'):
                  ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Tidak Aktif</span>
                  <?php endif; ?>
                </td>
              </tr>
              <tr>
                <td><strong>Koordinat</strong></td>
                <td>: <?= number_format($supplier['latitude'], 6) ?>, <?= number_format($supplier['longitude'], 6) ?></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Workshop Terhubung</h5>
          </div>
          <div class="card-body">
            <?php if (!empty($workshops)): ?>
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead class="table-light">
                    <tr>
                      <th>No</th>
                      <th>Nama Workshop</th>
                      <th>Alamat</th>
                      <th>Telepon</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($workshops as $index => $workshop): ?>
                      <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($workshop['nama']) ?></td>
                        <td><?= htmlspecialchars($workshop['alamat']) ?></td>
                        <td><?= htmlspecialchars($workshop['telepon'] ?? '-') ?></td>
                        <td>
                          <a href="<?= BASE_URL ?>?controller=workshop&action=detail&id=<?= $workshop['id'] ?>"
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
              <p class="text-muted text-center">Belum ada workshop terhubung dengan supplier ini.</p>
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
            <a href="<?= BASE_URL ?>?controller=supplier&action=edit&id=<?= $supplier['id'] ?>"
              class="btn btn-warning w-100 mb-2">
              <i class="fas fa-edit me-2"></i>Edit Supplier
            </a>
            <a href="<?= BASE_URL ?>?controller=supplier&action=delete&id=<?= $supplier['id'] ?>"
              class="btn btn-danger w-100 mb-2"
              onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
              <i class="fas fa-trash me-2"></i>Hapus Supplier
            </a>
            <a href="<?= BASE_URL ?>?controller=supplier&action=index"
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
    var lat = parseFloat('<?= $supplier['latitude'] ?>');
    var lng = parseFloat('<?= $supplier['longitude'] ?>');

    var map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
      .bindPopup('<strong><?= htmlspecialchars($supplier['nama']) ?></strong><br><?= htmlspecialchars($supplier['alamat']) ?>')
      .openPopup();
  });
</script>