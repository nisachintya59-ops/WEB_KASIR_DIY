<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTokoTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_toko' => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_toko' => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat_toko' => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_toko', true);
        $this->forge->createTable('toko', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('toko', true);
    }
}
