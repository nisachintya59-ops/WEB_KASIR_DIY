<?php

namespace App\Models;

use CodeIgniter\Model;

class KasirModel extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['nama_kasir', 'id_pengguna'];
    protected $useTimestamps = true;
}
