<?php

/**
 * WorkshopController.php
 * Controller untuk mengelola data Workshop Sepatu
 * * Fitur:
 * - List semua workshop
 * - Create workshop baru
 * - Update workshop
 * - Delete workshop
 * - View detail workshop
 */

// Pastikan path model benar
require_once __DIR__ . '/../models/WorkshopModel.php';

class WorkshopController
{
  private $workshopModel;

  public function __construct()
  {
    $this->workshopModel = new WorkshopModel();
  }

  /**
   * Halaman utama list workshop
   */
  public function index()
  {
    $activeMenu = 'workshop';
    $pageTitle = 'Data Workshop Sepatu';

    // Ambil data workshop dari database
    $workshops = $this->workshopModel->getAll();

    // Load view
    // PERBAIKAN: Menggunakan __DIR__ untuk path absolut yang lebih aman
    // PERBAIKAN: Mengubah 'layout' menjadi 'layouts' (jamak)
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/workshop/index.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Halaman form tambah workshop
   */
  public function create()
  {
    $activeMenu = 'workshop';
    $pageTitle = 'Tambah Workshop Baru';

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/workshop/create.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Proses simpan workshop baru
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
        'kapasitas_produksi' => $_POST['kapasitas_produksi'] ?? 0,
        'jumlah_karyawan' => $_POST['jumlah_karyawan'] ?? 0,
        'tahun_berdiri' => $_POST['tahun_berdiri'] ?? date('Y'),
        'status_usaha' => $_POST['status'] ?? 'Aktif' // Sesuaikan nama kolom database
      ];

      $result = $this->workshopModel->create($data);

      if ($result) {
        // Redirect sukses (bisa tambahkan session flash message jika ada)
        header('Location: ' . BASE_URL . '/?controller=workshop&action=index');
        exit;
      } else {
        // Redirect gagal
        header('Location: ' . BASE_URL . '/?controller=workshop&action=create');
        exit;
      }
    }
  }

  /**
   * Halaman form edit workshop
   */
  public function edit()
  {
    $activeMenu = 'workshop';
    $pageTitle = 'Edit Workshop';

    $id = $_GET['id'] ?? 0;
    $workshop = $this->workshopModel->getById($id);

    if (!$workshop) {
      header('Location: ' . BASE_URL . '/?controller=workshop&action=index');
      exit;
    }

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/workshop/edit.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }

  /**
   * Proses update workshop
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
        'kapasitas_produksi' => $_POST['kapasitas_produksi'] ?? 0,
        'jumlah_karyawan' => $_POST['jumlah_karyawan'] ?? 0,
        'tahun_berdiri' => $_POST['tahun_berdiri'] ?? date('Y'),
        'status_usaha' => $_POST['status'] ?? 'Aktif'
      ];

      $this->workshopModel->update($id, $data);

      header('Location: ' . BASE_URL . '/?controller=workshop&action=index');
      exit;
    }
  }

  /**
   * Proses hapus workshop
   */
  public function delete()
  {
    $id = $_GET['id'] ?? 0;

    $this->workshopModel->delete($id);

    header('Location: ' . BASE_URL . '/?controller=workshop&action=index');
    exit;
  }

  /**
   * Halaman detail workshop
   */
  public function detail()
  {
    $activeMenu = 'workshop';
    $pageTitle = 'Detail Workshop';

    $id = $_GET['id'] ?? 0;
    $workshop = $this->workshopModel->getById($id);

    if (!$workshop) {
      header('Location: ' . BASE_URL . '/?controller=workshop&action=index');
      exit;
    }

    // Ambil supplier yang terhubung dengan workshop ini (jika method ada di model)
    // $suppliers = $this->workshopModel->getSuppliersByWorkshop($id);

    // Load view
    include __DIR__ . '/../views/layouts/header.php';
    include __DIR__ . '/../views/layouts/sidebar.php';
    include __DIR__ . '/../views/workshop/detail.php';
    include __DIR__ . '/../views/layouts/footer.php';
  }
}
