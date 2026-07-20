<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTypeMouvementTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('typeMouvement');
    }

    public function down()
    {
        $this->forge->dropTable('typeMouvement');
    }
}
