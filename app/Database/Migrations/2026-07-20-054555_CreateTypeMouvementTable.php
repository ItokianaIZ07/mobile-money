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
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('type_mouvement');
    }

    public function down()
    {
        $this->forge->dropTable('type_mouvement');
    }
}
