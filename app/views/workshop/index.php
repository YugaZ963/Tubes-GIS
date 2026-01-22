<div class="content-wrapper">
  <div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0"><i class="fas fa-industry me-2"></i><?= $pageTitle ?></h3>
        <p class="text-muted mb-0">Kelola data workshop sepatu di Jawa Barat</p>
      </div>
      <a href="<?= BASE_URL ?>?controller=workshop&action=create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Workshop
      </a>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Data Table Card -->
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Daftar Workshop</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="workshopTable" class="table table-hover table-striped">
            <thead class="table-light">
              <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Workshop</th>
                <th width="25%">Alamat</th>
                <th width="10%">Telepon</th>
                <th width="10%">Koordinat</th>
                <th width="10%">Status</th>
                <th width="10%">Rating</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($workshops)): ?>
                <?php foreach ($workshops as $index => $workshop): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                      <strong><?= htmlspecialchars($workshop['nama']) ?></strong>
                      <?php if (!empty($workshop['total_reviews'])): ?>
                        <br><small class="text-muted"><?= $workshop['total_reviews'] ?> reviews</small>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($workshop['alamat']) ?></td>
                    <td><?= htmlspecialchars($workshop['telepon']) ?></td>
                    <td>
                      <small>
                        Lat: <?= number_format($workshop['latitude'], 4) ?><br>
                        Lng: <?= number_format($workshop['longitude'], 4) ?>
                      </small>
                    </td>
                    <td>
                      <?php if ($workshop['status'] == 'Aktif'): ?>
                        <span class="badge bg-success">Aktif</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Tidak Aktif</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (!empty($workshop['rating'])): ?>
                        <span class="text-warning">
                          <i class="fas fa-star"></i> <?= number_format($workshop['rating'], 1) ?>
                        </span>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <a href="<?= BASE_URL ?>?controller=workshop&action=detail&id=<?= $workshop['id'] ?>" 
                           class="btn btn-info" title="Detail">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= BASE_URL ?>?controller=workshop&action=edit&id=<?= $workshop['id'] ?>" 
                           class="btn btn-warning" title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= BASE_URL ?>?controller=workshop&action=delete&id=<?= $workshop['id'] ?>" 
                           class="btn btn-danger" title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus workshop ini?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    Belum ada data workshop
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card bg-primary text-white">
          <div class="card-body">
            <h6 class="card-title">Total Workshop</h6>
            <h2 class="mb-0"><?= count($workshops) ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-success text-white">
          <div class="card-body">
            <h6 class="card-title">Workshop Aktif</h6>
            <h2 class="mb-0">
              <?= count(array_filter($workshops, function($w) { return $w['status'] == 'Aktif'; })) ?>
            </h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-warning text-white">
          <div class="card-body">
            <h6 class="card-title">Avg Rating</h6>
            <h2 class="mb-0">
              <?php 
                $ratings = array_filter(array_column($workshops, 'rating'));
                echo !empty($ratings) ? number_format(array_sum($ratings) / count($ratings), 1) : '0.0';
              ?>
            </h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-info text-white">
          <div class="card-body">
            <h6 class="card-title">Total Reviews</h6>
            <h2 class="mb-0">
              <?= array_sum(array_column($workshops, 'total_reviews')) ?>
            </h2>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- DataTables Script -->
<script>
$(document).ready(function() {
  $('#workshopTable').DataTable({
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
    },
    "pageLength": 10,
    "order": [[1, "asc"]]
  });
});
</script>
