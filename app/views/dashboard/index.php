<?php
// 1. SETUP HALAMAN & HEADER
$pageTitle = isset($pageTitle) ? $pageTitle : "Dashboard";
$activeMenu = isset($activeMenu) ? $activeMenu : "dashboard";
include __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid fade-in">
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="alert alert-primary d-flex align-items-center" role="alert">
        <i class="fas fa-info-circle me-2 fs-4"></i>
        <div>
          Selamat datang di <strong>WebGIS UMKM Sepatu Cibaduyut</strong>. Sistem ini memvisualisasikan hubungan spasial antara Workshop dan Supplier.
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
      <div class="card text-white bg-primary h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="mb-0 opacity-75">Total Workshop</p>
              <h2 class="fw-bold mb-0"><?= isset($stats['total_workshop']) ? $stats['total_workshop'] : 0 ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="fas fa-industry"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card text-white bg-success h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="mb-0 opacity-75">Total Supplier</p>
              <h2 class="fw-bold mb-0"><?= isset($stats['total_supplier']) ? $stats['total_supplier'] : 0 ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="fas fa-truck-loading"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card text-white bg-warning h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="mb-0 opacity-75">Jalur Rantai Pasok</p>
              <h2 class="fw-bold mb-0"><?= isset($stats['total_relations']) ? $stats['total_relations'] : 0 ?></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="fas fa-project-diagram"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="card text-white bg-info h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="mb-0 opacity-75">Rata-rata Volume</p>
              <h2 class="fw-bold mb-0"><?= isset($stats['avg_distance']) ? number_format($stats['avg_distance'], 0, ',', '.') : 0 ?> <small class="fs-6">Unit</small></h2>
            </div>
            <div class="fs-1 opacity-50"><i class="fas fa-chart-line"></i></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Peta Persebaran & Relasi</h5>
          <a href="<?= BASE_URL ?>/peta" class="btn btn-sm btn-outline-primary">Buka Peta Full</a>
        </div>
        <div class="card-body p-0">
          <div id="map-container" style="height: 500px; width: 100%;"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-shoe-prints me-2"></i>Workshop Terbaru</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Nama Workshop</th>
                  <th>Alamat</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (isset($latest_workshops) && count($latest_workshops) > 0): ?>
                  <?php foreach ($latest_workshops as $ws): ?>
                    <tr>
                      <td>
                        <div class="fw-bold"><?= $ws['nama'] ?></div>
                      </td>
                      <td><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= substr($ws['alamat'], 0, 30) ?>...</small></td>
                      <td>
                        <?php
                        $status = $ws['status_usaha'] ?? 'N/A';
                        $badgeColor = ($status == 'Aktif') ? 'success' : 'secondary';
                        ?>
                        <span class="badge bg-<?= $badgeColor ?>"><?= $status ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="text-center text-muted py-3">Belum ada data workshop</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-white py-3">
          <h5 class="mb-0 fw-bold text-success"><i class="fas fa-boxes me-2"></i>Supplier Terbaru</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Nama Supplier</th>
                  <th>Jenis Bahan</th>
                </tr>
              </thead>
              <tbody>
                <?php if (isset($latest_suppliers) && count($latest_suppliers) > 0): ?>
                  <?php foreach ($latest_suppliers as $sup): ?>
                    <tr>
                      <td>
                        <div class="fw-bold"><?= $sup['nama'] ?></div>
                      </td>
                      <td><?= $sup['jenis_bahan'] ?? '-' ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="2" class="text-center text-muted py-3">Belum ada data supplier</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
// 5. JAVASCRIPT PETA DASHBOARD (DENGAN CUSTOM ICONS)
$pageScript = '
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cibaduyutCoords = [-6.9450, 107.6000];
        const map = L.map("map-container").setView(cibaduyutCoords, 14);
        
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "© OpenStreetMap contributors"
        }).addTo(map);
        
        // --- DEFINISI IKON KUSTOM (Font Awesome) ---
        const iconStyle = "text-shadow: 2px 2px 4px rgba(0,0,0,0.4); filter: drop-shadow(0px 0px 2px rgba(255,255,255,0.8));";

        const workshopIcon = L.divIcon({
            className: "custom-marker-ws",
            html: `<i class="fas fa-industry fa-3x text-primary" style="${iconStyle}"></i>`,
            iconSize: [40, 40],
            iconAnchor: [20, 35],
            popupAnchor: [0, -35]
        });

        const supplierIcon = L.divIcon({
            className: "custom-marker-sup",
            html: `<i class="fas fa-truck-loading fa-2x text-success" style="${iconStyle}"></i>`,
            iconSize: [40, 40],
            iconAnchor: [20, 30],
            popupAnchor: [0, -30]
        });

        // --- LOAD DATA ---
        const relations = ' . (isset($map_relations) ? json_encode($map_relations) : '[]') . ';

        if(relations.length > 0) {
            relations.forEach(function(item) {
                if(item.workshop_lat && item.supplier_lat) {
                    
                    // A. Marker Workshop
                    L.marker([item.workshop_lat, item.workshop_lng], {icon: workshopIcon}).addTo(map)
                        .bindPopup(`
                            <div class="text-center">
                                <i class="fas fa-industry text-primary mb-1"></i><br>
                                <b>${item.workshop_nama}</b><br>
                                <span class="badge bg-primary">Workshop</span><br>
                                <small>${item.workshop_alamat}</small>
                            </div>
                        `);

                    // B. Marker Supplier
                    L.marker([item.supplier_lat, item.supplier_lng], {icon: supplierIcon}).addTo(map)
                        .bindPopup(`
                            <div class="text-center">
                                <i class="fas fa-boxes text-success mb-1"></i><br>
                                <b>${item.supplier_nama}</b><br>
                                <span class="badge bg-success">Supplier</span>
                            </div>
                        `);

                    // C. Garis Relasi
                    L.polyline([[item.supplier_lat, item.supplier_lng], [item.workshop_lat, item.workshop_lng]], {
                        color: "#0d6efd", weight: 2, opacity: 0.6, dashArray: "10, 10"
                    }).addTo(map)
                    .bindPopup(`Jalur: ${item.supplier_nama} ➝ ${item.workshop_nama}`);
                }
            });
        }
    });
</script>';

include __DIR__ . '/../layouts/footer.php';
?>