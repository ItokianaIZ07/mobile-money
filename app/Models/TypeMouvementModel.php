<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeMouvementModel extends Model
{
    protected $table            = 'type_mouvement';
    protected $primaryKey       = 'id';

    protected $allowedFields    = [
        'nom'
    ];

    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $validationRules = [
        'nom' => 'required|max_length[100]'
    ];

    protected $validationMessages = [
        'nom' => [
            'required'   => 'Le nom du mouvement est obligatoire.',
            'max_length' => 'Le nom du mouvement ne doit pas dépasser 100 caractères.'
        ]
    ];
}