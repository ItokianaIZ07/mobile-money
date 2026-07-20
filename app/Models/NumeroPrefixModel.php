<?php

namespace App\Models;

use CodeIgniter\Model;

class NumeroPrefixModel extends Model
{
    protected $table = 'numeroPrefix';
    protected $useTimestamps = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'prefix',
        'is_own',
        'nom_operateur',
        'commission_pct'
    ];

    public function getOwnPrefixes(): array
    {
        return $this->where('is_own', true)->findAll();
    }

    public function getOtherPrefixes(): array
    {
        return $this->where('is_own', false)->findAll();
    }

    public function findByNumero(string $numero): ?array
    {
        $prefix3 = substr($numero, 0, 3);
        return $this->where('prefix', $prefix3)->first();
    }
}