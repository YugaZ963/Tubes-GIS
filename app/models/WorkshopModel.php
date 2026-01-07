<?php
class WorkshopModel
{
  public function countAll()
  {
    // Placeholder - akan diisi dengan query database sebenarnya
    return 15; // Contoh data dummy
  }

  public function getLatest($limit = 5)
  {
    // Data dummy untuk testing
    return [
      ['id' => 1, 'nama' => 'Workshop Sepatu Sinar Jaya', 'alamat' => 'Jl. Cibaduyut No. 45', 'created_at' => '2025-01-15'],
      ['id' => 2, 'nama' => 'Toko Sepatu Berkah', 'alamat' => 'Jl. Sukamenak No. 23', 'created_at' => '2025-01-14'],
      ['id' => 3, 'nama' => 'CV. Sepatu Karya Mandiri', 'alamat' => 'Jl. Langensari No. 17', 'created_at' => '2025-01-12'],
      ['id' => 4, 'nama' => 'Workshop Sepatu Maju Jaya', 'alamat' => 'Jl. Cibaduyut Raya No. 31', 'created_at' => '2025-01-10'],
      ['id' => 5, 'nama' => 'Industri Sepatu Handal', 'alamat' => 'Jl. Pasirkoja No. 8', 'created_at' => '2025-01-08']
    ];
  }

  public function getAll()
  {
    // Mengembalikan semua data workshop
    return $this->getLatest(20); // Menggunakan data dummy yang sama
  }
}
