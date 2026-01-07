<?php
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
    // Mengambil data statistik untuk dashboard
    $stats = [
      'total_workshop' => $this->workshopModel->countAll(),
      'total_supplier' => $this->supplierModel->countAll(),
      'total_relations' => $this->analisisModel->countRelations(),
      'avg_distance' => $this->analisisModel->getAverageDistance()
    ];

    // Mengambil data terbaru
    $latestWorkshops = $this->workshopModel->getLatest(5);
    $latestSuppliers = $this->supplierModel->getLatest(5);

    // Mengatur data untuk view
    $data = [
      'pageTitle' => 'Dashboard',
      'activeMenu' => 'dashboard',
      'stats' => $stats,
      'latest_workshops' => $latestWorkshops,
      'latest_suppliers' => $latestSuppliers
    ];

    // Load view
    extract($data); // Ekstrak array menjadi variabel individual
    include __DIR__ . '/../views/dashboard/index.php';
  }
}
