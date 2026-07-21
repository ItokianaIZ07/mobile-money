<?php

namespace App\Models;

use CodeIgniter\Model;

class MouvementCompteModel extends Model
{
    protected $table            = 'mouvement_compte';
    protected $primaryKey       = 'id';

    protected $allowedFields    = [
        'id_transaction',
        'id_compte',
        'montant',
        'date_mouvement'
    ];

    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_transaction' => 'required|integer',
        'id_compte'      => 'required|integer',
        'montant'        => 'required|decimal',
        'date_mouvement' => 'required'
    ];

    protected $validationMessages = [
        'id_transaction' => [
            'required' => 'La transaction est obligatoire.',
            'integer'  => 'L\'identifiant de transaction doit être un entier.'
        ],
        'id_compte' => [
            'required' => 'Le compte est obligatoire.',
            'integer'  => 'L\'identifiant du compte doit être un entier.'
        ],
        'montant' => [
            'required' => 'Le montant est obligatoire.',
            'decimal'  => 'Le montant doit être un nombre valide.'
        ],
        'date_mouvement' => [
            'required' => 'La date du mouvement est obligatoire.'
        ]
    ];
}