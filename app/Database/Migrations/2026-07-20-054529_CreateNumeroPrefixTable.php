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
                'constraint' => 10,
                'unique'     => true,
            ],
            'is_own' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
            ],
            'nom_operateur' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'commission_pct' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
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