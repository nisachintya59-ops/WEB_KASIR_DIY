<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailTransaksiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_detail' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'id_transaksi' => ['type' => 'VARCHAR', 'constraint' => 30],
            'kode_barang' => ['type' => 'VARCHAR', 'constraint' => 30],
            'qty' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'harga_satuan' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'subtotal' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_detail', true);
        $this->forge->addKey('id_transaksi');
        $this->forge->addKey('kode_barang');
        $this->forge->addUniqueKey(['id_transaksi', 'kode_barang']);
        $this->forge->addForeignKey('id_transaksi', 'transaksi', 'id_transaksi', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kode_barang', 'barang', 'kode_barang', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('detail_transaksi', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('detail_transaksi', true);
    }
}
