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
    protected $useTimestamps = false;
    protected $returnType       = 'array';

    protected $validationRules = [
        'type' => 'required|min_length[3]'
    ];

    protected $validationMessages = [
        'type' => [
            'required' => 'Le type du mouvement est obligatoire',
            'min_length' => 'Minimum 3 caractères'
        ]
    ];
}
