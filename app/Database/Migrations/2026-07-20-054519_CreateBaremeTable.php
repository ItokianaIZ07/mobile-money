<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBaremeTable extends Migration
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
            'montant_min' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unique'     => true,
            ],
            'montant_max' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unique'     => true,
            ],
            'frais' => [
                'type' => 'DOUBLE',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bareme');
    }

    public function down()
    {
        $this->forge->dropTable('bareme');
    }
}
