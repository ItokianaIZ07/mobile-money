<?php

namespace App\Models;

use CodeIgniter\Model;

class AchatModel extends Model{
    protected $table = 'Achat';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'produit_id',
        'caisse_id',
        'quantite'
    ];

    protected $validationRules = [
        'produit_id' => 'required|integer',
        'caisse_id'  => 'required|integer',
        'quantite'   => 'required|integer',
    ];

    protected $validationMessages = [
        'produit_id' => [
            'required' => 'Le champ produit_id est requis.',
            'integer'  => 'Le champ produit_id doit être un entier.',
        ],
        'caisse_id' => [
            'required' => 'Le champ caisse_id est requis.',
            'integer'  => 'Le champ caisse_id doit être un entier.',
        ],
        'quantite' => [
            'required' => 'Le champ quantite est requis.',
            'integer'  => 'Le champ quantite doit être un entier.',
        ],
    ];
}