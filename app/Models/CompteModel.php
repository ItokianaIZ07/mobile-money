<?php

namespace App\Models;

use CodeIgniter\Model;

class CompteModel extends Model
{
    protected $table            = 'compte';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'numero',
        'solde',
        'id_operateur',
    ];

    protected $validationRules = [
        'numero' => [
            'label' => 'Numéro',
            'rules' => 'required|max_length[50]|is_unique[compte.numero,id,{id}]',
        ],
        'solde' => [
            'label' => 'Solde',
            'rules' => 'required|decimal|greater_than_equal_to[0]',
        ],
        'id_operateur' => [
            'label' => 'Opérateur',
            'rules' => 'permit_empty|integer',
        ],
    ];

    protected $validationMessages = [
        'numero' => [
            'required'  => 'Le numéro est obligatoire.',
            'max_length'=> 'Le numéro est trop long.',
            'is_unique' => 'Ce numéro existe déjà.',
        ],

        'solde' => [
            'required'              => 'Le solde est obligatoire.',
            'decimal'               => 'Le solde doit être un nombre.',
            'greater_than_equal_to' => 'Le solde ne peut pas être négatif.',
        ],

        'id_operateur' => [
            'integer' => "L'opérateur est invalide.",
        ],
    ];

    public function findByNumero(string $numero): ?array
    {
        return $this->where('numero', $numero)->first();
    }
}