<?php

namespace App\Models;

use CodeIgniter\Model;

class RevenueModel extends Model
{
    protected $table = 'historique';
    protected $returnType = 'array';

    public function getKpi(): array
    {
        $row = $this->db
            ->table('historique h')
            ->select("
                COUNT(*) AS transactions,
                SUM(h.montant) AS volume,
                SUM(b.frais) AS revenue
            ")
            ->join(
                'bareme b',
                'b.id_type_mouvement = h.idTypeMouvement',
                'inner'
            )
            ->where(
                'h.montant BETWEEN b.montant_min AND b.montant_max',
                null,
                false
            )
            ->get()
            ->getRowArray();

        $transactions = (int) ($row['transactions'] ?? 0);
        $revenue      = (float) ($row['revenue'] ?? 0);

        return [
            'transactions' => $transactions,
            'volume'       => (float) ($row['volume'] ?? 0),
            'revenue'      => $revenue,
            'averageFee'   => $transactions > 0
                ? $revenue / $transactions
                : 0
        ];
    }

    public function getMonthlyRevenue(): array
    {
        return $this->db
            ->table('historique h')
            ->select("
                strftime('%m', h.date) AS mois,
                SUM(b.frais) AS revenu
            ")
            ->join(
                'bareme b',
                'b.id_type_mouvement = h.idTypeMouvement',
                'inner'
            )
            ->where(
                'h.montant BETWEEN b.montant_min AND b.montant_max',
                null,
                false
            )
            ->groupBy("strftime('%m', h.date)")
            ->orderBy("mois", "ASC")
            ->get()
            ->getResultArray();
    }

    public function getRevenue(): array
    {
        return $this->db
            ->table('historique h')
            ->select("
                COUNT(*) AS transactions,
                SUM(h.montant) AS volume,
                SUM(b.frais) AS revenus
            ")
            ->join(
                'bareme b',
                'b.id_type_mouvement = h.idTypeMouvement',
                'inner'
            )
            ->where(
                'h.montant BETWEEN b.montant_min AND b.montant_max',
                null,
                false
            )
            ->get()
            ->getRowArray();
    }
}