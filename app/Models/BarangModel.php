<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['kode_barang', 'nama_barang', 'id_kategori', 'harga'];
    protected $useTimestamps = true;
}
