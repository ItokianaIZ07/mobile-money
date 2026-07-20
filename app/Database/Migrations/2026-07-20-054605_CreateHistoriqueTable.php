<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHistoriqueTable extends Migration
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
            'montant' => [
                'type' => 'DOUBLE',
                'null' => false,
            ],
            'idTypeMouvement' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'idSource' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'idDestinataire' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'null'       => false,
            ],
            'date' => [
                'type'       => 'DATETIME',
                'null'       => false,
            ]
        ]);
        
        $this->forge->addKey('id', true);
        
        $this->forge->addForeignKey('idTypeMouvement', 'typeMouvement', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('idSource', 'compte', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('idDestinataire', 'compte', 'id', 'SET NULL', 'SET NULL');
        
        $this->forge->createTable('historique');

        // Contrainte CHECK pour DEBIT / CREDIT
        $this->db->query("ALTER TABLE historique ADD CONSTRAINT chk_historique_type CHECK (type IN ('DEBIT', 'CREDIT'))");
    }

    public function down()
    {
        $this->forge->dropTable('historique');
    }
}
