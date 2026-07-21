<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixModel extends Model
{
    protected $table            = 'prefix';
    protected $primaryKey       = 'id';

    protected $allowedFields    = [
        'prefix',
        'id_operateur'
    ];

    protected $returnType       = 'array';
    protected $useTimestamps    = false;
}