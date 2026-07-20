<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed numeroPrefix
        $prefixData = [
            [
                'prefix' => '031',
                'is_own' => 1,
                'nom_operateur' => null,
                'commission_pct' => null,
            ],
            [
                'prefix' => '032',
                'is_own' => 0,
                'nom_operateur' => 'Orange Money',
                'commission_pct' => 2.50,
            ],
            [
                'prefix' => '033',
                'is_own' => 0,
                'nom_operateur' => 'Airtel Money',
                'commission_pct' => 2.00,
            ],
            [
                'prefix' => '034',
                'is_own' => 0,
                'nom_operateur' => 'MVola',
                'commission_pct' => 1.75,
            ],
        ];

        $this->db->table('numeroPrefix')->insertBatch($prefixData);

        // 2. Seed typeMouvement
        $typeData = [
            ['id' => 1, 'type' => 'depot'],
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


        // 4. Seed compte (Soldes cohérents avec l'historique)
        $compteData = [
            ['id' => 1, 'numero' => '0310000001', 'solde' => 24600.0],
            ['id' => 2, 'numero' => '0310000002', 'solde' => 15000.0],
        ];
        $this->db->table('compte')->insertBatch($compteData);

        // 5. Seed historique (4 transactions avec des dates distinctes)
        $historiqueData = [
            [
                'montant' => 50000,
                'idTypeMouvement' => 1, // dépot
                'idSource' => null,
                'idDestinataire' => 1,
                'type' => 'CREDIT',
                'date' => '2026-07-20 08:00:00' // Premier mouvement : Dépôt le matin
            ],
            [
                'montant' => 10000,
                'idTypeMouvement' => 2, // retrait (frais : 200)
                'idSource' => 1,
                'idDestinataire' => null,
                'type' => 'DEBIT',
                'date' => '2026-07-20 10:15:00' // Deuxième mouvement : Retrait un peu plus tard
            ],
            [
                'montant' => 15000,
                'idTypeMouvement' => 3, // transfert sortant (frais : 200)
                'idSource' => 1,
                'idDestinataire' => 2,
                'type' => 'DEBIT',
                'date' => '2026-07-20 14:30:00' // Troisième mouvement : Transfert (Débit Émetteur)
            ],
            [
                'montant' => 15000,
                'idTypeMouvement' => 3, // transfert entrant
                'idSource' => 1,
                'idDestinataire' => 2,
                'type' => 'CREDIT',
                'date' => '2026-07-20 14:30:00' // Même instant : Transfert (Crédit Récepteur)
            ],
        ];
        $this->db->table('historique')->insertBatch($historiqueData);

        $operateurs = [
            [
                'id' => 1,
                'nom' => 'MoneyLink',
                'commission_pct' => 0,
                'actif' => 1
            ],
            [
                'id' => 2,
                'nom' => 'Orange Money',
                'commission_pct' => 2.5,
                'actif' => 1
            ],
            [
                'id' => 3,
                'nom' => 'Airtel Money',
                'commission_pct' => 2,
                'actif' => 1
            ],
            [
                'id' => 4,
                'nom' => 'MVola',
                'commission_pct' => 1.75,
                'actif' => 1
            ]
        ];

        $this->db->table('operateur')->insertBatch($operateurs);
    }
}