<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {

        // 1 - OPERATEUR
        $operateurs = [
            [
                'id' => 1,
                'nom' => 'MonMoney',
                'is_own' => true,
                'commission' => 5.00
            ],
            [
                'id' => 2,
                'nom' => 'Orange Money',
                'is_own' => false,
                'commission' => 4.00
            ],
            [
                'id' => 3,
                'nom' => 'Airtel Money',
                'is_own' => false,
                'commission' => 3.50
            ]
        ];

        $this->db->table('operateur')->insertBatch($operateurs);



        // 2 - PREFIX
        $prefix = [
            [
                'id' => 1,
                'prefix' => '031',
                'id_operateur' => 1
            ],
            [
                'id' => 2,
                'prefix' => '032',
                'id_operateur' => 2
            ],
            [
                'id' => 3,
                'prefix' => '033',
                'id_operateur' => 3
            ]
        ];

        $this->db->table('prefix')->insertBatch($prefix);



        // 3 - TYPE MOUVEMENT
        $types = [
            [
                'id' => 1,
                'nom' => 'DEPOT'
            ],
            [
                'id' => 2,
                'nom' => 'RETRAIT'
            ],
            [
                'id' => 3,
                'nom' => 'TRANSFERT'
            ]
        ];

        $this->db->table('type_mouvement')->insertBatch($types);



        // 4 - BAREME
        $baremes = [

            [
                'id_type_mouvement'=>2,
                'montant_min'=>100,
                'montant_max'=>10000,
                'frais'=>100
            ],

            [
                'id_type_mouvement'=>2,
                'montant_min'=>10001,
                'montant_max'=>100000,
                'frais'=>500
            ],

            [
                'id_type_mouvement'=>3,
                'montant_min'=>100,
                'montant_max'=>10000,
                'frais'=>50
            ],

            [
                'id_type_mouvement'=>3,
                'montant_min'=>10001,
                'montant_max'=>100000,
                'frais'=>200
            ]
        ];

        $this->db->table('bareme')->insertBatch($baremes);



        // 5 - COMPTE
        $comptes = [

            [
                'id'=>1,
                'numero'=>'0310000001',
                'solde'=>50000,
                'id_operateur'=>1
            ],

            [
                'id'=>2,
                'numero'=>'0310000002',
                'solde'=>25000,
                'id_operateur'=>1
            ],

            [
                'id'=>3,
                'numero'=>'0320000001',
                'solde'=>100000,
                'id_operateur'=>2
            ],

            [
                'id'=>4,
                'numero'=>'0330000001',
                'solde'=>75000,
                'id_operateur'=>3
            ]
        ];

        $this->db->table('compte')->insertBatch($comptes);



        // 6 - TRANSACTIONS
        $transactions = [

            // Dépôt compte 1
            [
                'id'=>1,
                'id_type_mouvement'=>1,
                'id_expediteur'=>null,
                'id_destinataire'=>1,
                'montant'=>50000,
                'commission_operateur'=>0,
                'frais'=>0,
                'est_externe'=>true,
                'date_transaction'=>'2026-07-20 08:00:00'
            ],


            // Retrait compte 1
            [
                'id'=>2,
                'id_type_mouvement'=>2,
                'id_expediteur'=>1,
                'id_destinataire'=>null,
                'montant'=>10000,
                'commission_operateur'=>500,
                'frais'=>100,
                'est_externe'=>false,
                'date_transaction'=>'2026-07-20 10:00:00'
            ],


            // Transfert compte 1 vers compte 2
            [
                'id'=>3,
                'id_type_mouvement'=>3,
                'id_expediteur'=>1,
                'id_destinataire'=>2,
                'montant'=>15000,
                'commission_operateur'=>750,
                'frais'=>50,
                'est_externe'=>false,
                'date_transaction'=>'2026-07-20 14:00:00'
            ]
        ];

        $this->db->table('transaction')->insertBatch($transactions);



        // 7 - MOUVEMENT COMPTE
        $mouvements = [

            // Dépôt +50000
            [
                'id_transaction'=>1,
                'id_compte'=>1,
                'montant'=>50000,
                'date_mouvement'=>'2026-07-20 08:00:00'
            ],


            // Retrait -10000
            [
                'id_transaction'=>2,
                'id_compte'=>1,
                'montant'=>-10000,
                'date_mouvement'=>'2026-07-20 10:00:00'
            ],


            // Transfert sortie
            [
                'id_transaction'=>3,
                'id_compte'=>1,
                'montant'=>-15000,
                'date_mouvement'=>'2026-07-20 14:00:00'
            ],


            // Transfert entrée
            [
                'id_transaction'=>3,
                'id_compte'=>2,
                'montant'=>15000,
                'date_mouvement'=>'2026-07-20 14:00:00'
            ]
        ];


        $this->db->table('mouvement_compte')
                 ->insertBatch($mouvements);

    }
}