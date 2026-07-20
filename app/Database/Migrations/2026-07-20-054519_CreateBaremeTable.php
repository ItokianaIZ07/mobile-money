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
            'id_type_mouvement' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'montant_min' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unique'     => false,
            ],
            'montant_max' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unique'     => false,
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
