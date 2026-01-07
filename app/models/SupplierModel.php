<?php
class SupplierModel
{
  public function countAll()
  {
    // Placeholder - akan diisi dengan query database sebenarnya
    return 8; // Contoh data dummy
  }

  public function getLatest($limit = 5)
  {
    // Data dummy untuk testing
    return [
      ['id' => 1, 'nama' => 'Toko Kulit Maju Jaya', 'jenis_bahan' => 'Kulit sapi, sol', 'created_at' => '2025-01-16'],
      ['id' => 2, 'nama' => 'Supplier Bahan Sepatu ABC', 'jenis_bahan' => 'Kulit sintetis, lem', 'created_at' => '2025-01-15'],
      ['id' => 3, 'nama' => 'CV. Material Sepatu Unggul', 'jenis_bahan' => 'Sol karet, tali sepatu', 'created_at' => '2025-01-13'],
      ['id' => 4, 'nama' => 'Toko Bahan Sepatu Murah', 'jenis_bahan' => 'Kulit domba, busa', 'created_at' => '2025-01-11'],
      ['id' => 5, 'nama' => 'Distributor Bahan Sepatu Nasional', 'jenis_bahan' => 'Aksesoris, paku sepatu', 'created_at' => '2025-01-09']
    ];
  }

  public function getAll()
  {
    // Mengembalikan semua data supplier
    return $this->getLatest(15); // Menggunakan data dummy yang sama
  }
}
