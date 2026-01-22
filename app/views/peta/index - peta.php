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
        // Koordinat pusat Cibaduyut
        const centerCoords = [-6.9347, 107.5998];
        
        // Inisialisasi peta
        const map = L.map("map-container", {
            zoomControl: false,
            attributionControl: false
        }).setView(centerCoords, 14);
        
        // Tambahkan kontrol zoom kustom
        L.control.zoom({
            position: "topright"
        }).addTo(map);
        
        // Tambahkan kontrol skala
        L.control.scale({
            imperial: false,
            position: "bottomleft"
        }).addTo(map);
        
        // Tambahkan tile layer
        const osmLayer = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "© OpenStreetMap contributors"
        }).addTo(map);
        
        const satelliteLayer = L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}", {
            attribution: "© Esri"
        });
        
        // Tambahkan marker workshop
        const workshopLayer = L.layerGroup().addTo(map);
        const workshopData = ' . json_encode($workshops) . ';
        
        workshopData.forEach(workshop => {
            const marker = L.marker([parseFloat(workshop.latitude), parseFloat(workshop.longitude)], {
                icon: L.divIcon({
                    className: "custom-marker workshop-marker",
                    html: `<div style="background-color: #dc3545; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                })
            }).addTo(workshopLayer);
            
            marker.bindPopup(`
                <div class="popup-content">
                    <h5 class="text-danger"><i class="fas fa-industry me-2"></i>${workshop.nama}</h5>
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>${workshop.alamat}</p>
                    <p class="mb-1"><i class="fas fa-phone me-2"></i>${workshop.telepon}</p>
                    <p class="mb-1"><i class="fas fa-users me-2"></i>${workshop.jumlah_karyawan} karyawan</p>
                    <p class="mb-1"><i class="fas fa-cogs me-2"></i>Kapasitas: ${workshop.produksi_harian} pasang/hari</p>
                    <div class="mt-3 text-end">
                        <button class="btn btn-sm btn-outline-primary btn-popup-detail" data-id="${workshop.id}">
                            <i class="fas fa-eye me-1"></i>Detail
                        </button>
                    </div>
                </div>
            `);
        });
        
        // Tambahkan marker supplier
        const supplierLayer = L.layerGroup().addTo(map);
        const supplierData = ' . json_encode($suppliers) . ';
        
        supplierData.forEach(supplier => {
            const marker = L.marker([parseFloat(supplier.latitude), parseFloat(supplier.longitude)], {
                icon: L.divIcon({
                    className: "custom-marker supplier-marker",
                    html: `<div style="background-color: #28a745; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                })
            }).addTo(supplierLayer);
            
            marker.bindPopup(`
                <div class="popup-content">
                    <h5 class="text-success"><i class="fas fa-truck-loading me-2"></i>${supplier.nama}</h5>
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>${supplier.alamat}</p>
                    <p class="mb-1"><i class="fas fa-box me-2"></i>Jenis Bahan: ${supplier.jenis_bahan}</p>
                    <p class="mb-1"><i class="fas fa-tag me-2"></i>Harga: Rp ${parseInt(supplier.harga_per_unit).toLocaleString()}</p>
                    <p class="mb-1"><i class="fas fa-truck me-2"></i>Minimal Order: ${supplier.minimal_order} unit</p>
                    <div class="mt-3 text-end">
                        <button class="btn btn-sm btn-outline-success btn-popup-detail" data-id="${supplier.id}">
                            <i class="fas fa-eye me-1"></i>Detail
                        </button>
                    </div>
                </div>
            `);
        });
        
        // Tambahkan garis hubungan
        const relationLayer = L.layerGroup().addTo(map);
        const relationData = ' . json_encode($relations) . ';
        
        relationData.forEach(relation => {
            const line = L.polyline([
                [parseFloat(relation.workshop_lat), parseFloat(relation.workshop_lng)],
                [parseFloat(relation.supplier_lat), parseFloat(relation.supplier_lng)]
            ], {
                color: "#007bff",
                weight: 3,
                opacity: 0.7,
                dashArray: "5, 5"
            }).addTo(relationLayer);
            
            // Hitung jarak
            const distance = map.distance(
                [parseFloat(relation.workshop_lat), parseFloat(relation.workshop_lng)],
                [parseFloat(relation.supplier_lat), parseFloat(relation.supplier_lng)]
            ) / 1000; // Konversi ke km
            
            line.bindPopup(`
                <div class="popup-relation">
                    <h5><i class="fas fa-project-diagram me-2"></i>Hubungan Spasial</h5>
                    <p class="mb-1"><strong>Workshop:</strong> ${relation.workshop_nama}</p>
                    <p class="mb-1"><strong>Supplier:</strong> ${relation.supplier_nama}</p>
                    <p class="mb-1"><strong>Jarak:</strong> ${distance.toFixed(1)} km</p>
                    <p class="mb-1"><strong>Waktu Tempuh:</strong> ${Math.round(distance * 2.5)} menit</p>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar ${distance > 5 ? "bg-danger" : "bg-success"}" role="progressbar" style="width: ${Math.min(distance * 10, 100)}%">
                        </div>
                    </div>
                </div>
            `);
        });
        
        // Tambahkan heat map untuk kepadatan
        const heatData = workshopData.map(w => [parseFloat(w.latitude), parseFloat(w.longitude), 0.8])
            .concat(supplierData.map(s => [parseFloat(s.latitude), parseFloat(s.longitude), 0.5]));
        
        const heatLayer = L.heatLayer(heatData, {
            radius: 25,
            blur: 15,
            maxZoom: 1
        });
        
        // Kontrol layer
        const baseMaps = {
            "OpenStreetMap": osmLayer,
            "Satellite": satelliteLayer
        };
        
        const overlayMaps = {
            "<i class=\'fas fa-industry\'></i> Workshop (<?= count($workshops) ?>)": workshopLayer,
            "<i class=\'fas fa-truck-loading\'></i> Supplier (<?= count($suppliers) ?>)": supplierLayer,
            "<i class=\'fas fa-route\'></i> Hubungan Spasial (<?= count($relations) ?>)": relationLayer,
            "<i class=\'fas fa-fire\'></i> Peta Kepadatan": heatLayer
        };
        
        // Tambahkan kontrol layer
        L.control.layers(baseMaps, overlayMaps, {
            collapsed: false,
            position: "topright"
        }).addTo(map);
        
        // Event listener untuk fit bounds
        document.getElementById("btnFitBounds").addEventListener("click", function() {
            const bounds = L.latLngBounds([]);
            workshopData.forEach(w => bounds.extend([parseFloat(w.latitude), parseFloat(w.longitude)]));
            supplierData.forEach(s => bounds.extend([parseFloat(s.latitude), parseFloat(s.longitude)]));
            map.fitBounds(bounds.pad(0.1));
        });
        
        // Event listener untuk filter jarak
        document.getElementById("distanceFilter").addEventListener("input", function() {
            document.getElementById("distanceValue").textContent = this.value + " km";
        });
        
        // Event listener untuk apply filter
        document.getElementById("applyFilter").addEventListener("click", function() {
            const workshopFilter = document.getElementById("workshopFilter").value;
            const supplierFilter = document.getElementById("supplierFilter").value;
            const distanceFilter = parseFloat(document.getElementById("distanceFilter").value);
            const showDensity = document.getElementById("showDensity").checked;
            
            // Implementasi filter akan ditambahkan di sini
            alert("Filter diterapkan:\nWorkshop: " + (workshopFilter || "Semua") + 
                  "\nSupplier: " + (supplierFilter || "Semua") + 
                  "\nJarak Max: " + distanceFilter + " km" +
                  "\nTampilkan Kepadatan: " + (showDensity ? "Ya" : "Tidak"));
            
            // Tutup modal
            const modal = bootstrap.Modal.getInstance(document.getElementById("filterModal"));
            modal.hide();
        });
        
        // Atur tampilan awal
        map.fitBounds(L.latLngBounds(workshopData.map(w => [parseFloat(w.latitude), parseFloat(w.longitude)]))
            .extend(supplierData.map(s => [parseFloat(s.latitude), parseFloat(s.longitude)]))
            .pad(0.1));
    });
</script>
<style>
    .custom-marker {
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .custom-marker:hover {
        transform: scale(1.2);
    }
    
    .popup-content {
        min-width: 250px;
        max-width: 300px;
    }
    
    .popup-content h5 {
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .popup-relation {
        min-width: 250px;
    }
    
    .leaflet-popup-content {
        margin: 0;
        padding: 0;
    }
    
    .leaflet-popup-content-wrapper {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
</style>
';
include __DIR__ . '/../layouts/footer.php';
?>