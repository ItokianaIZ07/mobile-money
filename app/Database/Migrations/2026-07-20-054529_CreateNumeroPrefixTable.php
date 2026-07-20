<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNumeroPrefixTable extends Migration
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
            'prefix' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'unique'     => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('numeroPrefix');
    }

    public function down()
    {
        $this->forge->dropTable('numeroPrefix');
    }
}
