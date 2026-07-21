<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $db;


    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }


    public function index()
    {
        $data['total_clients'] = $this->db
            ->table('compte')
            ->countAllResults();

        $data['total_deposits'] = $this->db
            ->table('mouvement_compte mc')
            ->selectSum('mc.montant')
            ->join(
                'transaction t',
                't.id = mc.id_transaction'
            )
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'DEPOT'
            )
            ->get()
            ->getRow()
            ->montant ?? 0;

        $data['total_withdrawals'] = $this->db
            ->table('mouvement_compte mc')
            ->selectSum('mc.montant')
            ->join(
                'transaction t',
                't.id = mc.id_transaction'
            )
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'RETRAIT'
            )
            ->get()
            ->getRow()
            ->montant ?? 0;

        $data['total_transfers'] = $this->db
            ->table('mouvement_compte mc')
            ->selectSum('mc.montant')
            ->join(
                'transaction t',
                't.id = mc.id_transaction'
            )
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'TRANSFERT'
            )
            ->get()
            ->getRow()
            ->montant ?? 0;

        $totalTransactions = $this->db
            ->table('transaction')
            ->countAllResults();

        $countDep = $this->db
            ->table('transaction t')
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'DEPOT'
            )
            ->countAllResults();

        $countRet = $this->db
            ->table('transaction t')
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'RETRAIT'
            )
            ->countAllResults();

        $countTra = $this->db
            ->table('transaction t')
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->where(
                'tm.nom',
                'TRANSFERT'
            )
            ->countAllResults();

        $data['split'] = [

            'deposit' =>
                $totalTransactions > 0
                ? round(($countDep / $totalTransactions) * 100)
                : 0,


            'withdrawal' =>
                $totalTransactions > 0
                ? round(($countRet / $totalTransactions) * 100)
                : 0,


            'transfer' =>
                $totalTransactions > 0
                ? round(($countTra / $totalTransactions) * 100)
                : 0,
        ];

        $dbMonthly = $this->db
            ->table('mouvement_compte mc')
            ->select("
                strftime('%m', mc.date_mouvement) as mois,
                SUM(mc.montant) as revenu
            ")
            ->where(
                "strftime('%Y', mc.date_mouvement)",
                date('Y')
            )
            ->groupBy(
                "strftime('%m', mc.date_mouvement)"
            )
            ->get()
            ->getResultArray();

        $monthsConfig = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'May',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Aug',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Dec'
        ];


        $monthlyRevenue = [];


        foreach ($monthsConfig as $num => $label) {

            $found = array_search(
                $num,
                array_column(
                    $dbMonthly,
                    'mois'
                )
            );


            $monthlyRevenue[] = [
                'label' => $label,
                'revenu' =>
                    $found !== false
                    ? (float) $dbMonthly[$found]['revenu']
                    : 0
            ];
        }
        $data['monthlyRevenue'] = $monthlyRevenue;

        $data['recent_transactions'] = $this->db
            ->table('mouvement_compte mc')
            ->select("
                mc.id,
                c.numero,
                tm.nom as type,
                mc.montant,
                mc.date_mouvement
            ")
            ->join(
                'compte c',
                'c.id = mc.id_compte'
            )
            ->join(
                'transaction t',
                't.id = mc.id_transaction'
            )
            ->join(
                'type_mouvement tm',
                'tm.id = t.id_type_mouvement'
            )
            ->orderBy(
                'mc.date_mouvement',
                'DESC'
            )
            ->limit(5)
            ->get()
            ->getResultArray();
            
        return view(
            'operator/dashboard',
            $data
        );
    }
}