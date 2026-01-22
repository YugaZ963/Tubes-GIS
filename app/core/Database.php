<?php

class Database
{
  private $host = DB_HOST;
  private $user = DB_USER;
  private $pass = DB_PASS;
  private $db_name = DB_NAME;

  private $dbh; // Database Handler
  private $stmt; // Statement

  public function __construct()
  {
    // Data Source Name (DSN) - Identitas Server
    $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name;

    // Opsi Optimasi
    $options = [
      PDO::ATTR_PERSISTENT => true, // Menjaga koneksi tetap hidup (cepat)
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Tampilkan error jika query salah
    ];

    try {
      $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
    } catch (PDOException $e) {
      // Stop aplikasi jika gagal konek
      die("Koneksi Database Gagal: " . $e->getMessage());
    }
  }

  // 1. Menyiapkan Query
  public function query($query)
  {
    $this->stmt = $this->dbh->prepare($query);
  }

  // 2. Binding Data (Mencegah SQL Injection/Peretasan)
  public function bind($param, $value, $type = null)
  {
    if (is_null($type)) {
      switch (true) {
        case is_int($value):
          $type = PDO::PARAM_INT;
          break;
        case is_bool($value):
          $type = PDO::PARAM_BOOL;
          break;
        case is_null($value):
          $type = PDO::PARAM_NULL;
          break;
        default:
          $type = PDO::PARAM_STR;
      }
    }

    $this->stmt->bindValue($param, $value, $type);
  }

  // 3. Eksekusi Query
  public function execute()
  {
    return $this->stmt->execute();
  }

  // 4. Ambil Banyak Data (SELECT *)
  public function resultSet()
  {
    $this->execute();
    return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // 5. Ambil Satu Data (SELECT ... LIMIT 1)
  public function single()
  {
    $this->execute();
    return $this->stmt->fetch(PDO::FETCH_ASSOC);
  }

  // 6. Hitung Jumlah Baris
  public function rowCount()
  {
    return $this->stmt->rowCount();
  }
}
