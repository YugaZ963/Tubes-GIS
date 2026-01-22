<?php
class AnalisisModel
{
  private $db;
  private $view = 'view_workshop_supplier_detail';

  public function __construct()
  {
    $this->db = new Database();
  }

  // Total jalur rantai pasok
  public function countRelations()
  {
    $this->db->query("SELECT COUNT(*) AS total FROM {$this->view}");
    $result = $this->db->single();
    return (int) $result['total'];
  }

  // Rata-rata jarak tempuh (km) — SESUAI SKEMA FINAL
  public function getAverageDistance()
  {
    $this->db->query("
            SELECT 
                ROUND(AVG(jarak_km), 2) AS avg_distance
            FROM {$this->view}
            WHERE jarak_km IS NOT NULL
        ");

    $result = $this->db->single();
    return $result['avg_distance'] ?? 0;
  }

  // Data relasi lengkap untuk peta
  public function getWorkshopSupplierRelations()
  {
    $this->db->query("SELECT * FROM {$this->view}");
    return $this->db->resultSet();
  }
}
