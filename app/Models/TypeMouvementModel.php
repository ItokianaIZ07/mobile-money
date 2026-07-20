<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeMouvementModel extends Model
{
    protected $table = 'typeMouvement';
    protected $primaryKey = 'id';



    protected $allowedFields = [
        'type'
    ];

    protected $validationRules = [
        'type' => 'required|max_length[255]'
    ];

    protected $validationMessages = [
        'type' => [
            'required' => 'Le type de mouvement est obligatoire.',
            'max_length' => 'Le type de mouvement ne doit pas dépasser 255 caractères.'
        ]
    ];
}
