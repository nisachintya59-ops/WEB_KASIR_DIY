<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_transaksi' => ['type' => 'VARCHAR', 'constraint' => 30],
            'tanggal' => ['type' => 'DATETIME'],
            'id_toko' => ['type' => 'VARCHAR', 'constraint' => 20],
            'id_kasir' => ['type' => 'VARCHAR', 'constraint' => 30],
            'total_item' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'total_belanja' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'pembayaran' => ['type' => 'VARCHAR', 'constraint' => 30],
            'cash' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'kembalian' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_transaksi', true);
        $this->forge->addKey('tanggal');
        $this->forge->addKey('id_toko');
        $this->forge->addKey('id_kasir');
        $this->forge->addForeignKey('id_toko', 'toko', 'id_toko', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_kasir', 'kasir', 'id_kasir', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('transaksi', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('transaksi', true);
    }
}
