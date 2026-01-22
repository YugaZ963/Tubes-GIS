<div class="content-wrapper">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0"><i class="fas fa-truck-loading me-2"></i><?= $pageTitle ?></h3>
        <p class="text-muted mb-0">Kelola data supplier bahan baku sepatu</p>
      </div>
      <a href="<?= BASE_URL ?>?controller=supplier&action=create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Supplier
      </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Daftar Supplier</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="supplierTable" class="table table-hover table-striped">
            <thead class="table-light">
              <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Supplier</th>
                <th width="25%">Alamat</th>
                <th width="15%">Jenis Bahan</th>
                <th width="10%">Telepon</th>
                <th width="10%">Status</th>
                <th width="15%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($suppliers)): ?>
                <?php foreach ($suppliers as $index => $supplier): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><strong><?= htmlspecialchars($supplier['nama']) ?></strong></td>
                    <td><?= htmlspecialchars($supplier['alamat']) ?></td>
                    <td>
                      <span class="badge bg-info"><?= htmlspecialchars($supplier['jenis_bahan']) ?></span>
                    </td>
                    <td><?= htmlspecialchars($supplier['telepon']) ?></td>
                    <td>
                      <?php if ($supplier['status'] == 'Aktif'): ?>
                        <span class="badge bg-success">Aktif</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Tidak Aktif</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group btn-group-sm" role="group">
                        <a href="<?= BASE_URL ?>?controller=supplier&action=detail&id=<?= $supplier['id'] ?>" 
                           class="btn btn-info" title="Detail">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= BASE_URL ?>?controller=supplier&action=edit&id=<?= $supplier['id'] ?>" 
                           class="btn btn-warning" title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= BASE_URL ?>?controller=supplier&action=delete&id=<?= $supplier['id'] ?>" 
                           class="btn btn-danger" title="Hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    Belum ada data supplier
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-md-4">
        <div class="card bg-primary text-white">
          <div class="card-body">
            <h6 class="card-title">Total Supplier</h6>
            <h2 class="mb-0"><?= count($suppliers) ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-success text-white">
          <div class="card-body">
            <h6 class="card-title">Supplier Aktif</h6>
            <h2 class="mb-0">
              <?= count(array_filter($suppliers, function($s) { return $s['status'] == 'Aktif'; })) ?>
            </h2>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-info text-white">
          <div class="card-body">
            <h6 class="card-title">Jenis Bahan</h6>
            <h2 class="mb-0">
              <?= count(array_unique(array_column($suppliers, 'jenis_bahan'))) ?>
            </h2>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#supplierTable').DataTable({
    "language": {"url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"},
    "pageLength": 10,
    "order": [[1, "asc"]]
  });
});
</script>
