<?php

namespace App\Models;

use CodeIgniter\Model;

class EpargneModel extends Model
{
    protected $table = 'epargne';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'id_compte',
        'epargne_pct',
        'epargne_solde'
    ];
}