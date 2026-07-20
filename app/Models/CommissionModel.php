<?php

namespace App\Models;

use CodeIgniter\Model;

class CommissionModel extends Model
{
    protected $table            = 'commission';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id_historique', 'id_operateur', 'montant', 'numero_destinataire'];
}
