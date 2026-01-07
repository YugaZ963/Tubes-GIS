<?php
class AnalisisModel
{
  public function countRelations()
  {
    // Placeholder - akan diisi dengan query database sebenarnya
    return 25; // Contoh data dummy
  }

  public function getAverageDistance()
  {
    // Placeholder - akan diisi dengan query database sebenarnya
    return 3.2; // Contoh data dummy dalam km
  }

  public function getWorkshopSupplierRelations()
  {
    // Data dummy untuk hubungan workshop-supplier
    return [
      [
        'id' => 1,
        'workshop_id' => 1,
        'supplier_id' => 1,
        'workshop_nama' => 'Workshop Sepatu Sinar Jaya',
        'supplier_nama' => 'Toko Kulit Maju Jaya',
        'workshop_lat' => '-6.9340',
        'workshop_lng' => '107.6005',
        'supplier_lat' => '-6.9355',
        'supplier_lng' => '107.5985'
      ],
      [
        'id' => 2,
        'workshop_id' => 1,
        'supplier_id' => 2,
        'workshop_nama' => 'Workshop Sepatu Sinar Jaya',
        'supplier_nama' => 'Supplier Bahan Sepatu ABC',
        'workshop_lat' => '-6.9340',
        'workshop_lng' => '107.6005',
        'supplier_lat' => '-6.9370',
        'supplier_lng' => '107.5970'
      ],
      [
        'id' => 3,
        'workshop_id' => 2,
        'supplier_id' => 1,
        'workshop_nama' => 'Toko Sepatu Berkah',
        'supplier_nama' => 'Toko Kulit Maju Jaya',
        'workshop_lat' => '-6.9330',
        'workshop_lng' => '107.6010',
        'supplier_lat' => '-6.9355',
        'supplier_lng' => '107.5985'
      ],
      [
        'id' => 4,
        'workshop_id' => 3,
        'supplier_id' => 3,
        'workshop_nama' => 'CV. Sepatu Karya Mandiri',
        'supplier_nama' => 'CV. Material Sepatu Unggul',
        'workshop_lat' => '-6.9360',
        'workshop_lng' => '107.6020',
        'supplier_lat' => '-6.9380',
        'supplier_lng' => '107.5960'
      ],
      [
        'id' => 5,
        'workshop_id' => 4,
        'supplier_id' => 4,
        'workshop_nama' => 'Workshop Sepatu Maju Jaya',
        'supplier_nama' => 'Toko Bahan Sepatu Murah',
        'workshop_lat' => '-6.9320',
        'workshop_lng' => '107.6030',
        'supplier_lat' => '-6.9345',
        'supplier_lng' => '107.5950'
      ]
    ];
  }
}
