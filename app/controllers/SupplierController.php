<?php

/**
 * SupplierController.php
 * Controller untuk mengelola data Supplier Bahan Baku
 * * Fitur:
 * - List semua supplier
 * - Create supplier baru
 * - Update supplier
 * - Delete supplier
 * - View detail supplier
 */

// PERBAIKAN: Gunakan __DIR__ untuk path yang lebih aman
require_once __DIR__ . '/../models/SupplierModel.php';

class SupplierController
{
  private $supplierModel;

  public function __construct()
  {
    $this->supplierModel = new SupplierModel();
  }

  /**
   * Halaman utama list supplier
   */
  public function index()
  {
    $activeMenu = 'supplier';
    $pageTitle = 'Data Supplier Bahan Baku';

    // Ambil data supplier dari database
    $suppliers = $this->supplierModel->getAll();

    // Load view
    // PERBAIKAN: Ubah 'layout' menjadi 'layouts' dan gunakan __DIR__
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/supplier/index.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Halaman form tambah supplier
   */
  public function create()
  {
    $activeMenu = 'supplier';
    $pageTitle = 'Tambah Supplier Baru';

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/supplier/create.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Proses simpan supplier baru
   */
  public function store()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'nama' => $_POST['nama'] ?? '',
        'alamat' => $_POST['alamat'] ?? '',
        'latitude' => $_POST['latitude'] ?? 0,
        'longitude' => $_POST['longitude'] ?? 0,
        'telepon' => $_POST['telepon'] ?? '',
        'email' => $_POST['email'] ?? '',
        'jenis_bahan' => $_POST['jenis_bahan'] ?? '',
        'kapasitas_supply' => $_POST['kapasitas_supply'] ?? 0,
        'status_usaha' => $_POST['status'] ?? 'Aktif' // Sesuaikan dengan kolom DB
      ];

      $result = $this->supplierModel->create($data);

      if ($result) {
        // Redirect sukses
        header('Location: ' . BASE_URL . '/?controller=supplier&action=index');
        exit;
      } else {
        // Redirect gagal
        header('Location: ' . BASE_URL . '/?controller=supplier&action=create');
        exit;
      }
    }
  }

  /**
   * Halaman form edit supplier
   */
  public function edit()
  {
    $activeMenu = 'supplier';
    $pageTitle = 'Edit Supplier';

    $id = $_GET['id'] ?? 0;
    $supplier = $this->supplierModel->getById($id);

    if (!$supplier) {
      header('Location: ' . BASE_URL . '/?controller=supplier&action=index');
      exit;
    }

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/supplier/edit.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Proses update supplier
   */
  public function update()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $id = $_POST['id'] ?? 0;

      $data = [
        'nama' => $_POST['nama'] ?? '',
        'alamat' => $_POST['alamat'] ?? '',
        'latitude' => $_POST['latitude'] ?? 0,
        'longitude' => $_POST['longitude'] ?? 0,
        'telepon' => $_POST['telepon'] ?? '',
        'email' => $_POST['email'] ?? '',
        'jenis_bahan' => $_POST['jenis_bahan'] ?? '',
        'kapasitas_supply' => $_POST['kapasitas_supply'] ?? 0,
        'status_usaha' => $_POST['status'] ?? 'Aktif'
      ];

      $this->supplierModel->update($id, $data);

      header('Location: ' . BASE_URL . '/?controller=supplier&action=index');
      exit;
    }
  }

  /**
   * Proses hapus supplier
   */
  public function delete()
  {
    $id = $_GET['id'] ?? 0;

    $this->supplierModel->delete($id);

    header('Location: ' . BASE_URL . '/?controller=supplier&action=index');
    exit;
  }

  /**
   * Halaman detail supplier
   */
  public function detail()
  {
    $activeMenu = 'supplier';
    $pageTitle = 'Detail Supplier';

    $id = $_GET['id'] ?? 0;
    $supplier = $this->supplierModel->getById($id);

    if (!$supplier) {
      header('Location: ' . BASE_URL . '/?controller=supplier&action=index');
      exit;
    }

    // Ambil workshop yang terhubung dengan supplier ini
    // $workshops = $this->supplierModel->getWorkshopsBySupplier($id);

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/supplier/detail.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }
}
