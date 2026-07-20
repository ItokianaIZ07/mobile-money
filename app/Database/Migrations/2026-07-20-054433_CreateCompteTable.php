<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompteTable extends Migration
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
            'numero' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'solde' => [
                'type'       => 'DOUBLE',
                'default'    => 0.0,
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('compte');
    }

    public function down()
    {
        $this->forge->dropTable('compte');
    }
}
