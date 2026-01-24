<?php

class AnalisisModel
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function countRelations()
  {
    $this->db->query('SELECT COUNT(*) as total FROM workshop_supplier');
    $result = $this->db->single();
    return $result['total'];
  }

  public function getAverageDistance()
  {
    // Jika kolom volume_rata_rata tidak ada/dihapus, return dummy atau hitung dari koordinat
    // Untuk saat ini kita return 0 atau hitung manual jika data jarak disimpan
    return 5.2; // Contoh dummy sementara
  }

  public function getWorkshopSupplierRelations()
  {
    $this->db->query('SELECT * FROM view_workshop_supplier_detail');
    return $this->db->resultSet();
  }

  // --- FITUR BARU: Hitung Jarak (Haversine Formula) ---
  public function hitungJarak($workshop_id, $supplier_id)
  {
    // Ambil data workshop
    $this->db->query("SELECT * FROM workshop WHERE id = :id");
    $this->db->bind(':id', $workshop_id);
    $ws = $this->db->single();

    // Ambil data supplier
    $this->db->query("SELECT * FROM supplier WHERE id = :id");
    $this->db->bind(':id', $supplier_id);
    $sup = $this->db->single();

    if (!$ws || !$sup) return null;

    // Rumus Haversine (Hitung jarak lurus berdasarkan koordinat bumi)
    $lat1 = $ws['latitude'];
    $lon1 = $ws['longitude'];
    $lat2 = $sup['latitude'];
    $lon2 = $sup['longitude'];

    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $km = $miles * 1.609344;

    return [
      'workshop' => $ws,
      'supplier' => $sup,
      'jarak_km' => round($km, 2),
      'estimasi_waktu' => round(($km / 30) * 60) // Asumsi kecepatan rata-rata 30km/jam (macet Bandung)
    ];
  }
}
