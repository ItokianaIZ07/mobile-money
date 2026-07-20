<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeModel extends Model
{
    protected $table            = 'bareme';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_type_mouvement',
        'montant_min',
        'montant_max',
        'frais'
    ];
    protected $useTimestamps    = false;
    protected $returnType       = 'array';

    public function getFrais(int $typeMouvementId, float $montant): float
    {
        $bareme = $this->where('id_type_mouvement', $typeMouvementId)
                        ->where('montant_min <=', $montant)
                        ->where('montant_max >=', $montant)
                        ->first();

        return $bareme['frais'] ?? 0.0;
    }
}
