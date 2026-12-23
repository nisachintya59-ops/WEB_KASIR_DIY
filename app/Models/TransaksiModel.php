<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['tanggal', 'id_toko', 'id_kasir', 'total_item', 'total_belanja', 'pembayaran', 'cash', 'kembalian'];
    protected $useTimestamps = true;
}
