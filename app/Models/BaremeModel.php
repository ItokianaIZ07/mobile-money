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
    protected $validationRules = [
        "montant_min" => "required|integer",
        "montant_max" => "required|integer",
        "frais" => "required|decimal",
        "id_type_mouvement" => "required|integer"
    ];
    
    protected $validationMessages = [
        "montant_min" => [
            "required" => "Le montant minimum est obligatoire.",
            "integer" => "Le montant minimum doit être un entier."
        ],
        "montant_max" => [
            "required" => "Le montant maximum est obligatoire.",
            "integer" => "Le montant maximum doit être un entier."
        ],
        "frais" => [
            "required" => "Le frais est obligatoire.",
            "decimal" => "Le frais doit être un nombre."
        ],
        "id_type_mouvement" => [
            "required" => "Le type de mouvement est obligatoire.",
            "integer" => "Le type de mouvement est invalide."
        ]
    ];

    public function getFrais(int $typeMouvementId, float $montant): float
    {
        $bareme = $this->where('id_type_mouvement', $typeMouvementId)
                        ->where('montant_min <=', $montant)
                        ->where('montant_max >=', $montant)
                        ->first();

        return $bareme['frais'] ?? 0.0;
    }
}

