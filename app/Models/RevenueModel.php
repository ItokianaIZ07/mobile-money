<?php

namespace App\Models;

use CodeIgniter\Model;

class RevenueModel extends Model
{
    protected $table = 'historique';
    protected $returnType = 'array';

    public function getKpi(): array
    {
        $row = $this->db->table('historique h')
            ->select("COUNT(*) AS transactions, SUM(h.montant) AS volume, SUM(b.frais) AS revenue")
            ->join('bareme b', 'b.id_type_mouvement = h.idTypeMouvement', 'inner')
            ->join('typeMouvement tm', 'tm.id = h.idTypeMouvement', 'inner')
            ->where('h.montant BETWEEN b.montant_min AND b.montant_max', null, false)
            ->whereIn('tm.type', ['retrait', 'transfert'])
            ->get()->getRowArray();

        $transactions = (int) ($row['transactions'] ?? 0);
        $revenue = (float) ($row['revenue'] ?? 0);

        return [
            'transactions' => $transactions,
            'volume'       => (float) ($row['volume'] ?? 0),
            'revenue'      => $revenue,
            'averageFee'   => $transactions > 0 ? $revenue / $transactions : 0,
        ];
    }

    public function getMonthlyRevenue(): array
    {
        return $this->db->table('historique h')
            ->select("strftime('%m', h.date) AS mois, SUM(b.frais) AS revenu")
            ->join('bareme b', 'b.id_type_mouvement = h.idTypeMouvement', 'inner')
            ->join('typeMouvement tm', 'tm.id = h.idTypeMouvement', 'inner')
            ->where('h.montant BETWEEN b.montant_min AND b.montant_max', null, false)
            ->whereIn('tm.type', ['retrait', 'transfert'])
            ->groupBy("strftime('%m', h.date)")
            ->orderBy('mois', 'ASC')
            ->get()->getResultArray();
    }

    public function getRevenueByNetwork(): array
    {
        $sql = "
            SELECT
                CASE WHEN np.is_own = 0 THEN 'other' ELSE 'own' END AS reseau,
                COALESCE(np.nom_operateur, 'Notre opérateur') AS operateur,
                COUNT(*) AS transactions,
                SUM(h.montant) AS volume,
                SUM(b.frais) AS frais_base,
                SUM(CASE WHEN np.is_own = 0 THEN h.montant * (np.commission_pct / 100.0) ELSE 0 END) AS commission_externe
            FROM historique h
            INNER JOIN bareme b
                ON b.id_type_mouvement = h.idTypeMouvement
                AND h.montant BETWEEN b.montant_min AND b.montant_max
            INNER JOIN typeMouvement tm ON tm.id = h.idTypeMouvement
            LEFT JOIN compte cd ON cd.id = h.idDestinataire
            LEFT JOIN numeroPrefix np ON substr(cd.numero, 1, 3) = np.prefix
            WHERE tm.type IN ('retrait', 'transfert')
            GROUP BY reseau, operateur
            ORDER BY reseau ASC
        ";
        return $this->db->query($sql)->getResultArray();
    }

    public function getAmountsToSettle(): array
    {
        $sql = "
            SELECT
                np.nom_operateur AS operateur,
                COUNT(*) AS transactions,
                SUM(h.montant) AS montant_total,
                SUM(h.montant * (np.commission_pct / 100.0)) AS commission_retenue,
                SUM(h.montant - (h.montant * (np.commission_pct / 100.0))) AS montant_a_envoyer
            FROM historique h
            INNER JOIN typeMouvement tm ON tm.id = h.idTypeMouvement
            INNER JOIN compte cd ON cd.id = h.idDestinataire
            INNER JOIN numeroPrefix np ON substr(cd.numero, 1, 3) = np.prefix AND np.is_own = 0
            WHERE tm.type = 'transfert'
            GROUP BY np.nom_operateur
        ";
        return $this->db->query($sql)->getResultArray();
    }
}