<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKasirTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_kasir' => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_kasir' => ['type' => 'VARCHAR', 'constraint' => 100],
            'id_pengguna' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_kasir', true);
        $this->forge->addUniqueKey('id_pengguna');
        $this->forge->addForeignKey('id_pengguna', 'pengguna', 'id_pengguna', 'CASCADE', 'SET NULL');
        $this->forge->createTable('kasir', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('kasir', true);
    }
}
