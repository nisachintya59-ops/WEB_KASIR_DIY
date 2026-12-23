<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kode_barang' => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_barang' => ['type' => 'VARCHAR', 'constraint' => 150],
            'id_kategori' => ['type' => 'VARCHAR', 'constraint' => 10],
            'harga' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('kode_barang', true);
        $this->forge->addKey('id_kategori');
        $this->forge->addForeignKey('id_kategori', 'kategori', 'id_kategori', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('barang', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('barang', true);
    }
}
