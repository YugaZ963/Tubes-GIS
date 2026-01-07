<?php
require_once __DIR__ . '/../models/WorkshopModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/AnalisisModel.php';

class PetaController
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
    // Mengambil semua data workshop dan supplier untuk peta
    $workshops = $this->workshopModel->getAll();
    $suppliers = $this->supplierModel->getAll();
    $relations = $this->analisisModel->getWorkshopSupplierRelations();

    // Mengatur data untuk view
    $data = [
      'pageTitle' => 'Peta Interaktif',
      'activeMenu' => 'peta',
      'workshops' => $workshops,
      'suppliers' => $suppliers,
      'relations' => $relations
    ];

    // Load view
    include __DIR__ . '/../views/peta/index.php';
  }
}
