<?php
$pageTitle = "Peta Interaktif";
$activeMenu = "peta";
include __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Peta Interaktif Hubungan Workshop-Supplier</h5>
            <div>
              <button class="btn btn-light btn-sm me-2" id="btnFitBounds">
                <i class="fas fa-expand-alt me-1"></i>Sesuaikan Tampilan
              </button>
              <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter me-1"></i>Filter Data
              </button>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-9 mb-4 mb-md-0">
              <div id="map-container" style="height: 600px; width: 100%; border: 1px solid #ddd; border-radius: 4px;">
                <!-- Peta akan dimuat di sini -->
              </div>
            </div>
            <div class="col-md-3">
              <div class="card mb-4">
                <div class="card-header bg-info text-white">
                  <h6 class="mb-0"><i class="fas fa-layer-group me-2"></i>Legenda Peta</h6>
                </div>
                <div class="card-body">
                  <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                      <div style="width: 20px; height: 20px; background-color: #dc3545; border-radius: 50%; margin-right: 10px;"></div>
                      <span>Workshop Produksi</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                      <div style="width: 20px; height: 20px; background-color: #28a745; border-radius: 50%; margin-right: 10px;"></div>
                      <span>Supplier Bahan Baku</span>
                    </div>
                    <div class="d-flex align-items-center">
                      <div style="width: 20px; height: 3px; background-color: #007bff; margin-right: 10px;"></div>
                      <span>Hubungan Spasial</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card mb-4">
                <div class="card-header bg-warning text-white">
                  <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                </div>
                <div class="card-body">
                  <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-circle text-danger me-2"></i>Total Workshop: <?= count($workshops) ?></li>
                    <li class="mb-2"><i class="fas fa-circle text-success me-2"></i>Total Supplier: <?= count($suppliers) ?></li>
                    <li class="mb-2"><i class="fas fa-route text-primary me-2"></i>Total Hubungan: <?= count($relations) ?></li>
                    <li><i class="fas fa-ruler-combined text-info me-2"></i>Rata-rata Jarak: <?= number_format($this->analisisModel->getAverageDistance(), 1) ?> km</li>
                  </ul>
                </div>
              </div>

              <div class="card">
                <div class="card-header bg-success text-white">
                  <h6 class="mb-0"><i class="fas fa-download me-2"></i>Ekspor Data</h6>
                </div>
                <div class="card-body">
                  <div class="d-grid gap-2">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-file-pdf me-1"></i>Ekspor PDF
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-success">
                      <i class="fas fa-file-excel me-1"></i>Ekspor Excel
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-info">
                      <i class="fas fa-download me-1"></i>Unduh GeoJSON
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Filter -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-filter me-2"></i>Filter Data Peta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="filterForm">
          <div class="mb-3">
            <label class="form-label"><i class="fas fa-industry me-2"></i>Filter Workshop</label>
            <select class="form-select" name="workshop_filter" id="workshopFilter">
              <option value="">Semua Workshop</option>
              <?php foreach ($workshops as $workshop): ?>
                <option value="<?= $workshop['id'] ?>"> <?= htmlspecialchars($workshop['nama']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label"><i class="fas fa-truck-loading me-2"></i>Filter Supplier</label>
            <select class="form-select" name="supplier_filter" id="supplierFilter">
              <option value="">Semua Supplier</option>
              <?php foreach ($suppliers as $supplier): ?>
                <option value="<?= $supplier['id'] ?>"> <?= htmlspecialchars($supplier['nama']) ?> (<?= htmlspecialchars($supplier['jenis_bahan']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label"><i class="fas fa-ruler-combined me-2"></i>Jarak Maksimum (km)</label>
            <input type="range" class="form-range" min="0" max="10" step="0.5" id="distanceFilter" value="5">
            <div class="d-flex justify-content-between">
              <span>0 km</span>
              <span id="distanceValue">5 km</span>
              <span>10 km</span>
            </div>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="showDensity" checked>
            <label class="form-check-label" for="showDensity">
              Tampilkan Peta Kepadatan
            </label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="applyFilter">
          <i class="fas fa-check me-1"></i>Terapkan Filter
        </button>
      </div>
    </div>
  </div>
</div>

<?php
$pageScript = '
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Inisialisasi Peta
        // Koordinat tengah digeser sedikit agar mencakup area yang lebih luas
        const mapCenter = [-6.9450, 107.6000]; 
        const map = L.map("map-full-container").setView(mapCenter, 14);
        
        // Tile Layer (Rupa Bumi OpenStreetMap)
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "© OpenStreetMap contributors",
            maxZoom: 19
        }).addTo(map);

        // ---------------------------------------------------------
        // DEFINISI IKON KUSTOM (L.divIcon dengan Font Awesome)
        // ---------------------------------------------------------
        
        // Gaya CSS agar ikon terlihat jelas di atas peta
        const iconStyle = "text-shadow: 2px 2px 4px rgba(0,0,0,0.4); filter: drop-shadow(0px 0px 2px rgba(255,255,255,0.8));";

        // A. IKON WORKSHOP (Biru - fa-industry)
        const workshopIcon = L.divIcon({
            className: "custom-marker-ws", // Class kosong agar tidak ada kotak default Leaflet
            html: `<i class="fas fa-industry fa-3x text-primary" style="${iconStyle}"></i>`,
            iconSize: [40, 40],    // Ukuran area ikon
            iconAnchor: [20, 35],  // Titik tumpu ikon (agar ujung bawah pas di koordinat)
            popupAnchor: [0, -35]  // Posisi popup relatif terhadap ikon
        });

        // B. IKON SUPPLIER (Hijau - fa-truck-loading)
        const supplierIcon = L.divIcon({
            className: "custom-marker-sup", 
            html: `<i class="fas fa-truck-loading fa-2x text-success" style="${iconStyle}"></i>`,
            iconSize: [40, 40],
            iconAnchor: [20, 30],
            popupAnchor: [0, -30]
        });


        // ---------------------------------------------------------
        // LOGIKA VISUALISASI DATA
        // ---------------------------------------------------------
        
        // Ambil data JSON dari Controller
        const relations = ' . (isset($map_relations) ? json_encode($map_relations) : '[]') . ';
        console.log("Memuat " + relations.length + " data untuk peta full...");

        if(relations.length > 0) {
            // Grup untuk menampung semua layer agar peta bisa auto-zoom ke semua titik
            const markersGroup = L.featureGroup();

            relations.forEach(function(item) {
                // Cek validasi koordinat
                if(item.workshop_lat && item.supplier_lat) {

                    // 1. MARKER WORKSHOP (Gunakan workshopIcon)
                    const wsMarker = L.marker([item.workshop_lat, item.workshop_lng], {icon: workshopIcon}) // <-- PERHATIKAN BAGIAN INI
                        .bindPopup(`
                            <div class="text-center">
                                <i class="fas fa-industry text-primary fs-4 mb-2"></i><br>
                                <h6 class="fw-bold mb-1">${item.workshop_nama}</h6>
                                <span class="badge bg-primary mb-2">Workshop</span><br>
                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>${item.workshop_alamat}</small>
                            </div>
                        `);
                    markersGroup.addLayer(wsMarker); // Tambah ke grup

                    // 2. MARKER SUPPLIER (Gunakan supplierIcon)
                    const supMarker = L.marker([item.supplier_lat, item.supplier_lng], {icon: supplierIcon}) // <-- PERHATIKAN BAGIAN INI
                        .bindPopup(`
                            <div class="text-center">
                                <i class="fas fa-truck-loading text-success fs-4 mb-2"></i><br>
                                <h6 class="fw-bold mb-1">${item.supplier_nama}</h6>
                                <span class="badge bg-success mb-2">Supplier</span><br>
                                <small class="text-muted">Bahan: ${item.supplier_jenis_bahan}</small>
                            </div>
                        `);
                    markersGroup.addLayer(supMarker); // Tambah ke grup

                    // 3. GARIS HUBUNG (Polyline)
                    const line = L.polyline([
                        [item.supplier_lat, item.supplier_lng], // Dari Supplier
                        [item.workshop_lat, item.workshop_lng]  // Ke Workshop
                    ], {
                        color: "#0d6efd", // Biru Bootstrap
                        weight: 3,
                        opacity: 0.6,
                        dashArray: "10, 10" // Garis putus-putus
                    }).bindPopup(`
                        <b>Detail Distribusi</b><br>
                        Dari: ${item.supplier_nama}<br>
                        Ke: ${item.workshop_nama}<br>
                        Volume Rata-rata: <b>${item.volume_rata_rata} unit</b>
                    `);
                    markersGroup.addLayer(line); // Tambah ke grup
                }
            });

            // Tambahkan semua marker & garis ke peta
            markersGroup.addTo(map);
            
            // Fitur Tambahan: Auto-zoom agar semua titik terlihat
            if(markersGroup.getLayers().length > 0) {
               map.fitBounds(markersGroup.getBounds(), {padding: [50, 50]});
            }

        } else {
            console.log("Data peta kosong.");
        }
    });
</script>';

// Include Footer
include __DIR__ . '/../layouts/footer.php';
?>