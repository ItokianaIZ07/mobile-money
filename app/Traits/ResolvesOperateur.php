<?php

namespace App\Traits;

use App\Models\PrefixModel;
use App\Models\OperateurModel;

trait ResolvesOperateur
{
    /**
     * @return array{id:int,nom:string,is_own:bool,commission:float}|null
     *         null si le préfixe du numéro n'est configuré chez aucun
     *         opérateur connu.
     */
    protected function resolveOperateur(string $numero): ?array
    {
        $prefixModel = new PrefixModel();
        $operateurModel = new OperateurModel();

        $prefixNumero = substr($numero, 0, 3);

        $prefix = $prefixModel
            ->where('prefix', $prefixNumero)
            ->first();

        if (!$prefix || $prefix['id_operateur'] === null) {
            return null;
        }

        $operateur = $operateurModel->find($prefix['id_operateur']);

        if (!$operateur) {
            return null;
        }

        return [
            'id'         => (int)$operateur['id'],
            'nom'        => $operateur['nom'],
            'is_own'     => (bool)$operateur['is_own'],
            'commission' => (float)($operateur['commission'] ?? 0)
        ];
    }
}