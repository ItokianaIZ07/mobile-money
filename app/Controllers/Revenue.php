<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Revenue extends BaseController
{

    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    public function index()
    {
        $kpi = $this->db
            ->table('transaction t')
            ->select("
                COUNT(t.id) AS transactions,
                SUM(t.montant) AS volume,
                SUM(t.frais) AS revenue
            ")
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->whereIn(
                'LOWER(tm.nom)',
                [
                    'retrait',
                    'transfert'
                ]
            )
            ->get()
            ->getRowArray();



        $transactions = (int)($kpi['transactions'] ?? 0);

        $revenue = (float)($kpi['revenue'] ?? 0);



        $data['kpi'] = [

            'transactions' =>
                $transactions,

            'volume' =>
                (float)($kpi['volume'] ?? 0),

            'revenue' =>
                $revenue,

            'averageFee' =>
                $transactions > 0
                ?
                $revenue / $transactions
                :
                0
        ];

        $data['monthlyRevenue'] = $this->db
            ->table('transaction')
            ->select("
                strftime('%m', date_transaction) AS mois,
                SUM(frais) AS revenu
            ")
            ->groupBy(
                "strftime('%m', date_transaction)"
            )
            ->orderBy(
                "mois",
                "ASC"
            )
            ->get()
            ->getResultArray();

        $data['byNetwork'] = $this->db
            ->table('transaction t')
            ->select("
                CASE
                    WHEN t.est_externe = 1
                    THEN 'other'
                    ELSE 'own'
                END AS reseau,

                COUNT(t.id) AS transactions,

                SUM(t.montant) AS volume,

                SUM(t.frais) AS frais,

                SUM(t.commission_operateur)
                AS commission
            ")
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->whereIn(
                'LOWER(tm.nom)',
                [
                    'retrait',
                    'transfert'
                ]
            )
            ->groupBy(
                'reseau'
            )
            ->get()
            ->getResultArray();

        $data['toSettle'] = $this->db
            ->table('transaction t')
            ->select("
                o.nom AS operateur,

                COUNT(t.id)
                AS transactions,

                SUM(t.montant)
                AS montant_total,

                SUM(t.commission_operateur)
                AS commission_retenue,

                SUM(
                    t.montant -
                    t.commission_operateur
                )
                AS montant_a_envoyer
            ")
            ->join(
                'prefix p',
                "SUBSTR(t.numero_externe,1,3) = p.prefix",
                'left'
            )
            ->join(
                'operateur o',
                'o.id = p.id_operateur',
                'left'
            )
            ->where(
                't.est_externe',
                1
            )
            ->groupBy(
                'o.nom'
            )
            ->get()
            ->getResultArray();
        return view(
            '/operator/revenue',
            $data
        );
    }
}