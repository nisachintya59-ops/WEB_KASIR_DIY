<?php

namespace App\Models;

use CodeIgniter\Model;

class TokoModel extends Model
{
    protected $table = 'toko';
    protected $primaryKey = 'id_toko';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['nama_toko', 'alamat_toko'];
    protected $useTimestamps = true;
}
