<?php

namespace App\Models;

use CodeIgniter\Model;

class NumeroPrefixModel extends Model
{
    protected $table = 'numeroPrefix';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'prefix'
    ];
    protected $useTimestamps = false;
    protected $returnType       = 'array';

    protected $validationRules = [
        'prefix' => 'required|min_length[3]|max_length[3]'
    ];

    protected $validationMessages = [
        'prefix' => [
            'required' => 'Le prefixe est obligatoire',
            'min_length' => 'Minimum 3 caractères',
            'max_length' => 'Maximum 3 caractères'
        ]
    ];
}
