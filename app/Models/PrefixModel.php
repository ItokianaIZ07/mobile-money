<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixModel extends Model
{
    protected $table            = 'numeroPrefix';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['prefix'];
}
