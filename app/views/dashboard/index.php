<?php
$pageTitle = isset($pageTitle) ? $pageTitle : "Dashboard";
$activeMenu = isset($activeMenu) ? $activeMenu : "dashboard";
include __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Selamat datang di Dashboard WebGIS Analisis Hubungan Workshop-Supplier UMKM Sepatu Cibaduyut. Sistem ini membantu memvisualisasikan dan menganalisis hubungan spasial untuk optimasi distribusi bahan baku.
      </div>
    </div>
  </div>

  <!-- Statistik Cards -->
  <div class="row mb-4">
    <div class="col-md-3 mb-4">
      <div class="card border-primary shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-0">TOTAL WORKSHOP</h6>
              <h2 class="mb-0 fw-bold"><?= isset($stats['total_workshop']) ? $stats['total_workshop'] : 0 ?></h2>
            </div>
            <div class="bg-primary bg-opacity-25 p-3 rounded-circle">
              <i class="fas fa-industry text-primary fs-4"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="card border-success shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-0">TOTAL SUPPLIER</h6>
              <h2 class="mb-0 fw-bold"><?= isset($stats['total_supplier']) ? $stats['total_supplier'] : 0 ?></h2>
            </div>
            <div class="bg-success bg-opacity-25 p-3 rounded-circle">
              <i class="fas fa-truck-loading text-success fs-4"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="card border-warning shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-0">HUBUNGAN SPASIAL</h6>
              <h2 class="mb-0 fw-bold"><?= isset($stats['total_relations']) ? $stats['total_relations'] : 0 ?></h2>
            </div>
            <div class="bg-warning bg-opacity-25 p-3 rounded-circle">
              <i class="fas fa-project-diagram text-warning fs-4"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="card border-info shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-0">RATA-RATA JARAK</h6>
              <h2 class="mb-0 fw-bold"><?= isset($stats['avg_distance']) ? number_format($stats['avg_distance'], 1) : 0 ?> km</h2>
            </div>
            <div class="bg-info bg-opacity-25 p-3 rounded-circle">
              <i class="fas fa-ruler-combined text-info fs-4"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Peta Interaktif -->
    <div class="col-md-8 mb-4">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Peta Hubungan Workshop-Supplier</h5>
        </div>
        <div class="card-body">
          <div id="map-container" style="height: 450px; width: 100%; border: 1px solid #ddd; border-radius: 4px;">
            <!-- Peta akan dimuat di sini -->
          </div>
        </div>
      </div>
    </div>

    <!-- Data Terbaru -->
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0"><i class="fas fa-industry me-2"></i>Workshop Terbaru</h5>
        </div>
        <div class="card-body">
          <div class="list-group">
            <?php if (isset($latest_workshops) && is_array($latest_workshops) && count($latest_workshops) > 0): ?>
              <?php foreach ($latest_workshops as $workshop): ?>
                <a href="<?= BASE_URL ?>/workshop/detail/<?= $workshop['id'] ?>" class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($workshop['nama']) ?></h6>
                    <small class="text-muted"><?= date('d M Y', strtotime($workshop['created_at'])) ?></small>
                  </div>
                  <small class="text-muted"><?= htmlspecialchars($workshop['alamat']) ?></small>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-3 text-muted">
                <i class="fas fa-info-circle me-2"></i>Belum ada data workshop
              </div>
            <?php endif; ?>
          </div>
          <div class="mt-3 text-end">
            <a href="<?= BASE_URL ?>/workshop" class="btn btn-sm btn-outline-success">
              <i class="fas fa-list me-1"></i>Lihat Semua
            </a>
          </div>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
          <h5 class="mb-0"><i class="fas fa-truck-loading me-2"></i>Supplier Terbaru</h5>
        </div>
        <div class="card-body">
          <div class="list-group">
            <?php if (isset($latest_suppliers) && is_array($latest_suppliers) && count($latest_suppliers) > 0): ?>
              <?php foreach ($latest_suppliers as $supplier): ?>
                <a href="<?= BASE_URL ?>/supplier/detail/<?= $supplier['id'] ?>" class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($supplier['nama']) ?></h6>
                    <small class="text-muted"><?= date('d M Y', strtotime($supplier['created_at'])) ?></small>
                  </div>
                  <small class="text-muted"><?= htmlspecialchars($supplier['jenis_bahan']) ?></small>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-3 text-muted">
                <i class="fas fa-info-circle me-2"></i>Belum ada data supplier
              </div>
            <?php endif; ?>
          </div>
          <div class="mt-3 text-end">
            <a href="<?= BASE_URL ?>/supplier" class="btn btn-sm btn-outline-warning">
              <i class="fas fa-list me-1"></i>Lihat Semua
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
// Script khusus untuk halaman ini
$pageScript = '
<script>
    // Inisialisasi peta
    document.addEventListener("DOMContentLoaded", function() {
        // Koordinat tengah Cibaduyut, Bandung
        const cibaduyutCoords = [-6.9347, 107.5998];
        
        // Inisialisasi peta
        const map = L.map("map-container").setView(cibaduyutCoords, 14);
        
        // Tambahkan tile layer (peta dasar)
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "© OpenStreetMap contributors"
        }).addTo(map);
        
        // Tambahkan marker contoh
        const workshopMarker = L.marker([-6.9340, 107.6005]).addTo(map)
            .bindPopup("<b>Workshop Sepatu Sinar Jaya</b><br>Jl. Cibaduyut No. 45<br><small>Kontak: 0812-3456-7890</small>");
            
        const supplierMarker = L.marker([-6.9355, 107.5985]).addTo(map)
            .bindPopup("<b>Toko Kulit Maju Jaya</b><br>Jl. Sukamenak No. 12<br><small>Bahan: Kulit sapi, sol</small>");
        
        // Tambahkan garis penghubung
        const connectionLine = L.polyline([
            [-6.9340, 107.6005],
            [-6.9355, 107.5985]
        ], {
            color: "#28a745",
            weight: 3,
            opacity: 0.7
        }).addTo(map);
        
        // Tambahkan circle untuk menunjukkan radius pengaruh
        L.circle([-6.9347, 107.5998], {
            color: "#007bff",
            fillColor: "#007bff",
            fillOpacity: 0.1,
            radius: 500
        }).addTo(map).bindPopup("Area Klaster Industri Cibaduyut");
        
        // Tambahkan kontrol skala
        L.control.scale().addTo(map);
        
        // Tambahkan layer control
        const baseMaps = {
            "OpenStreetMap": L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                attribution: "© OpenStreetMap contributors"
            }),
            "Satellite": L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}", {
                attribution: "© Esri"
            })
        };
        
        const overlayMaps = {
            "Area Klaster": L.circle([-6.9347, 107.5998], {
                color: "#007bff",
                fillColor: "#007bff",
                fillOpacity: 0.1,
                radius: 500
            }),
            "Hubungan Workshop-Supplier": connectionLine
        };
        
        L.control.layers(baseMaps, overlayMaps).addTo(map);
    });
</script>
';

include __DIR__ . '/../layouts/footer.php';
?>