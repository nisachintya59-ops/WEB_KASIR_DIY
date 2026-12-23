<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';
    protected $returnType = 'array';
    protected $allowedFields = ['id_transaksi', 'kode_barang', 'qty', 'harga_satuan', 'subtotal'];
    protected $useTimestamps = true;
}
