<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // 1. Nombre total de clients
        $data['total_clients'] = $this->db->table('compte')->countAllResults();
        
        // 2. Volume total par type de mouvement
        $data['total_deposits'] = $this->db->table('historique h')
            ->selectSum('h.montant')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')
            ->where('tm.type', 'depot')->get()->getRow()->montant ?? 0;

        $data['total_withdrawals'] = $this->db->table('historique h')
            ->selectSum('h.montant')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')
            ->where('tm.type', 'retrait')->get()->getRow()->montant ?? 0;

        $data['total_transfers'] = $this->db->table('historique h')
            ->selectSum('h.montant')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')
            ->where('tm.type', 'transfert')->get()->getRow()->montant ?? 0;

        // 3. Calcul dynamique du Revenu Global (Somme des frais du barème)
        $revenueRow = $this->db->table('historique h')
            ->selectSum('b.frais', 'total')
            ->join('bareme b', 'b.id_type_mouvement = h.idTypeMouvement AND h.montant BETWEEN b.montant_min AND b.montant_max')
            ->get()->getRow();
        $data['total_revenue'] = $revenueRow->total ?? 0;

        // 4. OPERATION SPLIT (Répartition en % basée sur le nombre de transactions)
        $totalTransactions = $this->db->table('historique')->countAllResults();
        
        $countDep = $this->db->table('historique h')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')->where('tm.type', 'depot')->countAllResults();
        $countRet = $this->db->table('historique h')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')->where('tm.type', 'retrait')->countAllResults();
        $countTra = $this->db->table('historique h')->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')->where('tm.type', 'transfert')->countAllResults();

        $data['split'] = [
            'deposit'    => $totalTransactions > 0 ? round(($countDep / $totalTransactions) * 100) : 0,
            'withdrawal' => $totalTransactions > 0 ? round(($countRet / $totalTransactions) * 100) : 0,
            'transfer'   => $totalTransactions > 0 ? round(($countTra / $totalTransactions) * 100) : 0,
        ];

        // 5. REVENUE OVERVIEW CHRONOLOGIQUE (6 derniers mois de l'année 2026)
        $dbMonthly = $this->db->table('historique h')
            ->select("strftime('%m', h.date) as mois, SUM(b.frais) as revenu")
            ->join('bareme b', 'b.id_type_mouvement = h.idTypeMouvement AND h.montant BETWEEN b.montant_min AND b.montant_max')
            ->where("strftime('%Y', h.date)", '2026')
            ->groupBy("strftime('%m', h.date)")
            ->get()->getResultArray();

        $monthsConfig = ['02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul'];
        $monthlyRevenue = [];
        foreach ($monthsConfig as $num => $label) {
            $found = array_search($num, array_column($dbMonthly, 'mois'));
            $monthlyRevenue[] = [
                'label'  => $label,
                'revenu' => ($found !== false) ? (float)$dbMonthly[$found]['revenu'] : 0
            ];
        }
        $data['monthlyRevenue'] = $monthlyRevenue;

        // 6. Historique des 5 transactions récentes
        $data['recent_transactions'] = $this->db->table('historique h')
            ->select('h.id as tx_id, c.numero as client_num, tm.type as type_nom, h.montant, h.date')
            ->join('typeMouvement tm', 'tm.id = h.idTypeMouvement')
            ->join('compte c', 'c.id = h.idSource', 'left')
            ->orderBy('h.date', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('operator/dashboard', $data);
    }
}