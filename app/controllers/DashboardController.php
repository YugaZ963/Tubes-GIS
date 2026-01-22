<?php
// Menggunakan __DIR__ agar path file pasti benar
require_once __DIR__ . '/../models/WorkshopModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/AnalisisModel.php';

class DashboardController
{
  private $workshopModel;
  private $supplierModel;
  private $analisisModel;

  public function __construct()
  {
    $this->workshopModel = new WorkshopModel();
    $this->supplierModel = new SupplierModel();
    $this->analisisModel = new AnalisisModel();
  }

  public function index()
  {
    // 1. Mengambil data statistik untuk dashboard
    $stats = [
      'total_workshop' => $this->workshopModel->countAll(),
      'total_supplier' => $this->supplierModel->countAll(),
      'total_relations' => $this->analisisModel->countRelations(),
      // Menggunakan getAverageVolume() sesuai yang ada di AnalisisModel
      'avg_distance' => $this->analisisModel->getAverageDistance()
    ];

    // 2. Mengambil data tabel terbaru
    $latestWorkshops = $this->workshopModel->getLatest(5);
    $latestSuppliers = $this->supplierModel->getLatest(5);

    // 3. [BARU] Mengambil Data Relasi untuk Peta
    // Ini akan mengambil array lengkap berisi koordinat Workshop & Supplier
    $mapRelations = $this->analisisModel->getWorkshopSupplierRelations();

    // 4. Mengatur data untuk view
    $data = [
      'pageTitle' => 'Dashboard',
      'activeMenu' => 'dashboard',
      'stats' => $stats,
      'latest_workshops' => $latestWorkshops,
      'latest_suppliers' => $latestSuppliers,
      'map_relations' => $mapRelations // <-- Data ini dikirim ke View
    ];

    // 5. Load view
    extract($data); // Ekstrak array menjadi variabel ($map_relations, dll)

    if (file_exists(__DIR__ . '/../views/dashboard/index.php')) {
      include __DIR__ . '/../views/dashboard/index.php';
    } else {
      echo "Error: File view/dashboard/index.php belum dibuat!";
    }
  }
}
