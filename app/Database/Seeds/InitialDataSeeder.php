<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // Demo login accounts. Change these passwords after the login module is enabled.
        $admin = $db->table('pengguna')->where('username', 'admin')->get()->getRowArray();
        if ($admin === null) {
            $db->table('pengguna')->insert([
                'username'       => 'admin',
                'password_hash'  => password_hash('AdminDIY2026!', PASSWORD_DEFAULT),
                'nama_pengguna'  => 'Administrator MR.DIY',
                'role'           => 'admin',
                'status'         => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        $cashierUser = $db->table('pengguna')->where('username', 'indah')->get()->getRowArray();
        if ($cashierUser === null) {
            $db->table('pengguna')->insert([
                'username'       => 'indah',
                'password_hash'  => password_hash('KasirDIY2026!', PASSWORD_DEFAULT),
                'nama_pengguna'  => 'indah nurhayati',
                'role'           => 'kasir',
                'status'         => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $cashierUserId = (int) $db->insertID();
        } else {
            $cashierUserId = (int) $cashierUser['id_pengguna'];
        }

        if ($db->table('toko')->where('id_toko', 'TOKO001')->countAllResults() === 0) {
            $db->table('toko')->insert([
                'id_toko'    => 'TOKO001',
                'nama_toko'  => 'MR.DIY',
                'alamat_toko'=> 'Jalan Kelapa Dua, Entrop, Jayapura',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($db->table('kasir')->where('id_kasir', 'XROP-INDAH')->countAllResults() === 0) {
            $db->table('kasir')->insert([
                'id_kasir'    => 'XROP-INDAH',
                'nama_kasir'  => 'indah nurhayati',
                'id_pengguna' => $cashierUserId,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        $categories = [
            ['id_kategori' => 'K001', 'nama_kategori' => 'aksesoris'],
            ['id_kategori' => 'K002', 'nama_kategori' => 'alat rumah tangga'],
            ['id_kategori' => 'K003', 'nama_kategori' => 'perabotan'],
        ];
        foreach ($categories as $category) {
            if ($db->table('kategori')->where('id_kategori', $category['id_kategori'])->countAllResults() === 0) {
                $db->table('kategori')->insert($category + ['created_at' => $now, 'updated_at' => $now]);
            }
        }

        $products = [
            ['kode_barang' => '9058120', 'nama_barang' => 'jay clip ( transparent)', 'id_kategori' => 'K001', 'harga' => 12000],
            ['kode_barang' => '9058297', 'nama_barang' => 'hair band BLK', 'id_kategori' => 'K001', 'harga' => 9000],
            ['kode_barang' => '9058001', 'nama_barang' => 'dispenser sabun', 'id_kategori' => 'K002', 'harga' => 25000],
            ['kode_barang' => '9058770', 'nama_barang' => 'gantungan baju', 'id_kategori' => 'K003', 'harga' => 10000],
            ['kode_barang' => '9058210', 'nama_barang' => 'kotak penyimpanan plastIk', 'id_kategori' => 'K003', 'harga' => 30000],
        ];
        foreach ($products as $product) {
            if ($db->table('barang')->where('kode_barang', $product['kode_barang'])->countAllResults() === 0) {
                $db->table('barang')->insert($product + ['created_at' => $now, 'updated_at' => $now]);
            }
        }

        // A transaction row is intentionally not seeded yet. The worksheet total
        // (Rp131.000) differs from the example receipt image (Rp21.000).
    }
}
