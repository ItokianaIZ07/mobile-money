<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMouvementCompteTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INTEGER',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'id_transaction' => [
                'type'       => 'INTEGER',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'id_compte' => [
                'type'       => 'INTEGER',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'montant' => [
                'type' => 'REAL',
            ],

            'date_mouvement' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('id_transaction');
        $this->forge->addKey('id_compte');

        $this->forge->addForeignKey(
            'id_transaction',
            'transaction',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_compte',
            'compte',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('mouvement_compte');
    }

    public function down()
    {
        $this->forge->dropTable('mouvement_compte');
    }
}