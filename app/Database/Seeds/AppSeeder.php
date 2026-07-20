<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed numeroPrefix
        $prefixData = [
            ['prefix' => '031']
        ];
        $this->db->table('numeroPrefix')->insertBatch($prefixData);

        // 2. Seed typeMouvement
        $typeData = [
            ['id' => 1, 'type' => 'dépot'],
            ['id' => 2, 'type' => 'retrait'],
            ['id' => 3, 'type' => 'transfert'],
        ];
        $this->db->table('typeMouvement')->insertBatch($typeData);

        // 3. Seed bareme (Données extraites de l'image)
        $baremeData = [
            ['id_type_mouvement' => 3, 'montant_min' => 100, 'montant_max' => 1000, 'frais' => 50],
            ['id_type_mouvement' => 3, 'montant_min' => 1001, 'montant_max' => 5000, 'frais' => 50],
            ['id_type_mouvement' => 3, 'montant_min' => 5001, 'montant_max' => 10000, 'frais' => 100],
            ['id_type_mouvement' => 3, 'montant_min' => 10001, 'montant_max' => 25000, 'frais' => 200],
            ['id_type_mouvement' => 3, 'montant_min' => 25001, 'montant_max' => 50000, 'frais' => 400],
            ['id_type_mouvement' => 3, 'montant_min' => 50001, 'montant_max' => 100000, 'frais' => 800],
            ['id_type_mouvement' => 3, 'montant_min' => 100001, 'montant_max' => 250000, 'frais' => 1500],
            ['id_type_mouvement' => 3, 'montant_min' => 250001, 'montant_max' => 500000, 'frais' => 1500],
            ['id_type_mouvement' => 3, 'montant_min' => 500001, 'montant_max' => 1000000, 'frais' => 2500],
            ['id_type_mouvement' => 3, 'montant_min' => 1000001, 'montant_max' => 2000000, 'frais' => 3000],
            ['id_type_mouvement' => 2, 'montant_min' => 100, 'montant_max' => 1000, 'frais' => 50],
            ['id_type_mouvement' => 2, 'montant_min' => 1001, 'montant_max' => 5000, 'frais' => 50],
            ['id_type_mouvement' => 2, 'montant_min' => 5001, 'montant_max' => 10000, 'frais' => 100],
            ['id_type_mouvement' => 2, 'montant_min' => 10001, 'montant_max' => 25000, 'frais' => 200],
            ['id_type_mouvement' => 2, 'montant_min' => 25001, 'montant_max' => 50000, 'frais' => 400],
            ['id_type_mouvement' => 2, 'montant_min' => 50001, 'montant_max' => 100000, 'frais' => 800],
            ['id_type_mouvement' => 2, 'montant_min' => 100001, 'montant_max' => 250000, 'frais' => 1500],
            ['id_type_mouvement' => 2, 'montant_min' => 250001, 'montant_max' => 500000, 'frais' => 1500],
            ['id_type_mouvement' => 2, 'montant_min' => 500001, 'montant_max' => 1000000, 'frais' => 2500],
            ['id_type_mouvement' => 2, 'montant_min' => 1000001, 'montant_max' => 2000000, 'frais' => 3000],
        ];
        $this->db->table('bareme')->insertBatch($baremeData);

        // 4. Seed compte avec SOLDE LOGIQUE calculé par les mouvements suivants
        $compteData = [
            ['id' => 1, 'numero' => '0310000001', 'solde' => 24600.0],
            ['id' => 2, 'numero' => '0310000002', 'solde' => 15000.0],
        ];
        $this->db->table('compte')->insertBatch($compteData);

        // 5. Seed historique (4 transactions d'exemple liées à l'état des soldes)
        $historiqueData = [
            [
                'montant' => 50000,
                'idTypeMouvement' => 1, // dépôt
                'idSource' => null,
                'idDestinataire' => 1,
                'type' => 'CREDIT',
                'date' => date('Y-m-d H:i:s')
            ],
            [
                'montant' => 10000,
                'idTypeMouvement' => 2, // retrait
                'idSource' => 1,
                'idDestinataire' => null,
                'type' => 'DEBIT',
                'date' => date('Y-m-d H:i:s')
            ],
            [
                'montant' => 15000,
                'idTypeMouvement' => 3, // transfert sortant
                'idSource' => 1,
                'idDestinataire' => 2,
                'type' => 'DEBIT',
                'date' => date('Y-m-d H:i:s')
            ],
            [
                'montant' => 15000,
                'idTypeMouvement' => 3, // transfert entrant
                'idSource' => 1,
                'idDestinataire' => 2,
                'type' => 'CREDIT',
                'date' => date('Y-m-d H:i:s')
            ],
        ];
        $this->db->table('historique')->insertBatch($historiqueData);
    }
}