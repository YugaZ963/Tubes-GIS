<?php
require_once __DIR__ . '/../models/WorkshopModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/AnalisisModel.php';

class AnalisisController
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

  public function jarak()
  {
    $pageTitle = 'Analisis Jarak';
    $activeMenu = 'analisis';

    $workshops = $this->workshopModel->getAll();
    $suppliers = $this->supplierModel->getAll();
    $hasil = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $w_id = $_POST['workshop_id'];
      $s_id = $_POST['supplier_id'];
      // Hitung jarak
      $hasil = $this->analisisModel->hitungJarak($w_id, $s_id);
    }

    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/analisis/jarak.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  public function rute()
  {
    $pageTitle = 'Rute Optimal';
    $activeMenu = 'analisis';

    $workshops = $this->workshopModel->getAll();
    $suppliers = $this->supplierModel->getAll();

    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/analisis/rute.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  public function kluster()
  {
    $pageTitle = 'Kluster Industri';
    $activeMenu = 'analisis';

    $workshops = $this->workshopModel->getAll();
    $suppliers = $this->supplierModel->getAll();

    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/analisis/kluster.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }
}
