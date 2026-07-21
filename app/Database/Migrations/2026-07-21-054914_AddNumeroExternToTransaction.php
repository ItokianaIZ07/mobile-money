<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNumeroExterneToTransaction extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaction', [
            'numero_externe' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'id_destinataire',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', 'numero_externe');
    }
}