<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoriqueModel extends Model
{
    protected $table = 'historique';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'montant',
        'idTypeMouvement',
        'idSource',
        'idDestinataire',
        'type',
        'date'
    ];


    protected $validationRules = [
        'montant' => 'required|decimal',
        'idTypeMouvement' => 'permit_empty|integer',
        'idSource' => 'permit_empty|integer',
        'idDestinataire' => 'permit_empty|integer',
        'type' => 'required|in_list[DEBIT,CREDIT]',
        'date' =>'required'
    ];

    protected $validationMessages = [
        'montant' => [
            'required' => 'Le montant est obligatoire.',
            'decimal' => 'Le montant doit être un nombre valide.'
        ],

        'idTypeMouvement' => [
            'integer' => 'Le type de mouvement doit être un identifiant valide.'
        ],

        'idSource' => [
            'integer' => 'La source doit être un identifiant valide.'
        ],

        'idDestinataire' => [
            'integer' => 'Le destinataire doit être un identifiant valide.'
        ],

        'type' => [
            'required' => 'Le type de mouvement est obligatoire.',
            'in_list' => 'Le type doit être DEBIT ou CREDIT.'
        ]
    ];
}