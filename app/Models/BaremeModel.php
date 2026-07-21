<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeModel extends Model
{
    protected $table            = 'bareme';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'id_type_mouvement',
        'montant_min',
        'montant_max',
        'frais',
    ];

    protected $validationRules = [
        'id_type_mouvement' => 'required|integer',
        'montant_min'       => 'required|integer|greater_than_equal_to[0]',
        'montant_max'       => 'required|integer|greater_than[montant_min]',
        'frais'             => 'required|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'id_type_mouvement' => [
            'required' => 'Le type de mouvement est obligatoire.',
            'integer'  => 'Le type de mouvement est invalide.',
        ],

        'montant_min' => [
            'required'                 => 'Le montant minimum est obligatoire.',
            'integer'                  => 'Le montant minimum doit être un entier.',
            'greater_than_equal_to'    => 'Le montant minimum doit être supérieur ou égal à 0.',
        ],

        'montant_max' => [
            'required'      => 'Le montant maximum est obligatoire.',
            'integer'       => 'Le montant maximum doit être un entier.',
            'greater_than'  => 'Le montant maximum doit être supérieur au montant minimum.',
        ],

        'frais' => [
            'required'              => 'Les frais sont obligatoires.',
            'decimal'               => 'Les frais doivent être un nombre.',
            'greater_than_equal_to' => 'Les frais doivent être supérieurs ou égaux à 0.',
        ],
    ];

    public function getFrais(int $idTypeMouvement, float $montant): ?float
    {
        $bareme = $this->where('id_type_mouvement', $idTypeMouvement)
                       ->where('montant_min <=', $montant)
                       ->where('montant_max >=', $montant)
                       ->first();

        return $bareme ? (float) $bareme['frais'] : null;
    }
}