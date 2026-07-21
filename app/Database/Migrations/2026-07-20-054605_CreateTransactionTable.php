<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionTable extends Migration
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

            'id_type_mouvement' => [
                'type'       => 'INTEGER',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'id_expediteur' => [
                'type'       => 'INTEGER',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],

            'id_destinataire' => [
                'type'       => 'INTEGER',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],

            'montant' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],

            'commission_operateur' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],

            'frais' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],

            'est_externe' => [
                'type'    => 'BOOLEAN',
                'default' => false,
            ],

            'date_transaction' => [
                'type' => 'DATETIME',
            ],

        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('id_type_mouvement');
        $this->forge->addKey('id_expediteur');
        $this->forge->addKey('id_destinataire');

        $this->forge->addForeignKey(
            'id_type_mouvement',
            'type_mouvement',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_expediteur',
            'compte',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_destinataire',
            'compte',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('transaction');
    }

    public function down()
    {
        $this->forge->dropTable('transaction');
    }
}