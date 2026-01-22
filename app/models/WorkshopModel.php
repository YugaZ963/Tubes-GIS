<?php

class WorkshopModel
{
  private $table = 'workshop'; // Sesuai nama tabel di SQL Anda
  private $db;

  public function __construct()
  {
    // Panggil class Database yang baru dibuat tadi
    $this->db = new Database();
  }

  // --- METODE DASAR (READ) ---

  public function getAll()
  {
    $this->db->query('SELECT * FROM ' . $this->table);
    return $this->db->resultSet();
  }

  // Mengambil data berdasarkan ID (PENTING untuk Edit & Detail)
  public function getById($id)
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
    $this->db->bind(':id', $id);
    return $this->db->single();
  }

  public function getLatest($limit = 5)
  {
    $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC LIMIT :limit');
    $this->db->bind(':limit', $limit);
    return $this->db->resultSet();
  }

  public function countAll()
  {
    $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table);
    $result = $this->db->single();
    return $result['total'];
  }

  // --- METODE CRUD (CREATE, UPDATE, DELETE) ---

  public function create($data)
  {
    $query = "INSERT INTO " . $this->table . " 
                    (nama, alamat, latitude, longitude, telepon, email, kapasitas_produksi, jumlah_karyawan, tahun_berdiri, status_usaha)
                  VALUES
                    (:nama, :alamat, :latitude, :longitude, :telepon, :email, :kapasitas_produksi, :jumlah_karyawan, :tahun_berdiri, :status_usaha)";

    $this->db->query($query);

    // Binding data untuk mencegah SQL Injection
    $this->db->bind(':nama', $data['nama']);
    $this->db->bind(':alamat', $data['alamat']);
    $this->db->bind(':latitude', $data['latitude']);
    $this->db->bind(':longitude', $data['longitude']);
    $this->db->bind(':telepon', $data['telepon']);
    $this->db->bind(':email', $data['email']);
    $this->db->bind(':kapasitas_produksi', $data['kapasitas_produksi']);
    $this->db->bind(':jumlah_karyawan', $data['jumlah_karyawan']);
    $this->db->bind(':tahun_berdiri', $data['tahun_berdiri']);
    $this->db->bind(':status_usaha', $data['status_usaha']);

    // Eksekusi query
    if ($this->db->execute()) {
      return true;
    } else {
      return false;
    }
  }

  public function update($id, $data)
  {
    $query = "UPDATE " . $this->table . " SET
                    nama = :nama,
                    alamat = :alamat,
                    latitude = :latitude,
                    longitude = :longitude,
                    telepon = :telepon,
                    email = :email,
                    kapasitas_produksi = :kapasitas_produksi,
                    jumlah_karyawan = :jumlah_karyawan,
                    tahun_berdiri = :tahun_berdiri,
                    status_usaha = :status_usaha
                  WHERE id = :id";

    $this->db->query($query);

    $this->db->bind(':id', $id);
    $this->db->bind(':nama', $data['nama']);
    $this->db->bind(':alamat', $data['alamat']);
    $this->db->bind(':latitude', $data['latitude']);
    $this->db->bind(':longitude', $data['longitude']);
    $this->db->bind(':telepon', $data['telepon']);
    $this->db->bind(':email', $data['email']);
    $this->db->bind(':kapasitas_produksi', $data['kapasitas_produksi']);
    $this->db->bind(':jumlah_karyawan', $data['jumlah_karyawan']);
    $this->db->bind(':tahun_berdiri', $data['tahun_berdiri']);
    $this->db->bind(':status_usaha', $data['status_usaha']);

    if ($this->db->execute()) {
      return true;
    } else {
      return false;
    }
  }

  public function delete($id)
  {
    $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id');
    $this->db->bind(':id', $id);

    if ($this->db->execute()) {
      return true;
    } else {
      return false;
    }
  }
}
