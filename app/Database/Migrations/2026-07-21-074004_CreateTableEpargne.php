<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableEpargne extends Migration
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
            'id_compte' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'epargne_pct' => [
                'type'       => 'DOUBLE',
                'default'    => 0.0,
                'null'       => false,
            ],
            'epargne_solde' => [
                'type'       => 'DOUBLE',
                'default'    => 0.0,
                'null'       => false,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_compte', 'compte', 'id', 'SET NULL', 'SET NULL');
        
        $this->forge->createTable('epargne');
    }

    public function down()
    {
        $this->forge->dropTable('epargne');
    }
}
