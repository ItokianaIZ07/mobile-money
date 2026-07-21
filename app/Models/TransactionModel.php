<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transaction';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_type_mouvement',
        'id_expediteur',
        'id_destinataire',
        'montant',
        'commission_operateur',
        'frais',
        'est_externe',
        'date_transaction',
        'numero_externe'
    ];

    protected $validationRules = [
        'id_type_mouvement' => 'required|integer',
        'id_expediteur'     => 'permit_empty|integer',
        'id_destinataire'   => 'permit_empty|integer',

        'montant' => 'required|decimal|greater_than[0]',

        'commission_operateur' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'est_externe'           => 'permit_empty|in_list[0,1]',

        'frais' => 'required|decimal|greater_than_equal_to[0]',

        'date_transaction' => 'required',
    ];

    protected $validationMessages = [

        'id_type_mouvement' => [
            'required' => 'Le type de mouvement est obligatoire.',
            'integer'  => 'Le type de mouvement est invalide.',
        ],

        'id_expediteur' => [
            'integer' => "L'expéditeur est invalide.",
        ],

        'id_destinataire' => [
            'integer' => 'Le destinataire est invalide.',
        ],

        'montant' => [
            'required'     => 'Le montant est obligatoire.',
            'decimal'      => 'Le montant doit être un nombre.',
            'greater_than' => 'Le montant doit être supérieur à 0.',
        ],

        'commission_operateur' => [
            'decimal'               => 'La commission doit être un nombre.',
            'greater_than_equal_to' => 'La commission ne peut pas être négative.',
        ],

        'frais' => [
            'required'              => 'Les frais sont obligatoires.',
            'decimal'               => 'Les frais doivent être un nombre.',
            'greater_than_equal_to' => 'Les frais ne peuvent pas être négatifs.',
        ],

        'est_externe' => [
            'in_list'  => 'Valeur invalide.',
        ],

        'date_transaction' => [
            'required' => 'La date est obligatoire.',
        ],
    ];
}